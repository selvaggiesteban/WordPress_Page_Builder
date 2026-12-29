<?php
/**
 * Activador del plugin - Se ejecuta al activar
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Activator {

    /**
     * Acciones de activación
     */
    public static function activate() {
        // Crear tablas de base de datos
        self::create_tables();

        // Registrar CPT para flush de rewrite rules
        require_once LBP_PLUGIN_DIR . 'includes/class-post-type.php';
        $post_type = new LBP_Post_Type();
        $post_type->register();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Configuración por defecto
        self::default_options();

        // Crear directorio de templates
        self::create_directories();

        // Marcar versión instalada
        update_option('lbp_version', LBP_VERSION);
        update_option('lbp_installed_at', current_time('mysql'));
    }

    /**
     * Crear tablas de base de datos
     */
    private static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Tabla de leads
        $table_leads = $wpdb->prefix . 'lbp_leads';
        
        $sql_leads = "CREATE TABLE IF NOT EXISTS $table_leads (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            landing_id bigint(20) unsigned NOT NULL,
            lead_data longtext NOT NULL,
            ip_address varchar(45) DEFAULT '',
            user_agent text DEFAULT '',
            sent_to_ghl tinyint(1) DEFAULT 0,
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY landing_id (landing_id),
            KEY created_at (created_at)
        ) $charset_collate;";

        // Tabla de analytics (opcional, para tracking interno)
        $table_analytics = $wpdb->prefix . 'lbp_analytics';
        
        $sql_analytics = "CREATE TABLE IF NOT EXISTS $table_analytics (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            landing_id bigint(20) unsigned NOT NULL,
            event_type varchar(50) NOT NULL,
            event_data text DEFAULT '',
            ip_address varchar(45) DEFAULT '',
            user_agent text DEFAULT '',
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY landing_id (landing_id),
            KEY event_type (event_type),
            KEY created_at (created_at)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_leads);
        dbDelta($sql_analytics);
    }

    /**
     * Opciones por defecto
     */
    private static function default_options() {
        // Opciones globales del plugin
        $default_options = [
            'default_schema_type' => 'HomeAndConstructionBusiness',
            'enable_analytics_tracking' => true,
            'leads_email_notifications' => true,
            'leads_notification_email' => get_option('admin_email'),
        ];

        foreach ($default_options as $key => $value) {
            if (get_option('lbp_' . $key) === false) {
                add_option('lbp_' . $key, $value);
            }
        }
    }

    /**
     * Crear directorios necesarios
     */
    private static function create_directories() {
        $upload_dir = wp_upload_dir();
        $lbp_dir = $upload_dir['basedir'] . '/landing-builder-pro';

        if (!file_exists($lbp_dir)) {
            wp_mkdir_p($lbp_dir);
        }

        // Crear archivo index.php para seguridad
        $index_file = $lbp_dir . '/index.php';
        if (!file_exists($index_file)) {
            file_put_contents($index_file, '<?php // Silence is golden');
        }
    }
}
