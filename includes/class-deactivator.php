<?php
/**
 * Desactivador del plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Deactivator {

    /**
     * Acciones de desactivación
     */
    public static function deactivate() {
        // Limpiar rewrite rules
        flush_rewrite_rules();

        // Limpiar transients
        self::clear_transients();

        // NO eliminamos datos por si el usuario reactiva el plugin
        // Para eliminación completa, usar uninstall.php
    }

    /**
     * Limpiar transients del plugin
     */
    private static function clear_transients() {
        global $wpdb;
        
        $wpdb->query(
            "DELETE FROM {$wpdb->options} 
             WHERE option_name LIKE '_transient_lbp_%' 
             OR option_name LIKE '_transient_timeout_lbp_%'"
        );
    }
}
