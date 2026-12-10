<?php
/**
 * Plugin Name: Obenlo Booking Embed
 * Plugin URI:  https://obenlo.com
 * Description: Embed your Obenlo Public Page and bookable offerings directly on any WordPress site using [obenlo_booking handle="yourhandle"].
 * Version:     1.0.0
 * Author:      Obenlo LLC
 * Author URI:  https://group.obenlo.com
 * License:     GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'obenlo_booking', function ( $atts ) {
    $atts = shortcode_atts( array(
        'handle' => '',
        'height' => '760',
    ), $atts, 'obenlo_booking' );

    $handle = sanitize_title( ltrim( trim( $atts['handle'] ), '@' ) );
    if ( empty( $handle ) ) {
        return '<p style="color:#dc2626;font-weight:600;">Obenlo Booking Embed: please specify a handle, e.g. <code>[obenlo_booking handle="obenlo"]</code>.</p>';
    }

    $height = max( 400, min( 2000, absint( $atts['height'] ) ) );
    $src    = 'https://obenlo.com/@' . rawurlencode( $handle ) . '/?embed=1';

    return '<iframe src="' . esc_url( $src ) . '" width="100%" height="' . esc_attr( $height ) . '" style="border:0;border-radius:16px;overflow:hidden;width:100%;" loading="lazy" title="Book on Obenlo"></iframe>';
} );
