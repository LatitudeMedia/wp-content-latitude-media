<?php
/**
 * Seeds one page of each type whose JSON-LD specs/seo/structured-data.spec.js
 * validates, and prints `{ "<case>": { "id": 1, "url": "..." }, ... }` as
 * JSON on a single line. Run through `wp eval-file` on the tests instance,
 * with Yoast SEO already active.
 *
 * Fields and meta mirror the PHPUnit setups in tests/Seo/*Test.php.
 *
 * @package LTMCore
 */

use LTMCore\PostTypes\Glossary;

// Yoast only outputs its Organization node (the Event organizer and the
// default Article author) once the site represents a company with a name and
// a logo. Any image will do for the logo.
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$ltm_logo_file = wp_tempnam( 'ltm-logo.png' );
copy( get_template_directory() . '/screenshot.png', $ltm_logo_file );
$ltm_logo = media_handle_sideload( [ 'name' => 'ltm-logo.png', 'tmp_name' => $ltm_logo_file ], 0 );
if ( is_wp_error( $ltm_logo ) ) {
	WP_CLI::error( "Couldn't create the logo: " . $ltm_logo->get_error_message() );
}

$ltm_titles                      = (array) get_option( 'wpseo_titles', [] );
$ltm_titles['company_or_person'] = 'company';
$ltm_titles['company_name']      = 'Latitude Media';
$ltm_titles['company_logo']      = wp_get_attachment_url( $ltm_logo );
$ltm_titles['company_logo_id']   = $ltm_logo;
update_option( 'wpseo_titles', $ltm_titles );

$ltm_create = static function ( $post_type, $title, $meta = [], $extra = [] ) {
	$id = wp_insert_post(
		array_merge(
			[
				'post_type'    => $post_type,
				'post_title'   => $title,
				'post_status'  => 'publish',
				'post_author'  => 1,
				'post_content' => '<!-- wp:paragraph --><p>Structured data fixture.</p><!-- /wp:paragraph -->',
			],
			$extra
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( "Couldn't create {$post_type} '{$title}': " . $id->get_error_message() );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	return $id;
};

$ltm_index = $ltm_create( 'page', 'Glossary', [], [ 'post_content' => '<!-- wp:latitudemedia/glossary-index /-->' ] );

$ltm_battery = $ltm_create( 'glossary', 'Battery storage', [], [ 'post_excerpt' => 'Systems that store electricity for later use.' ] );
$ltm_grid    = $ltm_create( 'glossary', 'Grid', [], [ 'post_excerpt' => 'The network that delivers electricity.' ] );

$ltm_article = $ltm_create( 'post', 'Batteries on the grid' );
update_field( Glossary::POST_ABOUT_FIELD, [ $ltm_battery ], $ltm_article );
update_field( Glossary::POST_MENTIONS_FIELD, [ $ltm_grid ], $ltm_article );

$ltm_news = $ltm_create(
	'industry-news',
	'Vantage raises funding',
	[
		'company_name' => 'Vantage',
		'company_link' => 'https://vantage.example/',
	]
);

$ltm_sponsor  = $ltm_create( 'sponsors', 'Acme Energy', [ 'website_link' => 'https://acme.example/' ] );
$ltm_resource = $ltm_create( 'resources', 'The storage playbook', [ 'sponsor' => (string) $ltm_sponsor ] );

$ltm_webinar = $ltm_create(
	'events',
	'Storage webinar',
	[
		'start_date' => '2027-03-04 13:00:00',
		'end_date'   => '2027-03-04 14:00:00',
		'timezone'   => 'ET',
		'event_type' => 'webinar',
	]
);

$ltm_conference = $ltm_create(
	'events',
	'Transition summit',
	[
		'start_date'              => '2027-05-10 09:00:00',
		'end_date'                => '2027-05-11 17:00:00',
		'timezone'                => 'CT',
		'event_type'              => 'conference',
		'location'                => 'Austin, TX',
		'seo_venue_name'          => 'Austin Convention Center',
		'seo_street_address'      => '500 E Cesar Chavez St',
		'seo_city'                => 'Austin',
		'seo_region'              => 'TX',
		'seo_postal_code'         => '78701',
		'seo_country'             => 'US',
		'seo_event_status'        => 'EventRescheduled',
		'seo_previous_start_date' => '2027-04-12 09:00:00',
		'seo_ticket_price'        => '499',
		'seo_ticket_currency'     => 'usd',
		'seo_ticket_url'          => 'https://tickets.example/transition',
		'seo_ticket_availability' => 'InStock',
		'seo_tickets_on_sale'     => '2026-12-01 09:00:00',
	]
);

update_field( Glossary::RELATED_TERMS_FIELD, [ $ltm_grid ], $ltm_battery );
update_field( Glossary::SUBJECT_OF_FIELD, [ $ltm_article, $ltm_conference ], $ltm_battery );
update_field( Glossary::MENTIONED_IN_FIELD, [ $ltm_news ], $ltm_battery );
update_field( 'field_ltm_glossary_abbreviation', 'BESS', $ltm_battery );
update_field( 'field_ltm_glossary_synonyms', [ [ 'field_ltm_glossary_synonym' => 'Grid battery' ] ], $ltm_battery );

$ltm_fixtures = [];
foreach (
	[
		'glossaryIndex' => $ltm_index,
		'glossaryTerm'  => $ltm_battery,
		'relatedTerm'   => $ltm_grid,
		'post'          => $ltm_article,
		'industryNews'  => $ltm_news,
		'sponsor'       => $ltm_sponsor,
		'resource'      => $ltm_resource,
		'webinar'       => $ltm_webinar,
		'conference'    => $ltm_conference,
		'logo'          => $ltm_logo,
	] as $ltm_case => $ltm_id
) {
	$ltm_fixtures[ $ltm_case ] = [ 'id' => $ltm_id, 'url' => get_permalink( $ltm_id ) ];
}

echo wp_json_encode( $ltm_fixtures ) . "\n";
