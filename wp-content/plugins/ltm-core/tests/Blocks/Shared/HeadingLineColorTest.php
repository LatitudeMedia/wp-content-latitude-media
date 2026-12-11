<?php
/**
 * Tests for the Custom block style's "Heading line color" helper.
 *
 * Per-block coverage (that each event block puts these attributes on its
 * `.bordered-title`, and that the stylesheet prefers this colour over the
 * block elements colour) lives in tests/Blocks/CustomColorsTest.php.
 *
 * @package LTMCore
 */

namespace LTMCore\Tests\Blocks\Shared;

use LTMCore\Blocks\Shared\HeadingLineColor;
use WP_UnitTestCase;

/**
 * @covers \LTMCore\Blocks\Shared\HeadingLineColor
 */
class HeadingLineColorTest extends WP_UnitTestCase {

	/**
	 * A custom property plus a data-* marker, never an inline
	 * `border-bottom-color: … !important`: ACF's editor preview rebuilds the
	 * markup as React elements and React drops `!important` values.
	 */
	public function test_custom_style_with_a_color_emits_the_marker_and_custom_property() {
		$block = [
			'className'        => 'is-style-custom',
			'headingLineColor' => '#abcdef',
		];

		$this->assertSame(
			' data-heading-line-color style="--ltm-heading-line-color: #abcdef;"',
			HeadingLineColor::attributes( $block )
		);
	}

	/**
	 * The line colour is independent of the block elements colour: it is
	 * emitted whether or not one is set, so it can override it.
	 */
	public function test_it_does_not_depend_on_the_block_elements_color() {
		$without = HeadingLineColor::attributes(
			[
				'className'        => 'is-style-custom',
				'headingLineColor' => '#abcdef',
			]
		);
		$with = HeadingLineColor::attributes(
			[
				'className'          => 'is-style-custom',
				'headingLineColor'   => '#abcdef',
				'blockElementsColor' => '#123456',
			]
		);

		$this->assertSame( $without, $with );
		$this->assertStringNotContainsString( '#123456', $with );
	}

	/**
	 * @dataProvider provide_blocks_that_get_no_line_color
	 *
	 * @param array $block The ACF block array.
	 */
	public function test_nothing_is_emitted_unless_custom_with_a_valid_color( array $block ) {
		$this->assertSame( '', HeadingLineColor::attributes( $block ) );
	}

	public function provide_blocks_that_get_no_line_color() {
		return [
			'no style, no color'           => [ [] ],
			'color set, default style'     => [ [ 'headingLineColor' => '#abcdef' ] ],
			'color set, Pink style'        => [
				[
					'className'        => 'is-style-pink-theme',
					'headingLineColor' => '#abcdef',
				],
			],
			'class merely contains custom' => [
				[
					'className'        => 'is-style-custom-old',
					'headingLineColor' => '#abcdef',
				],
			],
			'Custom style, no color'       => [ [ 'className' => 'is-style-custom' ] ],
			'Custom style, cleared color'  => [
				[
					'className'        => 'is-style-custom',
					'headingLineColor' => '',
				],
			],
			// Would otherwise break out of the style attribute.
			'Custom style, not a hex'      => [
				[
					'className'        => 'is-style-custom',
					'headingLineColor' => '#fff" onmouseover="alert(1)',
				],
			],
		];
	}
}
