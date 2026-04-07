<?php
/**
 * garyofcinema.blog — Custom Functions
 * All custom code added to the Astra child theme's functions.php
 *
 * These snippets live inside the Astra theme's functions.php file at:
 *   Appearance > Theme File Editor > functions.php
 *
 * PRICING STRUCTURE:
 *   - Base product price: $4.00 (set directly on each WooCommerce product)
 *   - Online ordering fee: +$3.00 (applied automatically via cart hook below)
 *   - Shipping: added by WooCommerce if customer selects "Flat rate" at checkout
 *   - Local pickup: $0.00 (no shipping fee if picking up in person)
 */

// ─────────────────────────────────────────────────────────────────────────────
// 1. WOOCOMMERCE: $3 Online Ordering Fee
// ─────────────────────────────────────────────────────────────────────────────
/**
 * Adds a $3 online ordering fee to every cart.
 * Base product price = $4. Online fee = $3. Shipping added separately if needed.
 */
add_action( 'woocommerce_cart_calculate_fees', function() {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
        return;
    }
    WC()->cart->add_fee( 'Online Ordering Fee', 3.00 );
} );


// ─────────────────────────────────────────────────────────────────────────────
// 2. HEADER & NAVIGATION: Fix Oversized Logo + Tighten Header
// ─────────────────────────────────────────────────────────────────────────────
/**
 * Injects CSS to shrink the oversized logo and clean up the header layout.
 * Targets Astra theme CSS classes for the site header and primary nav.
 */
add_action( 'wp_head', function() {
    echo '<style id="garyofcinema-header-fix">
        /* Shrink the oversized logo */
        .ast-site-identity img,
        .custom-logo-link img,
        .astra-logo-svg {
            max-height: 65px !important;
            width: auto !important;
            height: auto !important;
        }
        /* Vertically center header contents */
        .main-header-bar .ast-flex,
        .main-header-bar .ast-header-break-point {
            align-items: center !important;
        }
        /* Tighten header height */
        .main-header-bar {
            padding-top: 8px !important;
            padding-bottom: 8px !important;
        }
        /* Nav links: slightly larger and spaced */
        .main-header-menu .menu-link,
        .ast-primary-menu-disabled .main-header-bar-navigation .menu-link {
            font-size: 0.95rem;
            font-weight: 500;
            letter-spacing: 0.04em;
        }
    </style>' . "\n";
} );


// ─────────────────────────────────────────────────────────────────────────────
// 3. PRINT QUEUE: REST API Nonce Injection (Legacy — not currently needed)
// ─────────────────────────────────────────────────────────────────────────────
/**
 * Originally used to inject wpApiSettings nonce for the Print Queue page
 * before the switch to wp.apiFetch. Kept here for reference.
 * Can be removed if Print Queue JS is working without it.
 */
/*
add_action( 'wp_head', function() {
    if ( is_user_logged_in() && is_page( 'print-queue' ) ) {
        $nonce = wp_create_nonce( 'wp_rest' );
        echo '<script>window.wpApiSettings = window.wpApiSettings || {}; window.wpApiSettings.nonce = "' . esc_js( $nonce ) . '"; window.wpApiSettings.root = "' . esc_url_raw( rest_url() ) . '";</script>' . "\n";
    }
} );
*/
