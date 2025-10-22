<?php
/**
 * Template pour l'archive des boutiques par catégorie
 * Ce template est chargé automatiquement pour les URLs /vendor-category/nom-categorie/
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$plugin_instance = WCFM_Vendor_Categories_Shortcodes::get_instance();
$category_slug = get_query_var( 'wcfm_vendor_category' );

// Si pas de catégorie, rediriger vers /vendors
if ( empty( $category_slug ) ) {
    wp_redirect( home_url( '/vendors/' ) );
    exit;
}

// Récupérer et afficher le contenu via le shortcode
echo do_shortcode( '[wcfm_category_stores]' );

get_footer();
