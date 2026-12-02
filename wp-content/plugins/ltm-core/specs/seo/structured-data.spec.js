/**
 * Validates the schema.org JSON-LD on each page type whose structured data
 * ltm-core adds to or changes (includes/Seo/*), as a visitor receives it, with
 * Adobe's structured-data-validator.
 *
 * The PHPUnit tests in tests/Seo/ check what the schema builders return; this
 * checks the graph Yoast actually renders once our filters have run, against
 * the schema.org vocabulary. A test fails on any validator ERROR and on any
 * property schema.org doesn't define (a typo, say). Other warnings, such as
 * optional fields missing on Yoast's own nodes, are attached to the report.
 *
 * Yoast SEO (free) is installed by bin/wp-env-after-start*.sh but left
 * inactive; it's activated for this file only. Yoast Premium and Yoast News,
 * which production also runs, need licences and aren't covered.
 *
 * Run alone with `npm run test:schema`.
 */

/**
 * External dependencies
 */
const { execFileSync } = require( 'child_process' );
const fs = require( 'fs' );
const path = require( 'path' );
// Both are ES modules with only a default export (the validator README's
// named import doesn't exist).
const Validator = require( '@adobe/structured-data-validator' ).default;
const WebAutoExtractor = require( '@marbec/web-auto-extractor' ).default;

/**
 * WordPress dependencies
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

const PLUGIN_ROOT = path.join( __dirname, '..', '..' );

// Pinned so results only change when we change this. Releases are listed at
// https://github.com/schemaorg/schemaorg/tree/main/data/releases.
const SCHEMA_ORG_VERSION = '30.1';
const SCHEMA_ORG_URL = `https://raw.githubusercontent.com/schemaorg/schemaorg/main/data/releases/${ SCHEMA_ORG_VERSION }/schemaorg-all-https.jsonld`;
const SCHEMA_ORG_CACHE = path.join(
	PLUGIN_ROOT,
	'node_modules',
	'.cache',
	`schemaorg-${ SCHEMA_ORG_VERSION }.jsonld`
);

/**
 * Each page under test: its fixture from fixtures/seed.php, and the root
 * `@type`s its graph must contain, so a test can't pass with nothing to
 * validate.
 */
const CASES = [
	{
		name: 'glossary index page',
		fixture: 'glossaryIndex',
		types: [ 'WebPage', 'DefinedTermSet' ],
	},
	{
		name: 'glossary term',
		fixture: 'glossaryTerm',
		types: [ 'WebPage', 'DefinedTerm', 'BreadcrumbList' ],
	},
	{
		name: 'post linking glossary terms',
		fixture: 'post',
		types: [ 'WebPage', 'Article' ],
	},
	{
		name: 'industry news',
		fixture: 'industryNews',
		types: [ 'WebPage', 'NewsArticle' ],
	},
	{
		name: 'resource with a sponsor',
		fixture: 'resource',
		types: [ 'WebPage', 'NewsArticle' ],
	},
	{
		name: 'webinar event',
		fixture: 'webinar',
		types: [ 'WebPage', 'Event' ],
	},
	{
		name: 'conference event',
		fixture: 'conference',
		types: [ 'WebPage', 'Event' ],
	},
];

/**
 * Runs WP-CLI on the tests instance.
 *
 * @param {...string} args WP-CLI arguments.
 * @return {string} Command output.
 */
const wp = ( ...args ) =>
	execFileSync( 'npx', [ 'wp-env', 'run', 'tests-cli', 'wp', ...args ], {
		cwd: PLUGIN_ROOT,
		stdio: 'pipe',
		encoding: 'utf8',
	} );

/**
 * The schema.org vocabulary, downloaded once and cached under node_modules.
 *
 * @return {Promise<Object>} Parsed schemaorg-all-https.jsonld.
 */
async function loadVocabulary() {
	if ( fs.existsSync( SCHEMA_ORG_CACHE ) ) {
		return JSON.parse( fs.readFileSync( SCHEMA_ORG_CACHE, 'utf8' ) );
	}

	const response = await fetch( SCHEMA_ORG_URL );
	if ( ! response.ok ) {
		throw new Error(
			`Couldn't download the schema.org vocabulary (HTTP ${ response.status }) from ${ SCHEMA_ORG_URL }`
		);
	}

	const text = await response.text();
	const vocabulary = JSON.parse( text );
	fs.mkdirSync( path.dirname( SCHEMA_ORG_CACHE ), { recursive: true } );
	fs.writeFileSync( SCHEMA_ORG_CACHE, text );

	return vocabulary;
}

/**
 * One line per issue, for assertion messages.
 *
 * @param {Object} issue Validator issue.
 * @return {string} Readable summary.
 */
const describeIssue = ( issue ) =>
	`${ issue.severity } at ${ ( issue.path ?? [] )
		.map( ( step ) => step.property ?? `${ step.type }[${ step.index }]` )
		.join( ' > ' ) }: ${ issue.issueMessage }`;

test.describe( 'Structured data', () => {
	let fixtures;
	let validator;

	test.beforeAll( async () => {
		validator = new Validator( await loadVocabulary() );

		wp( 'plugin', 'activate', 'wordpress-seo' );

		const output = wp(
			'eval-file',
			'wp-content/plugins/ltm-core/specs/seo/fixtures/seed.php'
		);
		// wp-env adds its own status lines around the command's output.
		const json = output
			.split( '\n' )
			.find( ( line ) => line.startsWith( '{' ) );
		fixtures = JSON.parse( json );
	} );

	test.afterAll( () => {
		if ( fixtures ) {
			wp(
				'post',
				'delete',
				...Object.values( fixtures ).map( ( { id } ) => String( id ) ),
				'--force'
			);
		}

		wp( 'plugin', 'deactivate', 'wordpress-seo' );
	} );

	for ( const { name, fixture, types } of CASES ) {
		test( `${ name } has valid JSON-LD`, async () => {
			const { url } = fixtures[ fixture ];

			// Plain fetch rather than the `request` fixture, which carries the
			// admin session: the graph should be what a crawler gets.
			const response = await fetch( url );
			expect( response.ok, `GET ${ url }` ).toBe( true );

			const extracted = new WebAutoExtractor( {
				addLocation: true,
				embedSource: [ 'rdfa', 'microdata' ],
			} ).parse( await response.text() );

			expect(
				Object.keys( extracted.jsonld ),
				`JSON-LD root types on ${ url }`
			).toEqual( expect.arrayContaining( types ) );

			const issues = await validator.validate( extracted );
			const failing = issues.filter(
				( issue ) =>
					issue.severity === 'ERROR' ||
					issue.errorType === 'schemaOrg'
			);
			const others = issues.filter(
				( issue ) => ! failing.includes( issue )
			);

			if ( others.length ) {
				await test.info().attach( 'validator-warnings.txt', {
					body: others.map( describeIssue ).join( '\n' ),
					contentType: 'text/plain',
				} );
			}

			expect(
				failing.map( describeIssue ),
				`structured data issues on ${ url }`
			).toEqual( [] );
		} );
	}
} );
