<?php
/**
 * Functions and definitions
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package blank-block-starter-v2
 * @since 2.0.0
 */

/* Sets up theme defaults */
function blank_setup() {

		// Enqueue editor styles.
		add_editor_style(
			array(
				'./style.css',
				// Enable this is you want a seperate style sheet for Core Framework, this loads the styles in the editor 
				// '/assets/blank-css-coref.css'
			)
		);
 
		// Remove core block patterns.
		remove_theme_support( 'core-block-patterns' );

	}

add_action( 'after_setup_theme', 'blank_setup' );

// Register custom image sizes
function theme_custom_image_sizes() {
    add_image_size('theme-small', 400, 400, true); // Square crop
    add_image_size('theme-huge', 2000, 1200); // Soft crop
}
add_action('after_setup_theme', 'theme_custom_image_sizes');

// Add to editor dropdown
function theme_custom_image_sizes_choices($sizes) {
    return array_merge($sizes, [
        'theme-small' => __('Small (400x400)'),
        'theme-huge' => __('Huge (2000x1200)')
    ]);
}
add_filter('image_size_names_choose', 'theme_custom_image_sizes_choices');

/* Register circular image style
function theme_image_styles() {
    register_block_style('core/image', [
        'name' => 'circle',
        'label' => __('Circle'),
        'inline_style' => '.is-style-circle img { border-radius: 50%; }'
    ]);
}
add_action('init', 'theme_image_styles');
*/

// Loads styles and scripts
function blank_enqueue_scripts() {
    wp_enqueue_style('blank-css',get_stylesheet_uri(),[],wp_get_theme()->get( 'Version' ));

	// Enable this is you want a seperate style sheet for Core Framework
	// wp_enqueue_style('blank-css-coref',get_stylesheet_directory_uri() . '/assets/blank-css-coref.css',[],wp_get_theme()->get( 'Version' ));
	
    wp_enqueue_script('blank-js', get_stylesheet_directory_uri() . '/assets/js.js', array('jquery'), '1.0', true);
}
add_action( 'wp_enqueue_scripts', 'blank_enqueue_scripts' );


// Example of a Block Style - Button
if ( function_exists( 'register_block_style' ) ) {
    register_block_style(
        'core/button',
        array(
            'name'         => 'blue-but',
            'label'        => __( 'Blue', 'textdomain' ),
            'is_default'   => false,
            'inline_style' => '
			.is-style-blue-but .wp-block-button__link { color: white; background: darkblue !important; border: 2px solid darkblue !important; }
			.is-style-blue-but .wp-block-button__link:hover { color: darkblue; background: transparent !important; }
			',
        )
    );
}

// Example of a Block Style for Groups. This removes the margin-top from groups
if ( function_exists( 'register_block_style' ) ) {
    register_block_style(
        'core/group',
        array(
            'name'         => 'blank-group',
            'label'        => __( 'margin-top-0', 'textdomain' ),
            'is_default'   => false,
            'inline_style' => '
			.is-style-blank-group { margin-block-start: 0 !important; }
			',
        ) 
    );
}

// Example of a Block Style for the Gallery - this sets the aspect ratio for the grid and as original on popup
if ( function_exists( 'register_block_style' ) ) {
    register_block_style(
        'core/gallery',
        array(
            'name'         => 'blank-gallery',
            'label'        => __( 'Square', 'textdomain' ),
            'is_default'   => false,
            'inline_style' => '
			.is-style-blank-gallery > figure, .is-style-blank-gallery img { aspect-ratio: 1 !important; object-fit: cover !important; }
			.lightbox-image-container, .lightbox-image-container * { aspect-ratio: auto !important; object-fit: contain !important; }
			',
        ) 
    );
}

// Example of Register block pattern categories 
function blank_register_block_pattern_categories() {

	register_block_pattern_category(
		'blank_page',
		array(
			'label'       => __( 'Page', 'blank' ),
		)
	);
	register_block_pattern_category(
		'blank_hero',
		array(
			'label'       => __( 'Hero', 'blank' ),
		)
	);
    
}
add_action( 'init', 'blank_register_block_pattern_categories' );

// Year Shortcode
function currentYear( $atts ){
    return date('Y');
}
add_shortcode( 'year', 'currentYear' );

// Add Table variation called Primary Header
add_action( 'init', function() {
    register_block_style(
        'core/table',
        array(
            'name'  => 'primary-header',
            'label' => __( 'Primary Header', 'byron-theme-v2' ),
        )
    );
});

// Add a variation for the Verse block
add_action( 'init', function() {
    register_block_style(
        'core/verse',
        array(
            'name'  => 'primary-highlight',
            'label' => __( 'Primary Highlight', 'byron-theme-v2' ),
        )
    );
});

/* Add a variation for the List block, even though it does not have a Style tab */
add_action( 'init', function() {
    register_block_style(
        'core/list',
        array(
            'name'  => 'branded-list',
            'label' => __( 'Branded List', 'byron-theme-v2' ),
        )
    );
});

/*  Table script
* load your script only in the editor: Wrap header text in a table with <span> tags 
*/
function mytheme_editor_scripts() {
    wp_enqueue_script(
        'mytheme-editor-table-header-rotate',
        get_template_directory_uri() . '/js/editor-table-header-rotate.js',
        array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
        false,
        true
    );
}
add_action( 'enqueue_block_editor_assets', 'mytheme_editor_scripts' );

/* Support js for CTA button */
function mytheme_enqueue_mobile_detection_js() {
    wp_enqueue_script(
        'mobile-detection', // Handle
        get_template_directory_uri() . '/js/mobile-detection.js', // Path to JS file
        array(), // Dependencies (add 'jquery' if needed)
        null, // Version (or use filemtime for cache busting)
        true // Load in footer
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_mobile_detection_js');
