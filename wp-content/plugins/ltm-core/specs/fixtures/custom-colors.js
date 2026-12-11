/**
 * Shared fixtures for the Custom block style colour specs
 * (specs/editor/custom-colors.spec.js, specs/frontend/custom-colors.spec.js):
 * acf/event-agenda-v2-block and acf/event-contact-us-block markup with
 * content for every element the Custom colours reach.
 */

// Arbitrary colours, chosen to be far from the theme's green / pink / blue.
const BLOCK_HEX = '#c0392b';
const BLOCK_RGB = 'rgb(192, 57, 43)';
const LINE_HEX = '#8e44ad';
const LINE_RGB = 'rgb(142, 68, 173)';

// The Default style's colour; what each element shows without Custom.
const GREEN = 'rgb(0, 180, 141)';

// Except the agenda description button, which shows its own legacy `blue`
// class colour without Custom.
const LEGACY_BLUE = 'rgb(0, 149, 218)';

/**
 * @param {Object} fields Field name => [ field key, value ].
 * @return {Object} ACF's flattened block data (`name` plus `_name` => key).
 */
const acfData = ( fields ) =>
	Object.fromEntries(
		Object.entries( fields ).flatMap( ( [ name, [ key, value ] ] ) => [
			[ name, value ],
			[ `_${ name }`, key ],
		] )
	);

const agendaItem = ( day, index, time, sameTime ) => {
	const prefix = `days_${ day }_agenda_items_${ index }_`;
	return {
		[ `${ prefix }time` ]: [ 'field_6940ba854ae54', time ],
		[ `${ prefix }title` ]: [
			'field_6940ba494ae52',
			`Session ${ day + 1 }.${ index + 1 }`,
		],
		[ `${ prefix }same_time_as_previous_item` ]: [
			'field_6942c8f1a3b01',
			sameTime ? '1' : '0',
		],
	};
};

const BLOCKS = {
	'acf/event-agenda-v2-block': {
		// Two days, so the day buttons render; two items on day one, so the
		// second carries the divider (the first-child has none). The first
		// item's description has a button like Flex Summit 2026's "RSVP",
		// legacy `blue` class included.
		data: acfData( {
			title: [ 'field_6940b8dea1eb0', 'Agenda' ],
			days: [ 'field_6940b928a1eb1', 2 ],
			days_0_day_title: [ 'field_6940b947a1eb2', 'Day one' ],
			days_0_agenda_items: [ 'field_6940ba294ae51', 2 ],
			...agendaItem( 0, 0, '09:00:00', false ),
			days_0_agenda_items_0_description: [
				'field_6940ba754ae53',
				'Join us. <a href="https://example.com/rsvp" class="cta-button blue" target="_blank">RSVP</a>',
			],
			...agendaItem( 0, 1, '10:00:00', false ),
			days_1_day_title: [ 'field_6940b947a1eb2', 'Day two' ],
			days_1_agenda_items: [ 'field_6940ba294ae51', 1 ],
			...agendaItem( 1, 0, '09:00:00', false ),
			display: [ 'field_6940bdb6e0eac', '1' ],
		} ),
		wrapper: '.wp-block-acf-event-agenda-v2-block',
	},
	'acf/event-contact-us-block': {
		data: acfData( {
			title: [ 'field_693f1ae9a9d04', 'Contact us' ],
			contact_links: [ 'field_693f1b0da9d05', 1 ],
			contact_links_0_title: [ 'field_693f1b2473331', 'Press' ],
			contact_links_0_description: [
				'field_693f1b2d73332',
				'<p>Write to <a href="mailto:press@example.com">our press team</a>.</p>',
			],
			contact_links_0_cta_link: [
				'field_693f1b4873333',
				{
					title: 'Email us',
					url: 'mailto:press@example.com',
					target: '',
				},
			],
			display: [ 'field_693f2615b556c', '1' ],
		} ),
		wrapper: '.wp-block-acf-event-contact-us-block',
	},
};

/**
 * Serializes a block the way core's serialize_block_attributes() does, so
 * HTML inside the ACF data cannot close the block comment early. Same as
 * specs/frontend/event-venue-block.spec.js.
 *
 * @param {string} name  Block name, a key of BLOCKS.
 * @param {Object} attrs Extra block attributes (className, colours).
 * @return {string} Block markup.
 */
const blockMarkup = ( name, attrs = {} ) => {
	const json = JSON.stringify( {
		name,
		data: BLOCKS[ name ].data,
		mode: 'preview',
		...attrs,
	} )
		.replace( /--/g, '\\u002d\\u002d' )
		.replace( /</g, '\\u003c' )
		.replace( />/g, '\\u003e' )
		.replace( /&/g, '\\u0026' )
		.replace( /\\"/g, '\\u0022' );

	return `<!-- wp:${ name } ${ json } /-->`;
};

/**
 * The elements "Block elements color" recolours in each block: selector
 * (relative to the block wrapper) => CSS property => expected colour, or
 * `hover` for a rule that applies on hover only. `stays` are properties
 * Custom leaves alone, checked so a test can't pass by recolouring everything.
 *
 * @param {string} color                 The expected block elements colour.
 * @param {string} [descriptionCtaColor] The agenda description button's, if not `color`.
 * @return {Object} Block name => element checks.
 */
const linksAndButtons = ( color, descriptionCtaColor = color ) => ( {
	'acf/event-agenda-v2-block': {
		'inactive day button': {
			selector: '.event-agenda-v2-day-button:not(.active)',
			css: { color, 'border-top-color': color },
		},
		'active day button': {
			selector: '.event-agenda-v2-day-button.active',
			css: {
				'background-color': color,
				'border-top-color': color,
			},
			stays: { color: 'rgb(255, 255, 255)' },
		},
		'agenda item time': {
			selector: '.event-agenda-v2-day:visible .event-agenda-v2-item-time',
			css: { color },
		},
		'agenda item divider': {
			selector:
				'.event-agenda-v2-day:visible .event-agenda-v2-item:nth-child(2)',
			css: { 'border-top-color': color },
		},
		'description CTA button': {
			selector: '.event-agenda-v2-item-description .cta-button',
			css: {
				color: descriptionCtaColor,
				'border-top-color': descriptionCtaColor,
			},
		},
		'description CTA button on hover': {
			selector: '.event-agenda-v2-item-description .cta-button',
			hover: true,
			css: { 'background-color': descriptionCtaColor },
			stays: { color: 'rgb(255, 255, 255)' },
		},
	},
	'acf/event-contact-us-block': {
		'card link': {
			selector: '.card-content a',
			css: { color },
		},
		'CTA button': {
			selector: '.cta-button',
			css: { color, 'border-top-color': color },
		},
		'CTA button on hover': {
			selector: '.cta-button',
			hover: true,
			css: { 'background-color': color },
			stays: { color: 'rgb(255, 255, 255)' },
		},
	},
} );

module.exports = {
	BLOCK_HEX,
	BLOCK_RGB,
	LINE_HEX,
	LINE_RGB,
	GREEN,
	LEGACY_BLUE,
	BLOCKS,
	blockMarkup,
	linksAndButtons,
};
