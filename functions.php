<?php
/**
 * Mosayco functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Mosayco
 * @since Mosayco 1.0
 */

ob_start();

add_action('shutdown', function() {
	$final = '';

	// We'll need to get the number of ob levels we're in, so that we can iterate over each, collecting
	// that buffer's output into the final output.
	$levels = ob_get_level();

	for ($i = 0; $i < $levels; $i++) {
		$final .= ob_get_clean();
	}

	// Apply any filters to the final output
	echo apply_filters('final_output', $final);
}, 0);

add_filter('final_output', function($output) {
	$scheme = $_COOKIE['mosayco_theme_scheme'] ?? 'light';
	return str_replace('<html lang', '<html data-scheme="'.$scheme.'" lang', $output);
});

// Adds theme support for post formats.
if ( ! function_exists( 'mosayco_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @return void
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_post_format_setup() {
		add_theme_support( 'post-formats', array(
			'aside',
			'audio',
			'chat',
			'gallery',
			'image',
			'link',
			'quote',
			'status',
			'video'
		) );
	}
endif;
add_action( 'after_setup_theme', 'mosayco_post_format_setup' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'mosayco_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @return void
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_editor_style() {
		add_editor_style( get_parent_theme_file_uri( 'assets/css/editor-style.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'mosayco_editor_style' );

// Enqueues style.css on the front.
if ( ! function_exists( 'mosayco_enqueue_styles' ) ) :
	/**
	 * Enqueues style.css on the front.
	 *
	 * @return void
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_enqueue_styles() {
		wp_enqueue_style(
			'mosayco-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme()->get( 'Version' )
		);

		wp_enqueue_script('scroll-timeline', get_theme_file_uri( 'assets/js/scroll-timeline.min.js' ), array(), '1.0', array('in_footer' => false));
	}

endif;
add_action( 'wp_enqueue_scripts', 'mosayco_enqueue_styles' );

// Registers custom block styles.
if ( ! function_exists( 'mosayco_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @return void
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'mosayco' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);

		register_block_style(
			'core/cover',
			array(
				'name'         => 'true-parallax',
				'label'        => __( 'True Parallax', 'mosayco' ),
				'inline_style' => '


				@keyframes parallaxSlideUpFast {
				    from {
				        --translation: -200px;
				    }
				    to {
                        --translation: 200px;
				    }
				}
				@keyframes parallaxSlideUp {
				    from {
				        --translation: -100px;
				    }
				    to {
                        --translation: 100px;
				    }
				}

				@keyframes parallaxSlideDownFast {
				    from {
				        --translation: 200px;
				    }
				    to {
                        --translation: -200px;
				    }
				}
				@keyframes parallaxSlideDown {
				    from {
				        --translation: 100px;
				    }
				    to {
                        --translation: -100px;
				    }
				}


				.is-style-true-parallax {
					&.slide-down {
					 	animation: parallaxSlideDown linear;
						.wp-block-cover__image-background {
							transform: translateY(calc(var(--translation) - 100px));
							height: calc(100% + 200px);
						}
					}
					&.slide-up  {
					 	animation: parallaxSlideUp linear;
						.wp-block-cover__image-background {
							transform: translateY(calc(var(--translation) - 100px));
							height: calc(100% + 200px);
						}
					}
					&.slide-down-fast {
						animation: parallaxSlideDownFast linear;
						.wp-block-cover__image-background {
							transform: translateY(calc(var(--translation) - 200px));							height: calc(100% + 400px);

						}
					}
					&.slide-up-fast  {
					 	animation: parallaxSlideUpFast linear;
						.wp-block-cover__image-background {
							transform: translateY(calc(var(--translation) - 200px));
							height: calc(100% + 400px);
						}
					}
					&.bg-align-bottom .wp-block-cover__image-background {
						--bg-alignment-y: bottom;
					}
					&.bg-align-top .wp-block-cover__image-background {
						--bg-alignment-y: top;
					}

				}


				.wp-block-cover.is-style-true-parallax {
					--bg-alignment-y: bottom;
				}

				.wp-block-cover.is-style-true-parallax {
	 	            animation: parallaxSlideDown linear;
	 	            animation-fill-mode: forwards;
				    animation-timeline: view();
				}

				.wp-block-cover.is-style-true-parallax .wp-block-cover__image-background {
					transition: transform 10ms linear;
					transform: translateY(calc(var(--translation) - 200px));
					backface-visibility: hidden;
					height: calc(100% + 400px);
				}
				',
			)
		);

		register_block_style(
			'core/cover',
			array(
				'name'         => 'pop-art',
				'label'        => __( 'Pop Art', 'mosayco' ),
				'inline_style' => '
				@keyframes increaseDot {
					0% {
						--dot-size: 16px;
					}
					100% {
						--dot-size: 3px;
					}
				}

				.wp-block-cover.is-style-pop-art .wp-block-cover__background:before {
					animation-play-state: running;
				}

				.wp-block-cover.is-style-pop-art .wp-block-cover__background {
					transition: opacity 300ms linear;
				}
				.wp-block-cover.is-style-pop-art .wp-block-cover__background {
					--black: transparent;
					--accent: var(--wp--preset--color--light-semi-opaque);
				    --dot-size: 16px;
			        --gap-size: 20px;
				    --offset: calc(var(--gap-size) / 2);
				}
				.wp-block-cover.is-style-pop-art .wp-block-cover__background:before {
					animation: increaseDot 1s linear;
					animation-fill-mode: both;
					animation-play-state: paused;
					content: "";
					display: block;
					position: absolute;
				    top: 0;
				    left: 0;
				    right: 0;
				    bottom: 0;
					background-image: linear-gradient(169deg, var(--black) -10%, transparent 300%), radial-gradient(var(--accent) var(--dot-size), transparent var(--dot-size)), radial-gradient(var(--accent) var(--dot-size), transparent var(--dot-size)) !important;
					background-position: 0px 0px, 0px 0px, var(--offset) var(--offset) !important;
					background-size: 100% 100%, var(--gap-size) var(--gap-size), var(--gap-size) var(--gap-size) !important;
					background-color: transparent !important;
				}
				',
			)
		);
	}
endif;
add_action( 'init', 'mosayco_block_styles' );

// Registers pattern categories.
if ( ! function_exists( 'mosayco_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @return void
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_pattern_categories() {

		register_block_pattern_category(
			'mosayco_page',
			array(
				'label'       => __( 'Pages', 'mosayco' ),
				'description' => __( 'A collection of full page layouts.', 'mosayco' ),
			)
		);

		register_block_pattern_category(
			'mosayco_post-format',
			array(
				'label'       => __( 'Post formats', 'mosayco' ),
				'description' => __( 'A collection of post format patterns.', 'mosayco' ),
			)
		);
	}
endif;
add_action( 'init', 'mosayco_pattern_categories' );

// Registers block binding sources.
if ( ! function_exists( 'mosayco_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @return void
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_register_block_bindings() {
		register_block_bindings_source(
			'mosayco/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'mosayco' ),
				'get_value_callback' => 'mosayco_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'mosayco_register_block_bindings' );

// Registers block binding callback function for the post format name.
if ( ! function_exists( 'mosayco_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 * @since Mosayco 1.0
	 *
	 */
	function mosayco_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;

function mosayco_register_block_bindings() {
	register_block_bindings_source( 'mosayco/copyright', array(
		'label'              => htmlentities(mosayco_copyright_binding()),
		'get_value_callback' => 'mosayco_copyright_binding'
	) );
}

function mosayco_copyright_binding() {
	return '&copy; ' . date( 'Y' ) . ' '. get_bloginfo( 'name' ). ' ' . get_bloginfo( 'description' );
}



/**
 * Enqueue content assets but only in the Editor.
 */
function example_enqueue_editor_content_assets() {
	if ( is_admin() ) {
		wp_enqueue_script(
			'rm-motion-bootstrap',
			get_theme_file_uri( 'assets/js/rm-motion-bootstrap.js', __FILE__ )
		);
	}
}
add_action( 'enqueue_block_assets', 'example_enqueue_editor_content_assets' );
