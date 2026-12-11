<?php
/**
 * Tests for the Custom block style's "Block elements color" helper.
 *
 * Per-block coverage (that each event block puts this class and these custom
 * properties on its wrapper, and that its stylesheet applies them to each
 * themed element) lives in tests/Blocks/CustomColorsTest.php.
 *
 * @package LTMCore
 */

namespace LTMCore\Tests\Blocks\Shared;

use LTMCore\Blocks\Shared\BlockElementsColor;
use WP_UnitTestCase;

/**
 * @covers \LTMCore\Blocks\Shared\BlockElementsColor
 */
class BlockElementsColorTest extends WP_UnitTestCase {

	public function test_custom_style_with_a_color_emits_the_class_and_custom_properties() {
		$block = [
			'className'          => 'is-style-custom',
			'blockElementsColor' => '#123456',
		];

		$this->assertSame( 'has-block-elements-color', BlockElementsColor::class_name( $block ) );
		// 0.1 * 255 rounds to 26 = 0x1a.
		$this->assertSame(
			'--ltm-block-color: #123456; --ltm-block-color-tint: #1234561a;',
			BlockElementsColor::style( $block )
		);
	}

	public function test_three_digit_hex_is_expanded_so_the_tint_stays_valid() {
		// `#abc1a` would be an invalid colour; the alpha needs a 6-digit base.
		$block = [
			'className'          => 'is-style-custom',
			'blockElementsColor' => '#abc',
		];

		$this->assertSame(
			'--ltm-block-color: #aabbcc; --ltm-block-color-tint: #aabbcc1a;',
			BlockElementsColor::style( $block )
		);
	}

	public function test_custom_style_is_found_among_other_classes() {
		// Saved blocks often still carry the legacy pink-theme / blue-theme class.
		$block = [
			'className'          => 'pink-theme is-style-custom extra',
			'blockElementsColor' => '#123456',
		];

		$this->assertSame( 'has-block-elements-color', BlockElementsColor::class_name( $block ) );
		$this->assertNotSame( '', BlockElementsColor::style( $block ) );
	}

	/**
	 * @dataProvider provide_blocks_that_get_no_color
	 *
	 * @param array $block The ACF block array.
	 */
	public function test_nothing_is_emitted_unless_custom_with_a_valid_color( array $block ) {
		$this->assertSame( '', BlockElementsColor::class_name( $block ) );
		$this->assertSame( '', BlockElementsColor::style( $block ) );
	}

	public function provide_blocks_that_get_no_color() {
		return [
			'no style, no color'           => [ [] ],
			'color set, default style'     => [ [ 'blockElementsColor' => '#123456' ] ],
			'color set, Blue style'        => [
				[
					'className'          => 'is-style-blue-theme',
					'blockElementsColor' => '#123456',
				],
			],
			// A substring match would wrongly accept this.
			'class merely contains custom' => [
				[
					'className'          => 'is-style-custom-old',
					'blockElementsColor' => '#123456',
				],
			],
			'Custom style, no color'       => [ [ 'className' => 'is-style-custom' ] ],
			'Custom style, cleared color'  => [
				[
					'className'          => 'is-style-custom',
					'blockElementsColor' => '',
				],
			],
			'Custom style, not a hex'      => [
				[
					'className'          => 'is-style-custom',
					'blockElementsColor' => 'red; background: url(x)',
				],
			],
		];
	}

	/**
	 * The value goes through get_block_wrapper_attributes(), which runs
	 * safecss_filter_attr() and drops declarations it doesn't allow (it would
	 * strip an rgba() tint, for instance). Both properties must survive or
	 * the Custom colours silently fall back.
	 */
	public function test_custom_properties_survive_the_wrapper_style_filter() {
		$style = BlockElementsColor::style(
			[
				'className'          => 'is-style-custom',
				'blockElementsColor' => '#123456',
			]
		);

		$filtered = safecss_filter_attr( $style );

		$this->assertStringContainsString( '--ltm-block-color: #123456', $filtered );
		$this->assertStringContainsString( '--ltm-block-color-tint: #1234561a', $filtered );
	}
}
