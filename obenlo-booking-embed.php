<?php
/**
 * Plugin Name: Obenlo Booking
 * Plugin URI:  https://obenlo.com
 * Description: Embed your Obenlo Public Page and bookable offerings directly on any WordPress site using [obenlo_booking handle="yourhandle"].
 * Version:     1.2.1
 * Author:      Obenlo LLC
 * Author URI:  https://group.obenlo.com
 * License:     GPL-2.0-or-later
 * Text Domain: obenlo-booking-embed
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sanitize an Obenlo @handle.
 *
 * @param string $value Raw handle input.
 * @return string
 */
function obenlo_booking_embed_sanitize_handle( $value ) {
    return sanitize_title( ltrim( trim( (string) $value ), '@' ) );
}

/**
 * Sanitize iframe height between 700 and 2000 pixels.
 *
 * @param mixed $value Raw height input.
 * @return int
 */
function obenlo_booking_embed_sanitize_height( $value ) {
    $height = absint( $value );
    if ( $height < 700 ) {
        return 1050;
    }
    return min( 2000, $height );
}

/**
 * Sanitize default tab selection.
 *
 * @param mixed $value Raw tab input.
 * @return string
 */
function obenlo_booking_embed_sanitize_tab( $value ) {
    $tab     = sanitize_key( (string) $value );
    $allowed = array( '', 'store', 'services', 'experiences', 'stays', 'rentals', 'events', 'products', 'offers', 'about', 'reviews' );
    if ( 'services' === $tab ) {
        return 'store';
    }
    return in_array( $tab, $allowed, true ) ? $tab : '';
}

/**
 * Register plugin settings.
 */
add_action( 'admin_init', function () {
    register_setting(
        'obenlo_booking_embed_settings',
        'obenlo_booking_embed_handle',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'obenlo_booking_embed_sanitize_handle',
            'default'           => '',
        )
    );

    register_setting(
        'obenlo_booking_embed_settings',
        'obenlo_booking_embed_height',
        array(
            'type'              => 'integer',
            'sanitize_callback' => 'obenlo_booking_embed_sanitize_height',
            'default'           => 1050,
        )
    );

    register_setting(
        'obenlo_booking_embed_settings',
        'obenlo_booking_embed_tab',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'obenlo_booking_embed_sanitize_tab',
            'default'           => '',
        )
    );
} );

/**
 * Add top-level "Obenlo Booking" item to the WP Admin sidebar.
 */
add_action( 'admin_menu', function () {
    add_menu_page(
        __( 'Obenlo Booking', 'obenlo-booking-embed' ),
        __( 'Obenlo Booking', 'obenlo-booking-embed' ),
        'manage_options',
        'obenlo-booking-embed',
        'obenlo_booking_embed_render_admin_page',
        'dashicons-calendar-alt',
        58
    );
} );

/**
 * Add a quick "Settings" link on the Plugins list page.
 */
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
    $settings_link = sprintf(
        '<a href="%s">%s</a>',
        esc_url( admin_url( 'admin.php?page=obenlo-booking-embed' ) ),
        esc_html__( 'Settings & Guide', 'obenlo-booking-embed' )
    );
    array_unshift( $links, $settings_link );
    return $links;
} );

/**
 * Render the WP Admin settings & onboarding page.
 */
function obenlo_booking_embed_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $saved_handle = obenlo_booking_embed_sanitize_handle( get_option( 'obenlo_booking_embed_handle', '' ) );
    $saved_height = obenlo_booking_embed_sanitize_height( get_option( 'obenlo_booking_embed_height', 1050 ) );
    $saved_tab    = obenlo_booking_embed_sanitize_tab( get_option( 'obenlo_booking_embed_tab', '' ) );
    $preview_handle = ! empty( $saved_handle ) ? $saved_handle : 'yourhandle';
    $shortcode_text = ! empty( $saved_handle )
        ? '[obenlo_booking]'
        : '[obenlo_booking handle="yourhandle"]';
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
            <span class="dashicons dashicons-calendar-alt" style="font-size:28px;width:28px;height:28px;color:#e11d48;"></span>
            <?php esc_html_e( 'Obenlo Booking', 'obenlo-booking-embed' ); ?>
        </h1>

        <?php settings_errors(); ?>

        <!-- Host Profile CTA Banner -->
        <div style="background:#0f172a;color:#ffffff;padding:24px 28px;border-radius:12px;margin:16px 0 24px;max-width:880px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
            <div style="flex:1 1 420px;">
                <h2 style="color:#ffffff;margin:0 0 6px;font-size:18px;">
                    <?php esc_html_e( 'Need an Obenlo Host Profile & Public Page?', 'obenlo-booking-embed' ); ?>
                </h2>
                <p style="color:#cbd5e1;margin:0;font-size:14px;line-height:1.5;">
                    <?php esc_html_e( 'This plugin embeds your live Obenlo Public Page (obenlo.com/@handle). Create a free Host Profile or claim an existing business listing on Obenlo to get your @handle.', 'obenlo-booking-embed' ); ?>
                </p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <a href="https://obenlo.com/host-dashboard/" target="_blank" rel="noopener noreferrer" class="button button-primary" style="background:#e11d48;border-color:#e11d48;padding:4px 16px;height:auto;line-height:30px;font-weight:600;">
                    <?php esc_html_e( 'Create Free Host Profile →', 'obenlo-booking-embed' ); ?>
                </a>
                <a href="https://obenlo.com/" target="_blank" rel="noopener noreferrer" class="button" style="background:#1e293b;color:#ffffff;border-color:#334155;padding:4px 16px;height:auto;line-height:30px;">
                    <?php esc_html_e( 'Claim Existing Business', 'obenlo-booking-embed' ); ?>
                </a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;max-width:880px;">
            <!-- Settings Card -->
            <div style="background:#ffffff;border:1px solid #dcdcde;border-radius:10px;padding:22px 24px;min-width:0;box-sizing:border-box;">
                <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e( 'Default Embed Settings', 'obenlo-booking-embed' ); ?></h2>
                <p class="description" style="margin-bottom:14px;">
                    <?php esc_html_e( 'Save your Obenlo @handle here so you can simply paste [obenlo_booking] on any page without re-typing your handle.', 'obenlo-booking-embed' ); ?>
                </p>

                <form method="post" action="options.php">
                    <?php settings_fields( 'obenlo_booking_embed_settings' ); ?>
                    <table class="form-table" role="presentation" style="margin-top:0;width:100%;">
                        <tr>
                            <th scope="row" style="width:120px;padding-left:0;">
                                <label for="obenlo_booking_embed_handle"><?php esc_html_e( 'Obenlo @Handle', 'obenlo-booking-embed' ); ?></label>
                            </th>
                            <td style="padding-right:0;">
                                <input
                                    type="text"
                                    id="obenlo_booking_embed_handle"
                                    name="obenlo_booking_embed_handle"
                                    value="<?php echo esc_attr( $saved_handle ); ?>"
                                    placeholder="e.g. obenlo"
                                    style="width:100%;max-width:240px;box-sizing:border-box;"
                                />
                                <p class="description">
                                    <?php esc_html_e( 'From your Public Page URL: https://obenlo.com/@yourhandle/', 'obenlo-booking-embed' ); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" style="width:140px;padding-left:0;">
                                <label for="obenlo_booking_embed_height"><?php esc_html_e( 'Default Height (px)', 'obenlo-booking-embed' ); ?></label>
                            </th>
                            <td>
                                <input
                                    type="number"
                                    id="obenlo_booking_embed_height"
                                    name="obenlo_booking_embed_height"
                                    value="<?php echo esc_attr( $saved_height ); ?>"
                                    min="700"
                                    max="2000"
                                    step="10"
                                    class="small-text"
                                />
                                <p class="description">
                                    <?php esc_html_e( 'Between 700 and 2000 px (default: 1050).', 'obenlo-booking-embed' ); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" style="width:140px;padding-left:0;">
                                <label for="obenlo_booking_embed_tab"><?php esc_html_e( 'Default Tab', 'obenlo-booking-embed' ); ?></label>
                            </th>
                            <td>
                                <?php
                                $tab_options = array(
                                    ''            => __( 'Default (Page Order)', 'obenlo-booking-embed' ),
                                    'store'       => __( 'Services', 'obenlo-booking-embed' ),
                                    'experiences' => __( 'Experiences', 'obenlo-booking-embed' ),
                                    'stays'       => __( 'Stays', 'obenlo-booking-embed' ),
                                    'rentals'     => __( 'Rentals', 'obenlo-booking-embed' ),
                                    'events'      => __( 'Events', 'obenlo-booking-embed' ),
                                    'products'    => __( 'Products', 'obenlo-booking-embed' ),
                                    'offers'      => __( 'Offers', 'obenlo-booking-embed' ),
                                    'about'       => __( 'About', 'obenlo-booking-embed' ),
                                    'reviews'     => __( 'Reviews', 'obenlo-booking-embed' ),
                                );
                                ?>
                                <select id="obenlo_booking_embed_tab" name="obenlo_booking_embed_tab" style="width:100%;max-width:240px;">
                                    <?php foreach ( $tab_options as $val => $label ) : ?>
                                        <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $saved_tab, $val ); ?>>
                                            <?php echo esc_html( $label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="description">
                                    <?php esc_html_e( 'Choose which section opens first inside the embed.', 'obenlo-booking-embed' ); ?>
                                </p>
                            </td>
                        </tr>
                    </table>
                    <?php submit_button( __( 'Save Settings', 'obenlo-booking-embed' ) ); ?>
                </form>
            </div>

            <!-- How to Use Card -->
            <div style="background:#ffffff;border:1px solid #dcdcde;border-radius:10px;padding:22px 24px;">
                <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e( 'How to Use', 'obenlo-booking-embed' ); ?></h2>
                <ol style="margin:12px 0 18px 18px;line-height:1.7;color:#1e293b;">
                    <li><?php esc_html_e( 'Sign up or claim your business on Obenlo to get your @handle.', 'obenlo-booking-embed' ); ?></li>
                    <li><?php esc_html_e( 'Open any WordPress Page or Post and add a Shortcode block.', 'obenlo-booking-embed' ); ?></li>
                    <li><?php esc_html_e( 'Paste one of the shortcodes below and publish:', 'obenlo-booking-embed' ); ?></li>
                </ol>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 14px;margin-bottom:14px;">
                    <div style="font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;">
                        <?php esc_html_e( 'Your Shortcode', 'obenlo-booking-embed' ); ?>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <code id="obenlo-embed-shortcode-preview" style="flex:1;padding:6px 8px;background:#ffffff;border:1px solid #cbd5e1;border-radius:4px;font-size:13px;">
                            <?php echo esc_html( $shortcode_text ); ?>
                        </code>
                        <button
                            type="button"
                            class="button"
                            onclick="navigator.clipboard.writeText(document.getElementById('obenlo-embed-shortcode-preview').textContent.trim());this.textContent='Copied!';setTimeout(()=>this.textContent='Copy',1500);"
                        >
                            <?php esc_html_e( 'Copy', 'obenlo-booking-embed' ); ?>
                        </button>
                    </div>
                </div>

                <p style="margin:0 0 8px;font-size:13px;color:#475569;">
                    <strong><?php esc_html_e( 'Override per page:', 'obenlo-booking-embed' ); ?></strong><br />
                    <code>[obenlo_booking handle="<?php echo esc_html( $preview_handle ); ?>" height="<?php echo esc_html( $saved_height ); ?>"<?php echo $saved_tab ? ' tab="' . esc_html( $saved_tab ) . '"' : ''; ?>]</code>
                </p>

                <?php if ( ! empty( $saved_handle ) ) : ?>
                    <p style="margin:14px 0 0;">
                        <a href="<?php echo esc_url( 'https://obenlo.com/@' . rawurlencode( $saved_handle ) . '/' ); ?>" target="_blank" rel="noopener noreferrer" class="button">
                            <?php esc_html_e( 'View Your Public Page on Obenlo →', 'obenlo-booking-embed' ); ?>
                        </a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render the [obenlo_booking] shortcode.
 */
add_shortcode( 'obenlo_booking', function ( $atts ) {
    $default_handle = get_option( 'obenlo_booking_embed_handle', '' );
    $default_height = get_option( 'obenlo_booking_embed_height', 1050 );
    $default_tab    = get_option( 'obenlo_booking_embed_tab', '' );

    $atts = shortcode_atts( array(
        'handle' => $default_handle,
        'height' => (string) $default_height,
        'tab'    => (string) $default_tab,
    ), $atts, 'obenlo_booking' );

    $handle = obenlo_booking_embed_sanitize_handle( $atts['handle'] );
    if ( empty( $handle ) ) {
        return '<p style="color:#dc2626;font-weight:600;">Obenlo Booking: please specify a handle, e.g. <code>[obenlo_booking handle="obenlo"]</code>, or set a default handle in <strong>Obenlo Booking</strong> settings.</p>';
    }

    $height = obenlo_booking_embed_sanitize_height( $atts['height'] );
    $tab    = obenlo_booking_embed_sanitize_tab( $atts['tab'] );
    $src    = 'https://obenlo.com/@' . rawurlencode( $handle ) . '/?embed=1';
    if ( ! empty( $tab ) ) {
        $src .= '&tab=' . rawurlencode( $tab );
    }

    return '<div class="alignwide obenlo-booking-embed-wrap" style="width:100%;max-width:100%;display:block;margin:20px 0;box-sizing:border-box;">'
        . '<iframe src="' . esc_url( $src ) . '" width="100%" height="' . esc_attr( $height ) . '" style="display:block;width:100%;min-width:100%;max-width:100%;border:1px solid #e2e8f0;border-radius:16px;background:#ffffff;box-shadow:0 4px 20px rgba(15,23,42,0.06);overflow:hidden;" loading="lazy" title="Book on Obenlo"></iframe>'
        . '</div>';
} );
