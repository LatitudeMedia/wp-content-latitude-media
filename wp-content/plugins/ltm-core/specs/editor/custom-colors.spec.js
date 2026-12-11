/**
 * Editor tests for the Custom block style's colour pickers
 * (src/shared/custom-colors.js) on the agenda v2 and contact us blocks.
 * They pick Custom and set each colour through the Styles tab the way an
 * editor would, then check the block's preview: "Block elements color"
 * recolours the heading line, links and buttons, and "Heading line color"
 * overrides it on the line only.
 *
 * The preview is ACF's server render (acf/ajax/fetch-block), re-fetched when
 * an attribute changes, so each check waits for it to land.
 *
 * Skips when ACF Pro is absent (CI drops it): no acf/* block is registered.
 * The frontend side is specs/frontend/custom-colors.spec.js.
 */

/**
 * WordPress dependencies
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

/**
 * Internal dependencies
 */
const {
	BLOCK_HEX,
	BLOCK_RGB,
	LINE_HEX,
	LINE_RGB,
	GREEN,
	BLOCKS,
	blockMarkup,
	linksAndButtons,
} = require( '../fixtures/custom-colors' );

/**
 * Same iframe-or-not helper as specs/editor/featured-single-item-block.spec.js.
 *
 * @param {import('@playwright/test').Page} page
 * @param {Object}                          editor The e2e-test-utils Editor fixture.
 * @return {Promise<import('@playwright/test').Locator>} The editor canvas.
 */
async function getEditorContent( page, editor ) {
	const hasCanvasIframe = await page
		.locator( '[name="editor-canvas"]' )
		.count();
	return hasCanvasIframe
		? editor.canvas
		: page.getByLabel( 'Editor content' );
}

/**
 * Opens a colour setting's dropdown in the Styles tab and types a hex value
 * into its custom picker.
 *
 * @param {import('@playwright/test').Page} page
 * @param {string}                          panel   Panel title.
 * @param {string}                          setting The setting's label in that panel.
 * @param {string}                          hex     Colour, with `#`.
 */
async function pickColor( page, panel, setting, hex ) {
	const sidebar = page.getByRole( 'region', { name: 'Editor settings' } );
	await sidebar
		.locator( '.block-editor-panel-color-gradient-settings' )
		.filter( { hasText: panel } )
		.getByRole( 'button', { name: setting, exact: true } )
		.click();

	const dropdown = page.locator(
		'.block-editor-panel-color-gradient-settings__dropdown-content'
	);
	await dropdown
		.getByRole( 'button', { name: 'Custom color picker' } )
		.click();

	// The picker opens in a popover of its own, outside the dropdown.
	const input = page.getByRole( 'textbox', { name: 'Hex color' } );
	await input.fill( hex.replace( '#', '' ) );
	await input.press( 'Enter' );

	// Escape closes the picker, then the dropdown. Unmounting flushes
	// BufferedPanelColorSettings' pending write.
	await page.keyboard.press( 'Escape' );
	await expect( input ).toBeHidden();
	await page.keyboard.press( 'Escape' );
	await expect( dropdown ).toBeHidden();
}

/**
 * @param {import('@playwright/test').Locator} block  The block's preview root.
 * @param {Object}                             checks Label => element check, from linksAndButtons().
 */
async function expectElements( block, checks ) {
	for ( const [ label, check ] of Object.entries( checks ) ) {
		const el = block.locator( check.selector ).first();
		if ( check.hover ) {
			await el.hover();
		}
		for ( const [ prop, value ] of Object.entries( {
			...check.css,
			...check.stays,
		} ) ) {
			await expect( el, `${ label } ${ prop }` ).toHaveCSS( prop, value );
		}
	}
}

for ( const name of Object.keys( BLOCKS ) ) {
	test.describe( `${ name } Custom colors in the editor`, () => {
		const createdIds = [];

		test.beforeEach( async ( { requestUtils } ) => {
			const registered = await requestUtils
				.rest( { path: `/wp/v2/block-types/${ name }` } )
				.then( () => true )
				.catch( () => false );
			test.skip(
				! registered,
				`${ name } is not registered (ACF Pro inactive).`
			);
		} );

		test.afterEach( async ( { requestUtils } ) => {
			while ( createdIds.length ) {
				await requestUtils.rest( {
					path: `/wp/v2/events/${ createdIds.pop() }`,
					method: 'DELETE',
					params: { force: true },
				} );
			}
		} );

		test( 'picked colors recolor the heading line, links and buttons in the preview', async ( {
			admin,
			editor,
			page,
			requestUtils,
		} ) => {
			const event = await requestUtils.rest( {
				path: '/wp/v2/events',
				method: 'POST',
				data: {
					title: `Custom colors editor ${ name }`,
					status: 'draft',
					content: blockMarkup( name ),
				},
			} );
			createdIds.push( event.id );

			await admin.editPost( event.id );
			const content = await getEditorContent( page, editor );

			// The block wrapper and the preview's own root both carry the
			// render.php wrapper class; the preview root is the inner one.
			const preview = content.locator( BLOCKS[ name ].wrapper ).last();
			const line = preview.locator( '.bordered-title' );
			await expect( line ).toHaveCSS( 'border-bottom-color', GREEN );

			await content.locator( BLOCKS[ name ].wrapper ).first().click();
			await editor.openDocumentSettingsSidebar();
			await page.getByRole( 'tab', { name: 'Styles' } ).click();
			await page
				.getByRole( 'radiogroup', { name: 'Styles' } )
				.getByRole( 'radio', { name: 'Custom', exact: true } )
				.click();

			// Block elements color: the line and every link and button.
			await pickColor( page, 'Block elements color', 'Color', BLOCK_HEX );
			await expect( line ).toHaveCSS( 'border-bottom-color', BLOCK_RGB );
			await expectElements(
				preview,
				linksAndButtons( BLOCK_RGB )[ name ]
			);

			// Heading line color: overrides the line, leaves the rest.
			await pickColor( page, 'Heading line color', 'Line', LINE_HEX );
			await expect( line ).toHaveCSS( 'border-bottom-color', LINE_RGB );
			await expectElements(
				preview,
				linksAndButtons( BLOCK_RGB )[ name ]
			);

			// The picks are block attributes, saved with the post.
			await editor.saveDraft();
			const saved = await requestUtils.rest( {
				path: `/wp/v2/events/${ event.id }`,
				params: { context: 'edit' },
			} );
			expect( saved.content.raw ).toContain(
				`"blockElementsColor":"${ BLOCK_HEX }"`
			);
			expect( saved.content.raw ).toContain(
				`"headingLineColor":"${ LINE_HEX }"`
			);
			expect( saved.content.raw ).toContain( 'is-style-custom' );
		} );
	} );
}
