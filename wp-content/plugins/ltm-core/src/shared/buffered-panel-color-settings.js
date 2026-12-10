/**
 * Drop-in replacement for PanelColorSettings (same props) that stops the
 * custom color picker flickering while it is dragged.
 *
 * On WordPress 7.2, writing every picker change straight to the block makes
 * the picker snap between the new color and an older one mid-drag -- each
 * write re-renders the whole editor (and an ACF block's preview), and the
 * picker re-emits a stale value when that lands during a drag. Seen on
 * acf/event-navigation-menu-block's color panels as well as the heading line
 * color; local state alone does not help, only fewer block writes does.
 * (Measured with a headless drag: unbuffered, one drag made 56 block writes,
 * 42 of them reverting to an earlier color, ending on #ffffff; local state
 * with immediate writes still reverted 44 times; buffered, one write, the
 * right color.)
 *
 * Swapping in WordPress's own ColorPalette would not avoid this: its "custom
 * color" picker is the same 7.2 ColorPicker, so it flickers the same way and
 * would need this same buffering. PanelColorSettings is kept because it also
 * pulls in the theme palette and theme.json color settings itself and renders
 * each color as a compact dropdown row rather than an always-open swatch grid.
 *
 * So the picker is driven by local state, and changes reach the setting's
 * real onChange after BUFFER_MS of quiet. Clearing (undefined) is written
 * immediately, and anything still pending is written on unmount (popover
 * closed, block deselected, style switched), so no pick is lost. A value
 * changed from outside (undo/redo) replaces the local one.
 *
 * Settings are also `clearable` unless they say otherwise. On WP 7.2 the
 * color dropdown no longer has a "Clear" button (ColorGradientSettingsDropdown
 * forces it off); the only visible way back to "no color" is the reset icon
 * beside the swatch, which PanelColorSettings shows only for settings passing
 * `clearable: true`. Without it a picked color could only be removed through
 * the panel's "⋮" menu.
 */
import { useEffect, useRef, useState } from '@wordpress/element';
import { PanelColorSettings } from '@wordpress/block-editor';

const BUFFER_MS = 150;

export function BufferedPanelColorSettings( { colorSettings, ...props } ) {
	const values = colorSettings.map( ( setting ) => setting.value );
	const [ local, setLocal ] = useState( values );

	// The values last handed to onChange, to tell our own writes coming back
	// as props apart from outside changes.
	const committed = useRef( values );
	const pending = useRef( new Map() );
	const timer = useRef();
	const settings = useRef( colorSettings );
	settings.current = colorSettings;

	const commit = ( index, value ) => {
		pending.current.delete( index );
		committed.current[ index ] = value;
		settings.current[ index ].onChange( value );
	};

	const flush = () => {
		clearTimeout( timer.current );
		pending.current.forEach( ( value, index ) => commit( index, value ) );
	};

	// Unmount only: flush reads refs, so the first render's closure is fine.
	// eslint-disable-next-line react-hooks/exhaustive-deps
	useEffect( () => flush, [] );

	const valuesKey = JSON.stringify( values );
	useEffect( () => {
		values.forEach( ( value, index ) => {
			if ( value === committed.current[ index ] ) {
				return;
			}
			committed.current[ index ] = value;
			pending.current.delete( index );
			setLocal( ( prev ) =>
				prev.map( ( item, i ) => ( i === index ? value : item ) )
			);
		} );
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [ valuesKey ] );

	const handleChange = ( index, value ) => {
		setLocal( ( prev ) =>
			prev.map( ( item, i ) => ( i === index ? value : item ) )
		);

		if ( value === undefined ) {
			commit( index, value );
			return;
		}

		pending.current.set( index, value );
		clearTimeout( timer.current );
		timer.current = setTimeout( flush, BUFFER_MS );
	};

	return (
		<PanelColorSettings
			{ ...props }
			colorSettings={ colorSettings.map( ( setting, index ) => ( {
				clearable: true,
				...setting,
				value: local[ index ],
				onChange: ( value ) => handleChange( index, value ),
			} ) ) }
		/>
	);
}
