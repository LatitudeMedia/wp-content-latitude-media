<?php
/**
 * Per-block tests for the Custom block style's two colours on the heading
 * event blocks (all but event-agenda-block, which doesn't need them):
 *
 *  - "Heading line color" (`headingLineColor`) recolours the line under the
 *    block's `.bordered-title`, and wins over the block elements colour.
 *  - "Block elements color" (`blockElementsColor`) recolours every element
 *    the Pink/Blue styles theme: links, buttons and accents.
 *
 * Each block's recoloured elements are listed once, in blocks(), as the
 * selector its Custom rule uses plus the declaration that carries the colour.
 * Two kinds of test read that list:
 *
 *  - Stylesheet tests check the committed build/<block>/style-index.css has
 *    the rule. The editor canvas and the front end load that same file, so
 *    this covers both, and also catches a build that was not regenerated.
 *  - Render tests render the block with both colours set and check the
 *    markup gives those rules something to match: the wrapper carries the
 *    class and custom properties, the heading carries the line colour, and
 *    every listed selector matches an element. Run twice per block: through
 *    render_block() (front end) and through ACF's acf/ajax/fetch-block
 *    rendering (editor preview). The editor path has no WP_Block, so core
 *    adds none of the supports-derived classes there.
 *
 * Neither kind can see the actual colour on screen. That is
 * specs/editor/custom-colors.spec.js and specs/frontend/custom-colors.spec.js
 * (agenda v2 and contact us).
 *
 * The render tests run in separate processes. ACF's block-meta state does
 * not reset between ACF block renders in one PHPUnit process (see
 * EventPreviewBlockRenderTest), and a fresh process sidesteps that. They
 * also fail on any PHP warning a render raises.
 *
 * @package LTMCore
 */

namespace LTMCore\Tests\Blocks;

use DOMDocument;
use DOMElement;
use DOMXPath;
use WP_UnitTestCase;

/**
 * @covers \LTMCore\Blocks\Shared\BlockElementsColor
 * @covers \LTMCore\Blocks\Shared\HeadingLineColor
 */
class CustomColorsTest extends WP_UnitTestCase {

	const BLOCK_COLOR = '#123456';
	const LINE_COLOR  = '#abcdef';

	const HEADING_LINE_RULE = 'border-bottom:5px solid var(--ltm-heading-line-color,var(--ltm-block-color))!important';

	/**
	 * Each block's wrapper selector and recoloured elements.
	 *
	 * `selector` is relative to the wrapper and copied from the block's Custom
	 * section in style.scss. `declarations` must all appear in that compiled
	 * rule. Elements with `inner` come from InnerBlocks content, which the
	 * editor mounts client-side, so they are absent from ACF's preview markup.
	 *
	 * @return array<string, array{root: string, elements: array<string, array>}>
	 */
	private static function blocks(): array {
		$color = 'var(--ltm-block-color)';
		$tint  = 'var(--ltm-block-color-tint)';

		return [
			'event-agenda-v2-block'   => [
				'root'     => '.event-agenda-v2-section.has-block-elements-color.content-block',
				'elements' => [
					'day button'                   => [
						'selector'     => '.event-agenda-v2-day-buttons .event-agenda-v2-day-button',
						'declarations' => [ "border-color:{$color}!important", "color:{$color}!important" ],
					],
					'active day button'            => [
						'selector'     => '.event-agenda-v2-day-buttons .event-agenda-v2-day-button.active',
						'declarations' => [ "background-color:{$color}!important", "border-color:{$color}!important" ],
					],
					'item divider'                 => [
						'selector'     => '.event-agenda-v2-agenda-items .event-agenda-v2-item',
						'declarations' => [ "border-top:2px solid {$color}!important" ],
					],
					'same-time divider'            => [
						'selector'     => '.event-agenda-v2-agenda-items .event-agenda-v2-item.same_time_as_previous_agenda_item .event-agenda-v2-item-content',
						'declarations' => [ "border-top:1px solid {$color}!important" ],
					],
					'item time'                    => [
						'selector'     => '.event-agenda-v2-agenda-items .event-agenda-v2-item-time',
						'declarations' => [ "color:{$color}!important" ],
					],
					// Authors write these into agenda item descriptions (e.g. Flex
					// Summit 2026's "RSVP" link), so the button is fixture content.
					'description CTA button'       => [
						'selector'     => '.cta-button',
						'declarations' => [
							"border:1px solid {$color}!important",
							"color:{$color}!important",
							"box-shadow:-10px 10px 0 0 {$tint}!important",
						],
					],
					'description CTA button hover' => [
						'selector'     => '.cta-button:hover',
						'declarations' => [ "background-color:{$color}!important" ],
					],
				],
			],
			'event-contact-us-block'  => [
				'root'     => '.contact-us-section.has-block-elements-color.content-block',
				'elements' => [
					'card link'        => [
						'selector'     => '.contact-us-cards-wrapper .contact-us-card .card-content p a',
						'declarations' => [ "color:{$color}" ],
					],
					'CTA button'       => [
						'selector'     => '.contact-us-cards-wrapper .contact-us-card .card-button .cta-button',
						'declarations' => [
							"border:1px solid {$color}!important",
							"color:{$color}!important",
							"box-shadow:-10px 10px 0 0 {$tint}!important",
						],
					],
					'CTA button hover' => [
						'selector'     => '.contact-us-cards-wrapper .contact-us-card .card-button .cta-button:hover',
						'declarations' => [ "background-color:{$color}!important" ],
					],
				],
			],
			'event-description-block' => [
				'root'     => '.event-description-block.has-block-elements-color.content-block',
				'elements' => [
					'content link'             => [
						'selector'     => 'article p a',
						'declarations' => [ "color:{$color}" ],
						'inner'        => true,
					],
					// A styled-button block in the inner content renders as
					// a.cta-button (eight published events have one).
					'content CTA button'       => [
						'selector'     => '.cta-button',
						'declarations' => [
							"border:1px solid {$color}!important",
							"color:{$color}!important",
							"box-shadow:-10px 10px 0 0 {$tint}!important",
						],
						'inner'        => true,
					],
					'content CTA button hover' => [
						'selector'     => '.cta-button:hover',
						'declarations' => [ "background-color:{$color}!important" ],
						'inner'        => true,
					],
				],
			],
			'event-speakers-block'    => [
				'root'     => '.our-team-section.has-block-elements-color.content-block',
				'elements' => [
					'speaker name hover'       => [
						'selector'     => '.team .content-folder .name:hover',
						'declarations' => [ "color:{$color}!important" ],
					],
					'photo shadow'             => [
						'selector'     => '.team .image-folder',
						'declarations' => [ "box-shadow:-10px 10px 0 0 {$tint}!important" ],
					],
					'modal close cross'        => [
						'selector'     => '.team .modal-content .modal-folder .cross:before',
						'declarations' => [ "background-color:{$color}!important" ],
					],
					'modal bio link'           => [
						'selector'     => '.team .modal-content .modal-folder .description a',
						'declarations' => [ "color:{$color}!important" ],
					],
					'modal close button'       => [
						'selector'     => '.team .modal-content .modal-folder .strict-button',
						'declarations' => [ "background-color:{$color}!important", "border-color:{$color}!important" ],
					],
					'modal close button hover' => [
						'selector'     => '.team .modal-content .modal-folder .strict-button:hover',
						'declarations' => [ "border-color:{$color}!important", "color:{$color}!important" ],
					],
				],
			],
			'event-sponsors-block'    => [
				'root'     => '.event-sponsors-section.has-block-elements-color.content-block',
				'elements' => [
					'modal logo border'    => [
						'selector'     => '.modal-content .modal-folder .bio img',
						'declarations' => [ "border:1px solid {$color}!important" ],
					],
					'modal link'           => [
						'selector'     => '.modal-content .modal-folder .description a',
						'declarations' => [ "color:{$color}!important" ],
					],
					'modal buttons'        => [
						'selector'     => '.modal-content .modal-folder .control-buttons .strict-button',
						'declarations' => [ "background-color:{$color}!important", "border-color:{$color}!important" ],
					],
					'modal buttons hover'  => [
						'selector'     => '.modal-content .modal-folder .control-buttons .strict-button:hover',
						'declarations' => [ "border-color:{$color}!important", "color:{$color}!important" ],
					],
				],
			],
			'event-venue-block'       => [
				'root'     => '.venue-section.has-block-elements-color.content-block',
				'elements' => [
					'link' => [
						'selector'     => 'a',
						'declarations' => [ "color:{$color}!important" ],
					],
				],
			],
		];
	}

	public function provide_blocks() {
		foreach ( array_keys( self::blocks() ) as $slug ) {
			yield $slug => [ $slug ];
		}
	}

	public function provide_elements() {
		foreach ( self::blocks() as $slug => $block ) {
			foreach ( array_keys( $block['elements'] ) as $label ) {
				yield "{$slug}: {$label}" => [ $slug, $label ];
			}
		}
	}

	public function provide_render_paths() {
		foreach ( array_keys( self::blocks() ) as $slug ) {
			yield "{$slug} (front end)" => [ $slug, 'front' ];
			yield "{$slug} (editor)" => [ $slug, 'editor' ];
		}
	}

	/*
	 * Stylesheet tests.
	 */

	/**
	 * The line is drawn in the heading line colour, and in the block elements
	 * colour only when no line colour is set. That fallback order is what
	 * makes the line colour override the block colour.
	 *
	 * @dataProvider provide_blocks
	 *
	 * @param string $slug Block directory name.
	 */
	public function test_stylesheet_draws_the_heading_line_in_the_line_color_over_the_block_color( $slug ) {
		$this->assertRuleHasDeclarations(
			$slug,
			self::blocks()[ $slug ]['root'] . ' .bordered-title',
			[ self::HEADING_LINE_RULE ]
		);
	}

	/**
	 * With only a line colour set the wrapper has no
	 * .has-block-elements-color class, so the rule above does not match.
	 * This rule colours the line on its own. It needs one class more than
	 * the theme's three-class `.our-team-section.pink-theme .bordered-title`
	 * to beat the legacy pink-theme / blue-theme classes.
	 *
	 * @dataProvider provide_blocks
	 *
	 * @param string $slug Block directory name.
	 */
	public function test_stylesheet_applies_a_line_color_without_a_block_color( $slug ) {
		$this->assertRuleHasDeclarations(
			$slug,
			'.content-block .bordered-title.bordered-title[data-heading-line-color]',
			[ 'border-bottom-color:var(--ltm-heading-line-color)!important' ]
		);
	}

	/**
	 * @dataProvider provide_elements
	 *
	 * @param string $slug  Block directory name.
	 * @param string $label Element label in blocks().
	 */
	public function test_stylesheet_recolors_each_element_with_the_block_color( $slug, $label ) {
		$block   = self::blocks()[ $slug ];
		$element = $block['elements'][ $label ];

		$this->assertRuleHasDeclarations(
			$slug,
			$block['root'] . ' ' . $element['selector'],
			$element['declarations']
		);
	}

	/*
	 * Render tests.
	 */

	/**
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 * @dataProvider provide_render_paths
	 *
	 * @param string $slug Block directory name.
	 * @param string $path 'front' or 'editor'.
	 */
	public function test_render_applies_both_colors_to_each_element( $slug, $path ) {
		$html  = $this->render( $slug, $path );
		$block = self::blocks()[ $slug ];
		$xpath = $this->xpath( $html );

		// The wrapper: the root of every Custom rule, carrying the block colour.
		$wrappers = $xpath->query( self::to_xpath( $block['root'] ) );
		$this->assertSame( 1, $wrappers->length, "No `{$block['root']}` wrapper in:\n{$html}" );

		$wrapper = $wrappers->item( 0 );
		$this->assertInstanceOf( DOMElement::class, $wrapper );
		$this->assertStringContainsString( '--ltm-block-color: ' . self::BLOCK_COLOR, $wrapper->getAttribute( 'style' ) );
		$this->assertStringContainsString( '--ltm-block-color-tint: ' . self::BLOCK_COLOR . '1a', $wrapper->getAttribute( 'style' ) );

		// The heading: carries the line colour itself, which is what the
		// stylesheet prefers over the inherited block colour.
		$headings = $xpath->query( self::to_xpath( $block['root'] . ' .bordered-title[data-heading-line-color]' ) );
		$this->assertSame( 1, $headings->length, "No marked .bordered-title in:\n{$html}" );
		$heading = $headings->item( 0 );
		$this->assertInstanceOf( DOMElement::class, $heading );
		$this->assertSame( '--ltm-heading-line-color: ' . self::LINE_COLOR . ';', $heading->getAttribute( 'style' ) );

		// Every recoloured element is there for its rule to match.
		foreach ( $block['elements'] as $label => $element ) {
			if ( 'editor' === $path && ! empty( $element['inner'] ) ) {
				continue;
			}
			$this->assertGreaterThan(
				0,
				$xpath->query( self::to_xpath( $block['root'] . ' ' . $element['selector'] ) )->length,
				"{$label}: `{$element['selector']}` matches nothing in:\n{$html}"
			);
		}
	}

	/*
	 * Helpers.
	 */

	/**
	 * Asserts the block's compiled stylesheet has a rule for exactly
	 * $selector (one entry of a selector list counts) with every declaration.
	 *
	 * @param string   $slug         Block directory name.
	 * @param string   $selector     Full selector.
	 * @param string[] $declarations Minified declarations, e.g. `color:red`.
	 */
	private function assertRuleHasDeclarations( $slug, $selector, array $declarations ) {
		$file = dirname( __DIR__, 2 ) . "/build/{$slug}/style-index.css";
		$this->assertFileExists( $file );

		// Innermost `selector{declarations}` pairs; an @media prelude is left
		// outside the match because it is followed by `{` not `}`.
		preg_match_all( '/([^{}]+)\{([^{}]*)\}/', file_get_contents( $file ), $matches, PREG_SET_ORDER );

		$found = [];
		foreach ( $matches as $match ) {
			if ( in_array( $selector, array_map( 'trim', explode( ',', $match[1] ) ), true ) ) {
				$found = array_merge( $found, explode( ';', $match[2] ) );
			}
		}

		$this->assertNotEmpty( $found, "build/{$slug}/style-index.css has no `{$selector}` rule." );
		foreach ( $declarations as $declaration ) {
			$this->assertContains( $declaration, $found, "`{$selector}` lacks `{$declaration}`." );
		}
	}

	/**
	 * Renders the block with the Custom style and both colours, as the front
	 * end or the editor preview would.
	 *
	 * @param string $slug Block directory name.
	 * @param string $path 'front' or 'editor'.
	 * @return string
	 */
	private function render( $slug, $path ) {
		$event_id = self::factory()->post->create( [ 'post_type' => 'events' ] );
		[ $data, $inner ] = $this->fixture( $slug );

		$attrs = [
			'name'               => "acf/{$slug}",
			'data'               => $data,
			'mode'               => 'preview',
			'className'          => 'is-style-custom',
			'blockElementsColor' => self::BLOCK_COLOR,
			'headingLineColor'   => self::LINE_COLOR,
		];

		global $post;
		$post = get_post( $event_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );

		if ( 'editor' === $path ) {
			// What acf_ajax_fetch_block() does: an admin request, no WP_Block.
			set_current_screen( 'post' );
			$html = acf_rendered_block( $attrs, '', true, $event_id, null, [ 'postId' => $event_id ], true );
		} else {
			$html = do_blocks( get_comment_delimited_block_content( "acf/{$slug}", $attrs, $inner ) );
		}

		wp_reset_postdata();

		return $html;
	}

	/**
	 * ACF block data (flattened `name` / `_name` => field key pairs) that
	 * makes every recoloured element render, and any inner block markup.
	 *
	 * @param string $slug Block directory name.
	 * @return array{0: array, 1: string}
	 */
	private function fixture( $slug ) {
		$link = '<p>See <a href="https://example.com/">the details</a>.</p>';

		switch ( $slug ) {
			case 'event-agenda-v2-block':
				$item = static function ( $day, $index, $time, $same_time ) {
					$prefix = "days_{$day}_agenda_items_{$index}_";
					return [
						"{$prefix}time"                       => [ 'field_6940ba854ae54', $time ],
						"{$prefix}title"                      => [ 'field_6940ba494ae52', "Session {$day}.{$index}" ],
						"{$prefix}same_time_as_previous_item" => [ 'field_6942c8f1a3b01', $same_time ? '1' : '0' ],
					];
				};
				// Two days so the day buttons render; a same-time item for its
				// divider; a description button like Flex Summit 2026's, legacy
				// `blue` class included.
				return [
					self::acf_data(
						[
							'title'                             => [ 'field_6940b8dea1eb0', 'Agenda' ],
							'days'                              => [ 'field_6940b928a1eb1', 2 ],
							'days_0_day_title'                  => [ 'field_6940b947a1eb2', 'Day one' ],
							'days_0_agenda_items'               => [ 'field_6940ba294ae51', 2 ],
							'days_0_agenda_items_0_description' => [ 'field_6940ba754ae53', 'Join us. <a href="https://example.com/rsvp" class="cta-button blue" target="_blank">RSVP</a>' ],
							'days_1_day_title'                  => [ 'field_6940b947a1eb2', 'Day two' ],
							'days_1_agenda_items'               => [ 'field_6940ba294ae51', 1 ],
							'display'                           => [ 'field_6940bdb6e0eac', '1' ],
						]
						+ $item( 0, 0, '09:00:00', false )
						+ $item( 0, 1, '', true )
						+ $item( 1, 0, '10:00:00', false )
					),
					'',
				];

			case 'event-contact-us-block':
				return [
					self::acf_data(
						[
							'title'                         => [ 'field_693f1ae9a9d04', 'Contact us' ],
							'contact_links'                 => [ 'field_693f1b0da9d05', 1 ],
							'contact_links_0_title'         => [ 'field_693f1b2473331', 'Press' ],
							'contact_links_0_description'   => [ 'field_693f1b2d73332', $link ],
							'contact_links_0_cta_link'      => [
								'field_693f1b4873333',
								[
									'title'  => 'Email us',
									'url'    => 'mailto:press@example.com',
									'target' => '',
								],
							],
							'display'                       => [ 'field_693f2615b556c', '1' ],
						]
					),
					'',
				];

			case 'event-description-block':
				return [
					self::acf_data(
						[
							'title'   => [ 'field_674595b6064e9', 'About' ],
							'display' => [ 'field_674481518f9b5', '1' ],
						]
					),
					"<!-- wp:paragraph -->\n{$link}\n<!-- /wp:paragraph -->\n"
					. get_comment_delimited_block_content(
						'acf/styled-button-block',
						[
							'name' => 'acf/styled-button-block',
							'data' => self::acf_data(
								[
									'button' => [
										'field_673b3369c9f60',
										[
											'title'  => 'Register',
											'url'    => 'https://example.com/register',
											'target' => '',
										],
									],
								]
							),
							'mode' => 'preview',
						],
						''
					),
				];

			case 'event-speakers-block':
				// The post content is the speaker modal's bio.
				$speaker = self::factory()->post->create(
					[
						'post_type'    => 'speakers',
						'post_title'   => 'Ada Lovelace',
						'post_content' => $link,
					]
				);
				return [
					self::acf_data(
						[
							'title'    => [ 'field_674597fdb07ad', 'Speakers' ],
							'speakers' => [ 'field_67459804b07ae', [ $speaker ] ],
							'display'  => [ 'field_67449c4ecdcda', '1' ],
						]
					),
					'',
				];

			case 'event-sponsors-block':
				$sponsor = self::factory()->post->create(
					[
						'post_type'    => 'sponsors',
						'post_title'   => 'Acme',
						'post_content' => $link,
					]
				);
				// The modal's logo is the featured image. An attachment with no
				// file still renders an <img>, which is all the border rule needs.
				$logo = self::factory()->attachment->create_object(
					'acme.png',
					$sponsor,
					[ 'post_mime_type' => 'image/png' ]
				);
				set_post_thumbnail( $sponsor, $logo );
				return [
					self::acf_data(
						[
							'title'                        => [ 'field_6745aa4b00418', 'Sponsors' ],
							'sponsors_category'            => [ 'field_6745aa6b00419', 1 ],
							'sponsors_category_0_title'    => [ 'field_6745ad27e802f', 'Gold' ],
							'sponsors_category_0_sponsors' => [ 'field_6745ad2ee8030', [ $sponsor ] ],
							'display'                      => [ 'field_67449c54b1bf1', '1' ],
						]
					),
					'',
				];

			case 'event-venue-block':
				return [
					self::acf_data(
						[
							'additional_info' => [ 'field_6745c801bdaff', $link ],
							'display'         => [ 'field_6744a68e8404b', '1' ],
						]
					),
					'',
				];
		}

		$this->fail( "No fixture for {$slug}." );
	}

	/**
	 * @param array<string, array{0: string, 1: mixed}> $fields name => [ key, value ].
	 * @return array ACF's flattened block data.
	 */
	private static function acf_data( array $fields ) {
		$data = [];
		foreach ( $fields as $name => [ $key, $value ] ) {
			$data[ $name ]      = $value;
			$data[ "_{$name}" ] = $key;
		}
		return $data;
	}

	/**
	 * @param string $html Rendered block markup.
	 * @return DOMXPath
	 */
	private function xpath( $html ) {
		$document = new DOMDocument();
		libxml_use_internal_errors( true );
		$document->loadHTML( '<?xml encoding="utf-8"?><body>' . $html . '</body>' );
		libxml_clear_errors();
		return new DOMXPath( $document );
	}

	/**
	 * Converts the simple descendant selectors used in blocks() (tags,
	 * classes, [attribute] and pseudo-classes, joined by spaces) to XPath.
	 * Pseudo-classes and pseudo-elements are dropped: `.name:hover` styles
	 * the `.name` element.
	 *
	 * @param string $selector CSS selector.
	 * @return string
	 */
	private static function to_xpath( $selector ) {
		$steps = [];
		foreach ( preg_split( '/\s+/', trim( $selector ) ) as $compound ) {
			$compound = preg_replace( '/::?[\w-]+/', '', $compound );
			preg_match( '/^[a-z][a-z0-9]*/i', $compound, $tag );
			preg_match_all( '/\.([\w-]+)/', $compound, $classes );
			preg_match_all( '/\[([\w-]+)\]/', $compound, $attributes );

			$predicates = '';
			foreach ( $classes[1] as $class ) {
				$predicates .= "[contains(concat(' ', normalize-space(@class), ' '), ' {$class} ')]";
			}
			foreach ( $attributes[1] as $attribute ) {
				$predicates .= "[@{$attribute}]";
			}

			$steps[] = ( $tag[0] ?? '*' ) . $predicates;
		}
		return '//' . implode( '//', $steps );
	}
}
