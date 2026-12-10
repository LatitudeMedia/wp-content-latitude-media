/**
 * Adds a "Heading line color" picker to an event block's Styles tab, shown
 * only while the "Custom" block style is selected, setting the
 * `headingLineColor` attribute (declared in that block's block.json).
 * render.php applies it through LTMCore\Blocks\Shared\HeadingLineColor, also
 * only under the Custom style, so switching back to another style needs no
 * reset.
 *
 * ACF renders these blocks in `preview` mode, so there is no edit component of
 * our own to hang the panel off; the `editor.BlockEdit` filter wraps ACF's.
 * Same approach as event-navigation-menu-block/editor.js. The picker is
 * BufferedPanelColorSettings rather than PanelColorSettings -- see there for
 * the drag flicker it avoids.
 *
 * The color itself is applied by shared/_heading-line-color.scss, which each
 * consuming block's style.scss pulls in.
 *
 * The panel sits directly under the block-style picker, above any other
 * `group="styles"` panel (e.g. event-agenda-v2's "Agenda menu"). That slot
 * renders its fills as portals, so they stack in the order they first mount:
 *
 *  - The filter is added at priority 9, ahead of the blocks' own editor.js
 *    filters (default 10). The earliest filter wraps innermost, so its fill
 *    comes first in the tree and mounts first.
 *  - The fill and its wrapper <div> are always rendered, and only the panel
 *    inside toggles with the Custom style. A fill that mounted only when Custom
 *    was picked would be appended to the end of the slot, below the others.
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { BufferedPanelColorSettings } from './buffered-panel-color-settings';

/**
 * @param {string} blockName Block to add the picker to.
 */
export function addHeadingLineColorControl( blockName ) {
	const withHeadingLineColor = createHigherOrderComponent(
		( BlockEdit ) => ( props ) => {
			const { name, attributes, setAttributes } = props;

			if ( name !== blockName ) {
				return <BlockEdit { ...props } />;
			}

			const isCustom = ( attributes.className ?? '' )
				.split( /\s+/ )
				.includes( 'is-style-custom' );

			return (
				<>
					<BlockEdit { ...props } />
					<InspectorControls group="styles">
						<div>
							{ isCustom && (
								<BufferedPanelColorSettings
									title={ __( 'Heading line color', 'ltm' ) }
									colorSettings={ [
										{
											label: __( 'Line', 'ltm' ),
											value: attributes.headingLineColor,
											onChange: ( headingLineColor ) =>
												setAttributes( {
													headingLineColor,
												} ),
										},
									] }
								/>
							) }
						</div>
					</InspectorControls>
				</>
			);
		},
		'withHeadingLineColor'
	);

	addFilter(
		'editor.BlockEdit',
		`ltm/heading-line-color/${ blockName }`,
		withHeadingLineColor,
		9
	);
}
