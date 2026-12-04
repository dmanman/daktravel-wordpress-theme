<?php
/**
 * Search fixes from the December 2026 site audit.
 *
 * - 301s for old Hebrew and pre-WordPress addresses (WordPress was guessing
 *   the English page for old Hebrew URLs).
 * - A working Hebrew sitemap (sitemap provider names may only use a-z).
 * - Complete, single sets of tags on the Hebrew pages, and the hreflang
 *   return links the English pages were missing.
 * - A default share image, en-ZA language tag and small indexing clean-ups.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Current request path, decoded, without leading or trailing slashes.
 */
function daktravel_fix_request_path() {
    $uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
    $path = is_string( $uri ) ? wp_parse_url( $uri, PHP_URL_PATH ) : '';
    return is_string( $path ) ? trim( rawurldecode( $path ), '/' ) : '';
}

function daktravel_fix_is_hebrew_path() {
    $path = daktravel_fix_request_path();
    return 'he' === $path || 0 === strpos( $path, 'he/' );
}

/**
 * Default social share image (1200x630, bundled with the theme).
 */
function daktravel_default_share_image() {
    return get_template_directory_uri() . '/assets/images/dak-share-1200x630.jpg';
}

/* -------------------------------------------------------------------------
 * 1. Redirects for old addresses.
 * ---------------------------------------------------------------------- */

function daktravel_fix_legacy_redirect_map() {
    return array(
        // Hebrew addresses from the earlier translation plugin set-up.
        'he/flights-from-israel-to-south-africa'  => '/he/flights-to-south-africa/',
        'he/south-africa-israel-flight-routes'    => '/he/flights-to-south-africa/',
        'he/flights-to-israel-from-johannesburg'  => '/he/flights-to-israel-from-south-africa/',
        'he/flights-to-israel-from-cape-town'     => '/he/flights-to-israel-from-south-africa/',
        'he/flights-to-israel-from-durban'        => '/he/flights-to-israel-from-south-africa/',
        'he/israel-travel'                        => '/he/flights-to-israel-from-south-africa/',
        'he/groups-delegations'                   => '/he/groups/',
        'he/mauritius-holidays-from-south-africa' => '/he/mauritius-holidays/',
        'he/zanzibar-holidays-from-south-africa'  => '/he/zanzibar-holidays/',
        'he/travel-updates'                       => '/he/',
        // Pages from the original pre-WordPress site.
        'default.asp'                             => '/',
        'israel.asp'                              => '/israel-travel/',
        'contact.asp'                             => '/contact/',
        'contact.success.asp'                     => '/contact/',
        'faqs.asp'                                => '/israel-travel/',
        'whyus.asp'                               => '/about/',
        'testimonials.asp'                        => '/about/',
        'visa.asp'                                => '/israel-eta-il-entry-requirements/',
        'insurance.asp'                           => '/contact/',
        'links.asp'                               => '/',
    );
}

function daktravel_fix_legacy_redirects() {
    $path = strtolower( daktravel_fix_request_path() );
    $map  = daktravel_fix_legacy_redirect_map();

    if ( '' === $path || ! isset( $map[ $path ] ) ) {
        return;
    }

    wp_safe_redirect( home_url( $map[ $path ] ), 301, 'D.A.K Travel' );
    exit;
}
add_action( 'template_redirect', 'daktravel_fix_legacy_redirects', 0 );

/**
 * Never let WordPress guess an English page for an unknown Hebrew address.
 */
function daktravel_fix_no_guess_for_hebrew( $do_redirect ) {
    return daktravel_fix_is_hebrew_path() ? false : $do_redirect;
}
add_filter( 'do_redirect_guess_404_permalink', 'daktravel_fix_no_guess_for_hebrew' );

/**
 * Author archives are empty and expose the login name: send them home.
 */
function daktravel_fix_author_archives() {
    if ( is_author() ) {
        wp_safe_redirect( home_url( '/' ), 301, 'D.A.K Travel' );
        exit;
    }
}
add_action( 'template_redirect', 'daktravel_fix_author_archives', 1 );

/* -------------------------------------------------------------------------
 * 2. Sitemaps.
 * ---------------------------------------------------------------------- */

/**
 * The old provider was named "dak-hebrew". WordPress reads
 * /wp-sitemap-dak-hebrew-1.xml as provider "dak", so it returned a 404.
 */
function daktravel_fix_skip_broken_hebrew_provider( $provider, $name ) {
    return 'dak-hebrew' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'daktravel_fix_skip_broken_hebrew_provider', 10, 2 );

if ( class_exists( 'WP_Sitemaps_Provider' ) && ! class_exists( 'DAK_Hebrew_Routes_Sitemap_Provider' ) ) {
    class DAK_Hebrew_Routes_Sitemap_Provider extends WP_Sitemaps_Provider {
        public function __construct() {
            $this->name        = 'dakhebrew';
            $this->object_type = 'dakhebrew';
        }

        public function get_url_list( $page_num, $object_subtype = '' ) {
            if ( 1 !== (int) $page_num ) {
                return array();
            }

            // The other six Hebrew pages are WordPress pages and are already in the pages sitemap.
            $paths = array(
                '/he/flights-to-israel-from-south-africa/',
                '/he/complex-travel/',
                '/he/mauritius-holidays/',
                '/he/zanzibar-holidays/',
                '/he/israel-eta-il-entry-requirements/',
                '/he/south-africa-traveller-declaration/',
            );

            $urls = array();
            foreach ( $paths as $path ) {
                $urls[] = array( 'loc' => home_url( $path ) );
            }
            return $urls;
        }

        public function get_max_num_pages( $object_subtype = '' ) {
            return 1;
        }
    }
}

function daktravel_fix_register_hebrew_sitemap() {
    if ( class_exists( 'DAK_Hebrew_Routes_Sitemap_Provider' ) ) {
        wp_register_sitemap_provider( 'dakhebrew', new DAK_Hebrew_Routes_Sitemap_Provider() );
    }
}
add_action( 'wp_sitemaps_init', 'daktravel_fix_register_hebrew_sitemap' );

/**
 * Keep the noindexed email disclaimer out of the pages sitemap.
 */
function daktravel_fix_sitemap_exclusions( $args, $post_type ) {
    if ( 'page' !== $post_type ) {
        return $args;
    }

    $page = get_page_by_path( 'email-disclaimer', OBJECT, 'page' );
    if ( $page instanceof WP_Post ) {
        $exclude              = isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array();
        $exclude[]            = (int) $page->ID;
        $args['post__not_in'] = $exclude;
    }
    return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'daktravel_fix_sitemap_exclusions', 10, 2 );

/* -------------------------------------------------------------------------
 * 3. Language tags.
 * ---------------------------------------------------------------------- */

/**
 * The English site targets South Africa: lang="en-ZA" to match hreflang.
 */
function daktravel_fix_language_attributes( $output ) {
    if ( daktravel_fix_is_hebrew_path() ) {
        return $output;
    }
    return str_replace( array( 'lang="en-GB"', 'lang="en-US"' ), 'lang="en-ZA"', $output );
}
add_filter( 'language_attributes', 'daktravel_fix_language_attributes' );

/**
 * English pages whose Hebrew twin pointed at them without a link back.
 */
function daktravel_fix_english_hreflang_pairs() {
    if ( is_admin() || daktravel_fix_is_hebrew_path() || ! is_page() ) {
        return;
    }

    $pairs = array(
        'flights-to-israel-from-johannesburg'  => '/he/flights-to-israel-from-south-africa/',
        'complex-travel'                       => '/he/complex-travel/',
        'mauritius-holidays-from-south-africa' => '/he/mauritius-holidays/',
        'zanzibar-holidays-from-south-africa'  => '/he/zanzibar-holidays/',
    );

    foreach ( $pairs as $slug => $hebrew_path ) {
        if ( is_page( $slug ) ) {
            $english = get_permalink();
            printf( "<link rel=\"alternate\" hreflang=\"en-ZA\" href=\"%s\">\n", esc_url( $english ) );
            printf( "<link rel=\"alternate\" hreflang=\"he-IL\" href=\"%s\">\n", esc_url( home_url( $hebrew_path ) ) );
            printf( "<link rel=\"alternate\" hreflang=\"x-default\" href=\"%s\">\n", esc_url( $english ) );
            return;
        }
    }
}
add_action( 'wp_head', 'daktravel_fix_english_hreflang_pairs', 3 );

/**
 * daktravel_output_seo_meta() prints the canonical; stop WordPress adding an
 * identical second one. Runs before both, with the same conditions.
 */
function daktravel_fix_single_canonical() {
    if ( daktravel_has_seo_plugin() || is_admin() || is_404() || is_search() ) {
        return;
    }
    if ( false === has_action( 'wp_head', 'daktravel_output_seo_meta' ) || ! function_exists( 'daktravel_get_seo_meta' ) ) {
        return;
    }
    $meta = daktravel_get_seo_meta();
    if ( empty( $meta['description'] ) && empty( $meta['title'] ) ) {
        return;
    }
    remove_action( 'wp_head', 'rel_canonical' );
}
add_action( 'wp_head', 'daktravel_fix_single_canonical', 0 );

/* -------------------------------------------------------------------------
 * 4. Hebrew page tags.
 * ---------------------------------------------------------------------- */

/**
 * Which Hebrew template renders the current request.
 *
 * path     templates/hebrew-path.php (prints canonical, description, og, hreflang)
 * existing templates/hebrew-existing-booking.php (relies on the main SEO layer)
 * to-israel, info, island  virtual pages that print only some tags
 */
function daktravel_fix_hebrew_template_kind() {
    if ( ! daktravel_fix_is_hebrew_path() ) {
        return '';
    }

    $key  = function_exists( 'daktravel_hebrew_path_key' ) ? daktravel_hebrew_path_key() : '';
    $type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';

    if ( 'contact' === $key && 'existing' === $type ) {
        return 'existing';
    }
    if ( in_array( $key, array( 'home', 'flights', 'groups', 'business', 'complex', 'about', 'contact' ), true ) ) {
        return 'path';
    }
    if ( 'to-israel' === $key ) {
        return 'to-israel';
    }
    if ( 'eta-il' === $key || 'sars' === $key ) {
        return 'info';
    }
    if ( function_exists( 'daktravel_hebrew_island_key' ) && daktravel_hebrew_island_key() ) {
        return 'island';
    }
    return '';
}

/**
 * Title and description for the virtual Hebrew pages that do not print og tags.
 */
function daktravel_fix_hebrew_virtual_meta() {
    $kind = daktravel_fix_hebrew_template_kind();

    if ( 'info' === $kind && function_exists( 'daktravel_hebrew_info_current' ) ) {
        $info = daktravel_hebrew_info_current();
        if ( $info ) {
            return array( 'title' => $info['title'], 'description' => $info['description'] );
        }
    }

    if ( 'to-israel' === $kind ) {
        return array(
            'title'       => 'טיסות מדרום אפריקה לישראל | D.A.K Travel',
            'description' => 'טיסות מדרום אפריקה לישראל עם D.A.K Travel, כולל יוהנסבורג, קייפטאון ודרבן, קונקשנים, כבודה, תנאי כרטיס ודרישות כניסה לישראל.',
        );
    }

    if ( 'island' === $kind ) {
        if ( 'mauritius' === daktravel_hebrew_island_key() ) {
            return array(
                'title'       => 'חופשות במאוריציוס מדרום אפריקה | D.A.K Travel',
                'description' => 'תכנון חופשות במאוריציוס עם D.A.K Travel, כולל טיסות, ריזורטים, העברות וביטוח נסיעות עם שירות אישי מיוהנסבורג.',
            );
        }
        return array(
            'title'       => 'חופשות בזנזיבר מדרום אפריקה | D.A.K Travel',
            'description' => 'תכנון חופשות בזנזיבר עם D.A.K Travel, כולל טיסות, ריזורטים, העברות וביטוח נסיעות עם שירות אישי מיוהנסבורג.',
        );
    }

    return array();
}

/**
 * Remove the second copy of tags that hebrew-path.php already prints.
 */
function daktravel_fix_hebrew_head_cleanup() {
    if ( 'path' !== daktravel_fix_hebrew_template_kind() ) {
        return;
    }
    remove_action( 'wp_head', 'daktravel_output_seo_meta', 2 );
    remove_action( 'wp_head', 'daktravel_native_hebrew_hreflang', 3 );
    if ( ! daktravel_has_seo_plugin() ) {
        // hebrew-path.php prints the canonical; WordPress would add a second one.
        remove_action( 'wp_head', 'rel_canonical' );
    }
}
add_action( 'template_redirect', 'daktravel_fix_hebrew_head_cleanup', 99 );

/**
 * The SARS Hebrew page had no title of its own.
 */
function daktravel_fix_hebrew_document_title( $title ) {
    if ( 'info' !== daktravel_fix_hebrew_template_kind() ) {
        return $title;
    }
    $meta = daktravel_fix_hebrew_virtual_meta();
    return ! empty( $meta['title'] ) ? $meta['title'] : $title;
}
add_filter( 'pre_get_document_title', 'daktravel_fix_hebrew_document_title', 10000 );

/**
 * Fill in the tags each Hebrew template leaves out.
 */
function daktravel_fix_hebrew_head_tags() {
    if ( daktravel_has_seo_plugin() ) {
        return;
    }

    $kind = daktravel_fix_hebrew_template_kind();
    if ( ! in_array( $kind, array( 'path', 'to-israel', 'info', 'island' ), true ) ) {
        return;
    }

    $url  = home_url( '/' . daktravel_fix_request_path() . '/' );
    $meta = daktravel_fix_hebrew_virtual_meta();

    if ( 'info' === $kind ) {
        printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
        if ( ! empty( $meta['description'] ) ) {
            printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $meta['description'] ) );
        }
    }

    if ( 'path' !== $kind && $meta ) {
        printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( $meta['title'] ) );
        printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $meta['description'] ) );
        echo "<meta property=\"og:locale\" content=\"he_IL\">\n";
    }

    $image = daktravel_default_share_image();
    printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
    echo "<meta property=\"og:type\" content=\"website\">\n";
    echo "<meta property=\"og:site_name\" content=\"D.A.K Travel\">\n";
    echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $image ) );
    printf( "<meta name=\"twitter:image\" content=\"%s\">\n", esc_url( $image ) );
}
add_action( 'wp_head', 'daktravel_fix_hebrew_head_tags', 5 );
