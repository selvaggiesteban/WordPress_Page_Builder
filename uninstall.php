<?php
/**
 * Desinstalación del plugin
 */

// Si no se llama desde WordPress uninstall, salir
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Eliminar opciones
delete_option('lbp_license');
delete_option('lbp_version');
delete_option('lbp_installed_at');
delete_option('lbp_default_schema_type');
delete_option('lbp_enable_analytics_tracking');
delete_option('lbp_leads_email_notifications');
delete_option('lbp_leads_notification_email');

// Eliminar transients
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_lbp_%'");
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_lbp_%'");

// Eliminar tablas personalizadas
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}lbp_leads");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}lbp_analytics");

// Eliminar posts del CPT
$landings = get_posts([
    'post_type'      => 'lbp_landing',
    'posts_per_page' => -1,
    'post_status'    => 'any',
    'fields'         => 'ids',
]);

foreach ($landings as $landing_id) {
    wp_delete_post($landing_id, true);
}

// Eliminar directorio de uploads
$upload_dir = wp_upload_dir();
$lbp_dir = $upload_dir['basedir'] . '/landing-builder-pro';

if (is_dir($lbp_dir)) {
    $files = glob($lbp_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    rmdir($lbp_dir);
}

// Limpiar rewrite rules
flush_rewrite_rules();
