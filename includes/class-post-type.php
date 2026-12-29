<?php
/**
 * Clase para el Custom Post Type de Landing Pages
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Post_Type {

    /**
     * Registrar el Custom Post Type
     */
    public function register() {
        $labels = [
            'name'                  => _x('Landing Pages', 'Post type general name', 'landing-builder-pro'),
            'singular_name'         => _x('Landing Page', 'Post type singular name', 'landing-builder-pro'),
            'menu_name'             => _x('Landing Builder', 'Admin Menu text', 'landing-builder-pro'),
            'add_new'               => __('Crear Nueva', 'landing-builder-pro'),
            'add_new_item'          => __('Crear Nueva Landing Page', 'landing-builder-pro'),
            'edit_item'             => __('Editar Landing Page', 'landing-builder-pro'),
            'new_item'              => __('Nueva Landing Page', 'landing-builder-pro'),
            'view_item'             => __('Ver Landing Page', 'landing-builder-pro'),
            'view_items'            => __('Ver Landing Pages', 'landing-builder-pro'),
            'search_items'          => __('Buscar Landing Pages', 'landing-builder-pro'),
            'not_found'             => __('No se encontraron landing pages', 'landing-builder-pro'),
            'not_found_in_trash'    => __('No hay landing pages en la papelera', 'landing-builder-pro'),
            'all_items'             => __('Todas las Landings', 'landing-builder-pro'),
            'archives'              => __('Archivo de Landings', 'landing-builder-pro'),
            'attributes'            => __('Atributos', 'landing-builder-pro'),
            'insert_into_item'      => __('Insertar en landing', 'landing-builder-pro'),
            'uploaded_to_this_item' => __('Subido a esta landing', 'landing-builder-pro'),
            'filter_items_list'     => __('Filtrar landings', 'landing-builder-pro'),
            'items_list_navigation' => __('Navegación de landings', 'landing-builder-pro'),
            'items_list'            => __('Lista de landings', 'landing-builder-pro'),
        ];

        $args = [
            'labels'              => $labels,
            'public'              => true,
            'publicly_queryable'  => true,
            'show_ui'             => true,
            'show_in_menu'        => false, // Lo mostramos en nuestro menú personalizado
            'query_var'           => true,
            'rewrite'             => ['slug' => 'landing', 'with_front' => false],
            'capability_type'     => 'page',
            'has_archive'         => false,
            'hierarchical'        => false,
            'menu_position'       => 20,
            'menu_icon'           => 'dashicons-welcome-widgets-menus',
            'supports'            => ['title', 'thumbnail'],
            'show_in_rest'        => true,
        ];

        register_post_type('lbp_landing', $args);

        // Registrar meta campos
        $this->register_meta_fields();
    }

    /**
     * Registrar meta campos
     */
    private function register_meta_fields() {
        // Bloques de la landing
        register_post_meta('lbp_landing', '_lbp_blocks', [
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function() {
                return current_user_can('edit_posts');
            }
        ]);

        // Configuración SEO
        register_post_meta('lbp_landing', '_lbp_seo', [
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function() {
                return current_user_can('edit_posts');
            }
        ]);

        // Configuración de integraciones
        register_post_meta('lbp_landing', '_lbp_integrations', [
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function() {
                return current_user_can('edit_posts');
            }
        ]);

        // Estilos personalizados
        register_post_meta('lbp_landing', '_lbp_custom_styles', [
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function() {
                return current_user_can('edit_posts');
            }
        ]);

        // Plantilla base usada
        register_post_meta('lbp_landing', '_lbp_template', [
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function() {
                return current_user_can('edit_posts');
            }
        ]);
    }

    /**
     * Obtener los bloques de una landing
     */
    public static function get_blocks($post_id) {
        $blocks_json = get_post_meta($post_id, '_lbp_blocks', true);
        if (empty($blocks_json)) {
            return [];
        }
        return json_decode($blocks_json, true) ?: [];
    }

    /**
     * Guardar los bloques de una landing
     */
    public static function save_blocks($post_id, $blocks) {
        return update_post_meta($post_id, '_lbp_blocks', json_encode($blocks, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtener configuración SEO
     */
    public static function get_seo($post_id) {
        $seo_json = get_post_meta($post_id, '_lbp_seo', true);
        if (empty($seo_json)) {
            return [
                'meta_title'       => '',
                'meta_description' => '',
                'meta_keywords'    => '',
                'og_title'         => '',
                'og_description'   => '',
                'og_image'         => '',
                'twitter_card'     => 'summary_large_image',
                'schema_type'      => 'LocalBusiness',
                'canonical_url'    => '',
                'robots_index'     => true,
                'robots_follow'    => true,
            ];
        }
        return json_decode($seo_json, true) ?: [];
    }

    /**
     * Guardar configuración SEO
     */
    public static function save_seo($post_id, $seo) {
        return update_post_meta($post_id, '_lbp_seo', json_encode($seo, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtener configuración de integraciones
     */
    public static function get_integrations($post_id) {
        $integrations_json = get_post_meta($post_id, '_lbp_integrations', true);
        if (empty($integrations_json)) {
            return [
                'ghl_enabled'      => false,
                'ghl_webhook_url'  => '',
                'ga4_enabled'      => false,
                'ga4_measurement_id' => '',
                'gtm_enabled'      => false,
                'gtm_container_id' => '',
                'pixel_enabled'    => false,
                'pixel_id'         => '',
                'whatsapp_enabled' => false,
                'whatsapp_number'  => '',
                'whatsapp_message' => '',
            ];
        }
        return json_decode($integrations_json, true) ?: [];
    }

    /**
     * Guardar configuración de integraciones
     */
    public static function save_integrations($post_id, $integrations) {
        return update_post_meta($post_id, '_lbp_integrations', json_encode($integrations, JSON_UNESCAPED_UNICODE));
    }
}
