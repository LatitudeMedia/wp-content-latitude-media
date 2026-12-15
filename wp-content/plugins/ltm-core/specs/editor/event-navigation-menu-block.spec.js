/**
 * Editor tests for acf/event-navigation-menu-block's Custom style color
 * panels (src/event-navigation-menu-block/editor.js): picking a color in the
 * Styles tab must show up in the block's preview.
 *
 * Same approach as specs/editor/custom-colors.spec.js. Skips when ACF Pro is
 * absent (CI drops it). The frontend side is
 * specs/frontend/event-navigation-menu-block.spec.js.
 */

/**
 * WordPress dependencies
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

const BLOCK_NAME = 'acf/event-navigation-menu-block';
const WRAPPER = '.wp-block-acf-event-navigation-menu-block';

const blockMarkup = () => {
	const data = {
		navigation_links: 1,
		_navigation_links: 'field_693f9e96e2b85',
		navigation_links_0_title: 'Overview',
		_navigation_links_0_title: 'field_693f9eb4e2b86',
		navigation_links_0_anchor: 'overview',
		_navigation_links_0_anchor: 'field_693f9eede2b87',
		button_one: {
			title: 'Register interest',
			url: 'https://example.com/register',
			target: '_blank',
		},
		_button_one: 'field_6940019f6c2cb',
		button_two: '',
		_button_two: 'field_694001bf6c2cc',
		display: '1',
		_display: 'field_693fa5029694a',
	};
	// The legacy `blue-theme` class, still on saved blocks (e.g. Flex Summit
	// 2026), must not override the Custom colors.
	const attrs = {
		name: BLOCK_NAME,
		data,
		mode: 'preview',
		className: 'blue-theme',
	};
	return `<!-- wp:acf/event-navigation-menu-block ${ JSON.stringify( attrs ) } /-->`;
};

/**
 * Same as specs/editor/custom-colors.spec.js.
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
 * Same as specs/editor/custom-colors.spec.js.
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

	const input = page.getByRole( 'textbox', { name: 'Hex color' } );
	await input.fill( hex.replace( '#', '' ) );
	await input.press( 'Enter' );

	await page.keyboard.press( 'Escape' );
	await expect( input ).toBeHidden();
	await page.keyboard.press( 'Escape' );
	await expect( dropdown ).toBeHidden();
}

test.describe( 'Event navigation menu block Custom colors in the editor', () => {
	const createdIds = [];

	test.beforeEach( async ( { requestUtils } ) => {
		const registered = await requestUtils
			.rest( { path: `/wp/v2/block-types/${ BLOCK_NAME }` } )
			.then( () => true )
			.catch( () => false );
		test.skip( ! registered, `${ BLOCK_NAME } is not registered (ACF Pro inactive).` );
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

	test( 'picked colors show in the preview', async ( {
		admin,
		editor,
		page,
		requestUtils,
	} ) => {
		const event = await requestUtils.rest( {
			path: '/wp/v2/events',
			method: 'POST',
			data: {
				title: 'Nav menu custom colors editor',
				status: 'draft',
				content: blockMarkup(),
			},
		} );
		createdIds.push( event.id );

		await admin.editPost( event.id );
		const content = await getEditorContent( page, editor );

		const preview = content.locator( `${ WRAPPER } .navigation-menu-section` );
		const button = preview.locator( '.nav-button' );
		await expect( button ).toBeVisible();

		await content.locator( WRAPPER ).first().click();
		await editor.openDocumentSettingsSidebar();
		await page.getByRole( 'tab', { name: 'Styles' } ).click();
		await page
			.getByRole( 'radiogroup', { name: 'Styles' } )
			.getByRole( 'radio', { name: 'Custom', exact: true } )
			.click();

		await pickColor( page, 'Button colors', 'Background', '#123456' );
		await expect( button ).toHaveCSS( 'background-color', 'rgb(18, 52, 86)' );

		await pickColor( page, 'Button colors', 'Text', '#fedcba' );
		await expect( button ).toHaveCSS( 'color', 'rgb(254, 220, 186)' );

		await pickColor(
			page,
			'Menu hover and active colors',
			'Background',
			'#aabbcc'
		);
		const link = preview.locator( '.navigation-menu-links a' ).first();
		await link.hover();
		await expect( link ).toHaveCSS( 'background-color', 'rgb(170, 187, 204)' );
	} );
} );
