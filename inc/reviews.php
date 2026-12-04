<?php
/**
 * Google review links.
 *
 * daktravel.co.za/review/  -> Google "write a review" form (for WhatsApp, email signatures, cards)
 * daktravel.co.za/reviews/ -> the D.A.K Travel listing with its reviews
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Google's "write a review" link (Business Profile → Get more reviews).
 */
function daktravel_google_review_url() {
    return apply_filters( 'daktravel_google_review_url', 'https://g.page/r/CYCbTjyLfbEOEAI/review' );
}

/**
 * The Business Profile on Google Maps, where visitors can read the reviews.
 */
function daktravel_google_reviews_url() {
    return apply_filters( 'daktravel_google_reviews_url', 'https://www.google.com/maps?cid=1058765424374487936' );
}

/**
 * Short links that are easy to type and share.
 */
function daktravel_review_shortlinks() {
    if ( ! function_exists( 'daktravel_fix_request_path' ) ) {
        return;
    }

    $path = strtolower( daktravel_fix_request_path() );
    if ( 'review' === $path ) {
        $target = daktravel_google_review_url();
    } elseif ( 'reviews' === $path ) {
        $target = daktravel_google_reviews_url();
    } else {
        return;
    }

    // 302: the Google address may change; the short link stays the same.
    wp_redirect( $target, 302, 'D.A.K Travel' );
    exit;
}
add_action( 'template_redirect', 'daktravel_review_shortlinks', 0 );
