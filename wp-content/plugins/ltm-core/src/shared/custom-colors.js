/**
 * Adds the Custom block style's color panels to an event block's Styles tab,
 * shown only while "Custom" is selected:
 *
 *  - "Block elements color" (`blockElementsColor`): one color for everything
 *    the Pink/Blue styles recolor -- heading line, links, buttons, accents.
 *    Applied by LTMCore\Blocks\Shared\BlockElementsColor and the
 *    `.has-block-elements-color` section of each block's style.scss.
 *  - "Heading line color" (`headingLineColor`): an override for just the
 *    line. Applied by LTMCore\Blocks\Shared\HeadingLineColor.
 *
 * Both attributes are declared in each block's block.json, and render.php only
 * applies them under the Custom style, so switching back to another style needs
 * no reset.
 *
 * ACF renders these blocks in `preview` mode, so there is no edit component of
 * our own to hang the panels off; the `editor.BlockEdit` filter wraps ACF's.
 * Same approach as event-navigation-menu-block/editor.js. The pickers are
 * BufferedPanelColorSettings rather than PanelColorSettings or ColorPalette --
 * see there for the drag flicker it avoids.
 *
 * Why JS at all, rather than a no-JS option:
 *
 *  - An ACF `color_picker` field would sit with the block's other ACF fields
 *    in the Settings tab, not under Styles, and ACF's conditional logic can't
 *    see the selected block style, so it couldn't be limited to Custom.
 *  - block.json `supports.color` only offers text / background / link colors,
 *    applied core's way; it has no "heading line" or "all themed elements"
 *    color and can't be hidden outside Custom.
 *
 * The panels sit directly under the block-style picker, above any other
 * `group="styles"` panel (e.g. event-agenda-v2's "Agenda menu"). That slot
 * renders its fills as portals, so they stack in the order they first mount:
 *
 *  - The filter is added at priority 9, ahead of the blocks' own editor.js
 *    filters (default 10). The earliest filter wraps innermost, so its fill
 *    comes first in the tree and mounts first.
 *  - The fill and its wrapper <div> are always rendered, and only the panels
 *    inside toggle with the Custom style. A fill that mounted only when Custom
 *    was picked would be appended to the end of the slot, below the others.
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { BufferedPanelColorSettings } from './buffered-panel-color-settings';

/**
 * @param {string} blockName Block to add the panels to.
 */
export function addCustomColorControls( blockName ) {
	const withCustomColors = createHigherOrderComponent(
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
									title={ __( 'Block elements color', 'ltm' ) }
									colorSettings={ [
										{
											label: __( 'Color', 'ltm' ),
											value: attributes.blockElementsColor,
											onChange: ( blockElementsColor ) =>
												setAttributes( {
													blockElementsColor,
												} ),
										},
									] }
								/>
							) }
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
		'withCustomColors'
	);

	addFilter(
		'editor.BlockEdit',
		`ltm/custom-colors/${ blockName }`,
		withCustomColors,
		9
	);
}
