<?php
/**
 * Plugin Name: Landing Builder Pro
 * Plugin URI: https://your-website.com/landing-builder-pro
 * Description: Constructor de Landing Pages profesionales con plantillas predefinidas y editor visual. Ideal para empresas de reformas, servicios y más.
 * Version: 1.0.0
 * Author: Tu Nombre
 * Author URI: https://your-website.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: landing-builder-pro
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Si se accede directamente, salir
if (!defined('ABSPATH')) {
    exit;
}

// Constantes del plugin
define('LBP_VERSION', '1.0.0');
define('LBP_PLUGIN_FILE', __FILE__);
define('LBP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LBP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('LBP_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Clase principal del plugin Landing Builder Pro
 */
final class Landing_Builder_Pro {

    /**
     * Instancia única (Singleton)
     */
    private static $instance = null;

    /**
     * Obtener instancia única
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor privado
     */
    private function __construct() {
        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Cargar dependencias
     */
    private function load_dependencies() {
        // Core
        require_once LBP_PLUGIN_DIR . 'includes/class-post-type.php';
        require_once LBP_PLUGIN_DIR . 'includes/class-block-manager.php';
        require_once LBP_PLUGIN_DIR . 'includes/class-seo-manager.php';
        require_once LBP_PLUGIN_DIR . 'includes/class-license.php';
        
        // Integraciones
        require_once LBP_PLUGIN_DIR . 'includes/integrations/class-gohighlevel.php';
        require_once LBP_PLUGIN_DIR . 'includes/integrations/class-analytics.php';
        require_once LBP_PLUGIN_DIR . 'includes/integrations/class-whatsapp.php';
        
        // Admin
        if (is_admin()) {
            require_once LBP_PLUGIN_DIR . 'admin/class-admin.php';
        }
        
        // Frontend
        require_once LBP_PLUGIN_DIR . 'public/class-renderer.php';
    }

    /**
     * Configurar localización
     */
    private function set_locale() {
        add_action('plugins_loaded', function() {
            load_plugin_textdomain(
                'landing-builder-pro',
                false,
                dirname(LBP_PLUGIN_BASENAME) . '/languages/'
            );
        });
    }

    /**
     * Definir hooks de administración
     */
    private function define_admin_hooks() {
        if (!is_admin()) {
            return;
        }

        $admin = new LBP_Admin();
        
        // Menús
        add_action('admin_menu', [$admin, 'add_admin_menu']);
        
        // Scripts y estilos
        add_action('admin_enqueue_scripts', [$admin, 'enqueue_scripts']);
        
        // AJAX handlers
        add_action('wp_ajax_lbp_save_landing', [$admin, 'ajax_save_landing']);
        add_action('wp_ajax_lbp_get_landing', [$admin, 'ajax_get_landing']);
        add_action('wp_ajax_lbp_delete_block', [$admin, 'ajax_delete_block']);
        add_action('wp_ajax_lbp_reorder_blocks', [$admin, 'ajax_reorder_blocks']);
        add_action('wp_ajax_lbp_get_preview', [$admin, 'ajax_get_preview']);
        add_action('wp_ajax_lbp_activate_license', [$admin, 'ajax_activate_license']);
        add_action('wp_ajax_lbp_import_template', [$admin, 'ajax_import_template']);
    }

    /**
     * Definir hooks públicos
     */
    private function define_public_hooks() {
        // Custom Post Type
        $post_type = new LBP_Post_Type();
        add_action('init', [$post_type, 'register']);
        
        // Template override para landing pages
        add_filter('single_template', [$this, 'load_landing_template']);
        
        // Renderer
        $renderer = new LBP_Renderer();
        add_action('wp_enqueue_scripts', [$renderer, 'enqueue_assets']);
        
        // SEO
        $seo = new LBP_SEO_Manager();
        add_action('wp_head', [$seo, 'render_meta_tags'], 1);
        
        // Integraciones
        $analytics = new LBP_Analytics();
        add_action('wp_head', [$analytics, 'render_tracking_scripts']);
        
        // AJAX público para formularios
        add_action('wp_ajax_lbp_submit_form', [$this, 'ajax_submit_form']);
        add_action('wp_ajax_nopriv_lbp_submit_form', [$this, 'ajax_submit_form']);
    }

    /**
     * Cargar template personalizado para landing pages
     */
    public function load_landing_template($template) {
        global $post;
        
        if ($post && $post->post_type === 'lbp_landing') {
            $custom_template = LBP_PLUGIN_DIR . 'public/templates/landing.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        return $template;
    }

    /**
     * AJAX: Procesar envío de formulario (Calculator, Contact)
     */
    public function ajax_submit_form() {
        check_ajax_referer('lbp_public_nonce', 'nonce');
        
        $landing_id = isset($_POST['landing_id']) ? intval($_POST['landing_id']) : 0;
        $form_data = isset($_POST['form_data']) ? $_POST['form_data'] : [];
        
        if (!$landing_id || empty($form_data)) {
            wp_send_json_error(['message' => __('Datos inválidos', 'landing-builder-pro')]);
        }
        
        // Sanitizar datos
        $sanitized_data = [];
        foreach ($form_data as $key => $value) {
            $sanitized_data[sanitize_key($key)] = sanitize_text_field($value);
        }
        
        // Enviar a GoHighLevel si está configurado
        $ghl = new LBP_GoHighLevel();
        $ghl_result = $ghl->send_lead($landing_id, $sanitized_data);
        
        // Guardar lead en base de datos local
        $this->save_lead($landing_id, $sanitized_data);
        
        // Log para analytics
        do_action('lbp_form_submitted', $landing_id, $sanitized_data);
        
        wp_send_json_success([
            'message' => __('¡Gracias! Te contactaremos pronto.', 'landing-builder-pro'),
            'ghl_sent' => $ghl_result
        ]);
    }

    /**
     * Guardar lead en base de datos
     */
    private function save_lead($landing_id, $data) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lbp_leads';
        
        $wpdb->insert(
            $table_name,
            [
                'landing_id' => $landing_id,
                'lead_data' => json_encode($data),
                'ip_address' => $this->get_client_ip(),
                'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '',
                'created_at' => current_time('mysql')
            ],
            ['%d', '%s', '%s', '%s', '%s']
        );
    }

    /**
     * Obtener IP del cliente
     */
    private function get_client_ip() {
        $ip_keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        foreach ($ip_keys as $key) {
            if (!empty($_SERVER[$key])) {
                return sanitize_text_field($_SERVER[$key]);
            }
        }
        return '';
    }
}

/**
 * Activación del plugin
 */
register_activation_hook(__FILE__, function() {
    require_once LBP_PLUGIN_DIR . 'includes/class-activator.php';
    LBP_Activator::activate();
});

/**
 * Desactivación del plugin
 */
register_deactivation_hook(__FILE__, function() {
    require_once LBP_PLUGIN_DIR . 'includes/class-deactivator.php';
    LBP_Deactivator::deactivate();
});

/**
 * Inicializar el plugin
 */
function landing_builder_pro() {
    return Landing_Builder_Pro::get_instance();
}

// Arrancar el plugin
add_action('plugins_loaded', 'landing_builder_pro');
