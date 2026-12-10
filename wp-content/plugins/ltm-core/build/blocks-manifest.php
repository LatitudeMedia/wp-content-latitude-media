<?php
// This file is generated. Do not modify it manually.
return array(
	'category-post-listing' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'latitudemedia/category-post-listing',
		'version' => '0.1.2',
		'title' => 'Category Post Listing',
		'category' => 'ltm-common-blocks',
		'icon' => 'list-view',
		'description' => 'List published posts by category, optionally scoped to posts tagged for the current thematic page.',
		'keywords' => array(
			'category',
			'posts',
			'listing',
			'thematic'
		),
		'example' => array(
			
		),
		'attributes' => array(
			'categories' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'number'
				),
				'default' => array(
					
				)
			),
			'onlyThematicPageTagged' => array(
				'type' => 'boolean',
				'default' => true
			),
			'layout' => array(
				'type' => 'string',
				'enum' => array(
					'five-post-feature',
					'four-post-feature',
					'paginated-list'
				),
				'default' => 'five-post-feature'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'event-agenda-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-agenda-block',
		'version' => '0.1.0',
		'title' => 'Event agenda block',
		'category' => 'ltm-event-blocks',
		'icon' => 'calendar-alt',
		'description' => 'Event agenda block',
		'keywords' => array(
			'Event agenda block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-agenda-v2-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-agenda-v2-block',
		'version' => '0.1.0',
		'title' => 'Event agenda V2 block',
		'category' => 'ltm-event-blocks',
		'icon' => 'calendar-alt',
		'description' => 'Event agenda V2 block',
		'keywords' => array(
			'Event agenda V2 block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			),
			'makeSticky' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'typography' => array(
				'color' => false
			)
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'hideFieldsInSidebar' => true,
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => 'file:./view.js'
	),
	'event-contact-us-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-contact-us-block',
		'version' => '0.1.0',
		'title' => 'Event contact us block',
		'category' => 'ltm-event-blocks',
		'icon' => 'email',
		'description' => 'Event contact us block',
		'keywords' => array(
			'Event contact us block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-description-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-description-block',
		'version' => '0.1.0',
		'title' => 'Event description block',
		'category' => 'ltm-event-blocks',
		'icon' => 'media-text',
		'description' => 'Event description block',
		'keywords' => array(
			'Event description block'
		),
		'example' => array(
			
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			),
			'showForm' => array(
				'type' => 'boolean'
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'typography' => array(
				'color' => false
			)
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-gray-icon-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-gray-icon-block',
		'version' => '0.1.0',
		'title' => 'Event gray icon block',
		'category' => 'ltm-event-blocks',
		'parent' => array(
			'acf/event-description-block'
		),
		'icon' => 'editor-table',
		'description' => 'Event gray icon block',
		'keywords' => array(
			'Event gray icon block'
		),
		'example' => array(
			
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => true,
			'baseColor' => true
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-navigation-menu-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-navigation-menu-block',
		'version' => '0.1.0',
		'title' => 'Event navigation menu block',
		'category' => 'ltm-event-blocks',
		'icon' => 'calendar-alt',
		'description' => 'Event navigation menu block',
		'keywords' => array(
			'Event navigation menu block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'buttonBackground' => array(
				'type' => 'string'
			),
			'buttonTextColor' => array(
				'type' => 'string'
			),
			'linkHoverTextColor' => array(
				'type' => 'string'
			),
			'linkHoverBackground' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'event-preview-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-preview-block',
		'version' => '0.1.0',
		'title' => 'Event preview block',
		'category' => 'ltm-event-blocks',
		'icon' => 'welcome-view-site',
		'description' => 'Event preview block',
		'keywords' => array(
			'Event preview block'
		),
		'example' => array(
			
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'typography' => array(
				'color' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			)
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-short-description-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-short-description-block',
		'version' => '0.1.0',
		'title' => 'Event short description block',
		'category' => 'ltm-event-blocks',
		'icon' => 'text-page',
		'description' => 'Event short description block',
		'keywords' => array(
			'Event short description block'
		),
		'example' => array(
			
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'typography' => array(
				'color' => false
			),
			'visibility' => true
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-speakers-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-speakers-block',
		'version' => '0.1.0',
		'title' => 'Event speakers block',
		'category' => 'ltm-event-blocks',
		'icon' => 'megaphone',
		'description' => 'Event speakers block',
		'keywords' => array(
			'Event speakers block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false,
			'blocks' => array(
				'core/post-excerpt' => array(
					'color' => array(
						'text' => false,
						'background' => false
					),
					'spacing' => array(
						'margin' => false,
						'padding' => false
					),
					'typography' => array(
						'fontSize' => false,
						'lineHeight' => false
					)
				)
			)
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-sponsors-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-sponsors-block',
		'version' => '0.1.0',
		'title' => 'Event sponsors block',
		'category' => 'ltm-event-blocks',
		'icon' => 'money',
		'description' => 'Event sponsors block',
		'keywords' => array(
			'Event sponsors block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'event-venue-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/event-venue-block',
		'version' => '0.1.0',
		'title' => 'Event venue block',
		'category' => 'ltm-event-blocks',
		'icon' => 'location-alt',
		'description' => 'Event venue block',
		'keywords' => array(
			'Event venue block'
		),
		'example' => array(
			
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default (Green)',
				'isDefault' => true
			),
			array(
				'name' => 'pink-theme',
				'label' => 'Pink'
			),
			array(
				'name' => 'blue-theme',
				'label' => 'Blue'
			),
			array(
				'name' => 'custom',
				'label' => 'Custom'
			)
		),
		'attributes' => array(
			'blockElementsColor' => array(
				'type' => 'string'
			),
			'headingLineColor' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'events-list-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/events-list-block',
		'version' => '0.1.0',
		'title' => 'Events list block',
		'category' => 'ltm-page-blocks',
		'icon' => 'tickets-alt',
		'description' => 'Events list block',
		'keywords' => array(
			'Events list block'
		),
		'example' => array(
			
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'page'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'featured-single-item-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'latitudemedia/featured-single-item-block',
		'version' => '0.1.1',
		'title' => 'Featured Single Item',
		'category' => 'ltm-common-blocks',
		'icon' => 'star-filled',
		'description' => 'Highlight a single item of any post type as a featured card, optionally scoped to the page\'s sponsor.',
		'keywords' => array(
			'featured',
			'post',
			'item',
			'sponsor'
		),
		'example' => array(
			
		),
		'attributes' => array(
			'postId' => array(
				'type' => 'number',
				'default' => 0
			),
			'isSponsored' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'glossary-index' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'latitudemedia/glossary-index',
		'version' => '0.1.0',
		'title' => 'Glossary Index',
		'category' => 'ltm-common-blocks',
		'icon' => 'book-alt',
		'description' => 'A-Z list of every published glossary term, with a live search field. The page holding this block is the glossary\'s DefinedTermSet for search engines.',
		'keywords' => array(
			'glossary',
			'terms',
			'definitions',
			'a-z'
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'image-and-text' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/image-and-text',
		'version' => '0.1.0',
		'title' => 'Image and text',
		'category' => 'ltm-page-blocks',
		'icon' => 'align-left',
		'description' => 'Image and text',
		'keywords' => array(
			'Image and text'
		),
		'example' => array(
			
		),
		'attributes' => array(
			'layout' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => false
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php'
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'news-type-preview' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'latitudemedia/news-type-preview',
		'version' => '0.2.0',
		'title' => 'News Type Preview',
		'category' => 'ltm-common-blocks',
		'icon' => 'megaphone',
		'description' => 'List published posts by one or more News Types (and/or Events), optionally narrowing podcasts to one show.',
		'keywords' => array(
			'news type',
			'podcast',
			'posts',
			'listing'
		),
		'example' => array(
			
		),
		'attributes' => array(
			'newsType' => array(
				'type' => 'string',
				'default' => 'news'
			),
			'newsTypes' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'string'
				)
			),
			'podcastId' => array(
				'type' => 'number',
				'default' => 0
			),
			'numberOfPosts' => array(
				'type' => 'number',
				'default' => 5
			),
			'defaultImageId' => array(
				'type' => 'number',
				'default' => 0
			),
			'defaultImageUrl' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'recap-video-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/recap-video-block',
		'version' => '0.1.0',
		'title' => 'Recap video block',
		'category' => 'ltm-event-blocks',
		'icon' => 'video-alt3',
		'description' => 'Recap video block',
		'keywords' => array(
			'Recap video block'
		),
		'example' => array(
			
		),
		'supports' => array(
			'anchor' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => true
			),
			'color' => array(
				'text' => false,
				'background' => false
			),
			'baseColor' => false
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php',
			'postTypes' => array(
				'events'
			)
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'styled-button-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'acf/styled-button-block',
		'version' => '0.1.0',
		'title' => 'Styled button block',
		'category' => 'ltm-page-blocks',
		'icon' => 'button',
		'description' => 'Styled button block',
		'keywords' => array(
			'Styled button block'
		),
		'example' => array(
			
		),
		'supports' => array(
			'anchor' => true,
			'color' => true,
			'baseColor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'acf' => array(
			'blockVersion' => 3,
			'mode' => 'preview',
			'renderTemplate' => 'render.php'
		),
		'textdomain' => 'ltm'
	),
	'subscriber-form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'latitudemedia/subscriber-form',
		'version' => '0.1.0',
		'title' => 'Subscriber Form',
		'category' => 'ltm-common-blocks',
		'icon' => 'email-alt2',
		'description' => 'Newsletter signup form with a title, disclaimer, and embeddable form code.',
		'keywords' => array(
			'form',
			'subscribe',
			'newsletter',
			'signup',
			'hubspot'
		),
		'example' => array(
			'attributes' => array(
				'title' => 'Subscribe to our newsletter',
				'disclaimer' => 'an optional disclaimer',
				'layout' => 'square'
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'disclaimer' => array(
				'type' => 'string',
				'default' => ''
			),
			'embedCode' => array(
				'type' => 'string',
				'default' => ''
			),
			'layout' => array(
				'type' => 'string',
				'enum' => array(
					'square'
				),
				'default' => 'square'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'title-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'latitudemedia/title-block',
		'version' => '0.1.0',
		'title' => 'Title Block',
		'category' => 'ltm-page-custom-blocks',
		'icon' => 'cover-image',
		'description' => 'Full-bleed page title header for Thematic Pages, with sponsor-aware theming.',
		'keywords' => array(
			'title',
			'hero',
			'thematic page'
		),
		'example' => array(
			'attributes' => array(
				'layout' => 'sponsored-content',
				'kicker' => 'an optional subtitle',
				'backgroundImageId' => 0,
				'backgroundImageUrl' => '/wp-content/themes/latitudemedia/dist/images/subscribe_bg.jpg'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/post-title',
					'attributes' => array(
						'level' => 1
					)
				)
			)
		),
		'attributes' => array(
			'layout' => array(
				'type' => 'string',
				'enum' => array(
					'sponsored-content',
					'unsponsored'
				),
				'default' => 'sponsored-content'
			),
			'kicker' => array(
				'type' => 'string',
				'default' => ''
			),
			'backgroundImageId' => array(
				'type' => 'number',
				'default' => 0
			),
			'backgroundImageUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'sponsorLogoOverrideId' => array(
				'type' => 'number',
				'default' => 0
			),
			'sponsorLogoOverrideUrl' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'ltm',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
