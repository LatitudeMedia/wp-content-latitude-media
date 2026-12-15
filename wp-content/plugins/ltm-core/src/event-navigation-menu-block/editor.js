/**
 * Adds "Button colors" and "Menu hover and active colors" panels to this block's Styles
 * tab in the inspector, shown only while the "Custom" block style is selected.
 *
 * ACF renders this block in `preview` mode, so there is no edit component of
 * our own to hang the panels off; the `editor.BlockEdit` filter wraps ACF's.
 * The color attributes are declared in block.json,
 * which ACF passes through to the client registration verbatim, so both the
 * editor and render.php see them. render.php only applies them while the
 * Custom style is active, so switching back to Green/Pink/Blue needs no reset.
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { BufferedPanelColorSettings } from '../shared/buffered-panel-color-settings';

const BLOCK_NAME = 'acf/event-navigation-menu-block';

const withCustomButtonColors = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		const { name, attributes, setAttributes } = props;
		const isCustom = ( attributes.className ?? '' )
			.split( /\s+/ )
			.includes( 'is-style-custom' );

		if ( name !== BLOCK_NAME || ! isCustom ) {
			return <BlockEdit { ...props } />;
		}

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls group="styles">
					<BufferedPanelColorSettings
						title={ __( 'Button colors', 'ltm' ) }
						colorSettings={ [
							{
								label: __( 'Background', 'ltm' ),
								value: attributes.buttonBackground,
								onChange: ( buttonBackground ) =>
									setAttributes( { buttonBackground } ),
							},
							{
								label: __( 'Text', 'ltm' ),
								value: attributes.buttonTextColor,
								onChange: ( buttonTextColor ) =>
									setAttributes( { buttonTextColor } ),
							},
						] }
					/>
					<BufferedPanelColorSettings
						title={ __( 'Menu hover and active colors', 'ltm' ) }
						colorSettings={ [
							{
								label: __( 'Text (hover)', 'ltm' ),
								value: attributes.linkHoverTextColor,
								onChange: ( linkHoverTextColor ) =>
									setAttributes( { linkHoverTextColor } ),
							},
							{
								label: __( 'Background', 'ltm' ),
								value: attributes.linkHoverBackground,
								onChange: ( linkHoverBackground ) =>
									setAttributes( { linkHoverBackground } ),
							},
						] }
					/>
				</InspectorControls>
			</>
		);
	},
	'withCustomButtonColors'
);

addFilter(
	'editor.BlockEdit',
	'ltm/event-navigation-menu-custom-colors',
	withCustomButtonColors
);
