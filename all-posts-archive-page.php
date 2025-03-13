<?php
/**
 * Plugin Name: Binge Reading Archive Page
 * Plugin URI:  https://ericrosenberg.com/binge-reading-archive-page-template-for-wordpress/
 * Description: A plugin to display all posts month-by-month for binge reading. Uses your theme's styling by default.
 * Version:     0.42
 * Author:      Eric Rosenberg
 * Author URI:  https://ericrosenberg.com
 * Text Domain: all-posts-archive-page
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Prevent direct file access
}

/**
 * Generates the month-by-month post listing in standard HTML elements.
 *
 * @return string HTML output of the binge reading archive (H2 headings, bullet lists, etc.).
 */
function brap_display_posts_by_month() {
	ob_start();

	// Query all published posts, most recent first.
	$post_items = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => -1,
		'order'          => 'DESC',
		'orderby'        => 'date',
	) );

	$current_month = '';

	// Loop through all posts and group them by month.
	if ( $post_items->have_posts() ) {
		while ( $post_items->have_posts() ) {
			$post_items->the_post();

			$the_month = get_the_date( 'F' );
			$the_year  = get_the_date( 'Y' );

			// If no month is set yet, this is the first iteration; start a new group.
			if ( empty( $current_month ) ) {
				$current_month = $the_month;
				echo '<section class="binge-archive-month">';
				echo '<h2>' . esc_html( $the_month . ' ' . $the_year ) . '</h2>';
				echo '<ul>';
			} else {
				// If the month changes, close the previous <ul> and start a new one.
				if ( $current_month !== $the_month ) {
					echo '</ul></section>';
					echo '<section class="binge-archive-month">';
					echo '<h2>' . esc_html( $the_month . ' ' . $the_year ) . '</h2>';
					echo '<ul>';
					$current_month = $the_month;
				}
			}

			// List each post with date and title.
			printf(
				'<li><a href="%s"><span class="archive_post_date">%s - </span>%s</a></li>',
				esc_url( get_the_permalink() ),
				esc_html( get_the_date( 'F j, Y' ) ),
				esc_html( get_the_title() )
			);
		}

		echo '</ul></section>';
	}

	wp_reset_postdata();
	return ob_get_clean();
}

/**
 * Registers a shortcode [binge_archive] that displays the archive.
 */
function brap_init_shortcodes() {
	add_shortcode( 'binge_archive', 'brap_display_posts_by_month' );
}
add_action( 'init', 'brap_init_shortcodes' );

/**
 * Adds a small settings page under "Settings" to explain usage.
 */
add_action( 'admin_menu', 'brap_plugin_menu' );

function brap_plugin_menu() {
	add_options_page(
		__( 'Binge Reading Archive Settings', 'all-posts-archive-page' ),
		__( 'Binge Reading Archive', 'all-posts-archive-page' ),
		'manage_options',
		'all-posts-archive-page',
		'brap_admin_page'
	);
}

function brap_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( __( 'You do not have sufficient permissions to access this page.', 'all-posts-archive-page' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Binge Reading Archive Page', 'all-posts-archive-page' ); ?></h1>
		<p>
			<?php esc_html_e(
				'Thank you for installing the Binge Reading Archive plugin. 
				Use the shortcode below on any page or post to display a reverse-chronological archive of all posts, 
				grouped by month. Your theme’s H2, list, and other styling will be applied automatically.',
				'all-posts-archive-page'
			); ?>
		</p>
		<p><?php esc_html_e( 'Shortcode example:', 'all-posts-archive-page' ); ?></p>
		<code>[binge_archive]</code>
		<hr />
		<ul>
			<li>
				<?php esc_html_e( 'Submit a Bug or Feature Request:', 'all-posts-archive-page' ); ?>
				<a href="https://wordpress.org/support/plugin/all-posts-archive-page">
					<?php esc_html_e( 'WordPress.org Forums', 'all-posts-archive-page' ); ?>
				</a>
			</li>
			<li>
				<?php esc_html_e( 'Connect with Eric Rosenberg around the web at', 'all-posts-archive-page' ); ?>
				<a href="https://eric.money/">https://eric.money/</a>
			</li>
		</ul>
	</div>
	<?php
}
