<?php
/**
 * Plugin Name: Wanderlust Smart Link Handler
 * Description: Automatically manages external links with a focus on UX and performance.
 * Version: 1.0.0
 * Author: Francisco Garay
 * License: GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class Wanderlust_Link_Handler {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_filter( 'the_content', [ $this, 'process_links' ], 20 );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_styles' ] );
    }

    public function add_settings_page() {
        add_options_page( 'Link Handler Settings', 'Link Handler', 'manage_options', 'wanderlust-links', [ $this, 'render_admin_ui' ] );
    }

    public function register_settings() {
        register_setting( 'wanderlust_links_group', 'wl_excluded_domains' );
        register_setting( 'wanderlust_links_group', 'wl_show_icon' );
    }

    public function render_admin_ui() {
        ?>
        <div class="wrap">
            <h1>Wanderlust Link Handler Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields( 'wanderlust_links_group' ); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Excluded Domains</th>
                        <td>
                            <textarea name="wl_excluded_domains" rows="5" class="large-text" placeholder="example.com, partner-site.org"><?php echo esc_textarea( get_option('wl_excluded_domains') ); ?></textarea>
                            <p class="description">Comma-separated list of domains that should NOT open in a new tab.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Show External Icon</th>
                        <td>
                            <input type="checkbox" name="wl_show_icon" value="1" <?php checked( 1, get_option('wl_show_icon'), true ); ?> />
                            <p class="description">Append a small SVG icon to external links.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function process_links( $content ) {
        if ( empty( $content ) ) return $content;

        $dom = new DOMDocument();
        // Suppress errors for HTML5 tags
        libxml_use_internal_errors(true);
        $dom->loadHTML( mb_convert_encoding( $content, 'HTML-ENTITIES', 'UTF-8' ), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
        libxml_clear_errors();

        $links = $dom->getElementsByTagName('a');
        $home_url = parse_url( home_url(), PHP_URL_HOST );
        $excluded_input = get_option( 'wl_excluded_domains', '' );
        $excluded_domains = array_map( 'trim', explode( ',', $excluded_input ) );
        $show_icon = get_option( 'wl_show_icon' );

        foreach ( $links as $link ) {
            $href = $link->getAttribute('href');
            $host = parse_url( $href, PHP_URL_HOST );

            // Check if link is external and not in exclusion list
            if ( $host && $host !== $home_url && !in_array( $host, $excluded_domains ) ) {
                $link->setAttribute( 'target', '_blank' );
                $link->setAttribute( 'rel', 'noopener noreferrer' );
                
                if ( $show_icon ) {
                    $classes = $link->getAttribute('class');
                    $link->setAttribute( 'class', $classes . ' wl-external-link' );
                }
            }
        }

        return $dom->saveHTML();
    }

    public function enqueue_styles() {
        if ( get_option( 'wl_show_icon' ) ) {
            wp_enqueue_style( 'wl-link-styles', plugins_url( 'assets/style.css', __FILE__ ) );
        }
    }
}

new Wanderlust_Link_Handler();