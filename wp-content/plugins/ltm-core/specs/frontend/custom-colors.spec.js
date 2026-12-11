/**
 * Frontend tests for the Custom block style's colours on the agenda v2 and
 * contact us blocks: "Heading line color" recolours the line under the
 * heading and overrides "Block elements color", which recolours the links
 * and buttons.
 *
 * Asserts computed colours, so it covers what PHPUnit can't
 * (tests/Blocks/CustomColorsTest.php checks the markup and rules exist for
 * all seven blocks): that the rules actually win against the theme's
 * stylesheets. The editor side is specs/editor/custom-colors.spec.js.
 *
 * Primary render coverage needs ACF Pro, which CI drops, so like the other
 * frontend specs this one only runs locally.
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
	LEGACY_BLUE,
	BLOCKS,
	blockMarkup,
	linksAndButtons,
} = require( '../fixtures/custom-colors' );

/**
 * @param {import('@playwright/test').Locator} block  The block wrapper.
 * @param {Object}                             checks Label => element check, from linksAndButtons().
 */
const expectElements = async ( block, checks ) => {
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
		if ( check.hover ) {
			// Move off so the next check sees the element at rest.
			await block.page().mouse.move( 0, 0 );
		}
	}
};

for ( const name of Object.keys( BLOCKS ) ) {
	test.describe( `${ name } Custom colors on the frontend`, () => {
		const createdIds = [];

		const visit = async ( page, requestUtils, attrs ) => {
			const event = await requestUtils.rest( {
				path: '/wp/v2/events',
				method: 'POST',
				data: {
					title: `Custom colors ${ name }`,
					status: 'publish',
					content: blockMarkup( name, attrs ),
				},
			} );
			createdIds.push( event.id );

			await page.setViewportSize( { width: 1280, height: 900 } );
			await page.goto( event.link );

			const block = page.locator( BLOCKS[ name ].wrapper );
			await expect( block ).toBeVisible();
			return block;
		};

		test.afterEach( async ( { requestUtils } ) => {
			while ( createdIds.length ) {
				await requestUtils.rest( {
					path: `/wp/v2/events/${ createdIds.pop() }`,
					method: 'DELETE',
					params: { force: true },
				} );
			}
		} );

		test( 'block elements color recolors the heading line, links and buttons', async ( {
			page,
			requestUtils,
		} ) => {
			const block = await visit( page, requestUtils, {
				className: 'is-style-custom',
				blockElementsColor: BLOCK_HEX,
			} );

			await expect( block.locator( '.bordered-title' ) ).toHaveCSS(
				'border-bottom-color',
				BLOCK_RGB
			);
			await expectElements( block, linksAndButtons( BLOCK_RGB )[ name ] );
		} );

		test( 'heading line color overrides the block elements color on the line only', async ( {
			page,
			requestUtils,
		} ) => {
			const block = await visit( page, requestUtils, {
				className: 'is-style-custom',
				blockElementsColor: BLOCK_HEX,
				headingLineColor: LINE_HEX,
			} );

			await expect( block.locator( '.bordered-title' ) ).toHaveCSS(
				'border-bottom-color',
				LINE_RGB
			);
			await expectElements( block, linksAndButtons( BLOCK_RGB )[ name ] );
		} );

		test( 'heading line color works without a block elements color', async ( {
			page,
			requestUtils,
		} ) => {
			const block = await visit( page, requestUtils, {
				className: 'is-style-custom',
				headingLineColor: LINE_HEX,
			} );

			await expect( block.locator( '.bordered-title' ) ).toHaveCSS(
				'border-bottom-color',
				LINE_RGB
			);
			await expectElements(
				block,
				linksAndButtons( GREEN, LEGACY_BLUE )[ name ]
			);
		} );

		test( 'both colors are ignored outside the Custom style', async ( {
			page,
			requestUtils,
		} ) => {
			// Switching style away from Custom leaves the attributes saved.
			const block = await visit( page, requestUtils, {
				className: 'is-style-default',
				blockElementsColor: BLOCK_HEX,
				headingLineColor: LINE_HEX,
			} );

			await expect( block.locator( '.bordered-title' ) ).toHaveCSS(
				'border-bottom-color',
				GREEN
			);
			await expectElements(
				block,
				linksAndButtons( GREEN, LEGACY_BLUE )[ name ]
			);
		} );
	} );
}
