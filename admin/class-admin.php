<?php
/**
 * Clase de Administración - Panel de control del plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Admin {

    /**
     * Agregar menús de administración
     */
    public function add_admin_menu() {
        // Menú principal
        add_menu_page(
            __('Landing Builder Pro', 'landing-builder-pro'),
            __('Landing Builder', 'landing-builder-pro'),
            'edit_pages',
            'landing-builder-pro',
            [$this, 'render_dashboard'],
            'dashicons-welcome-widgets-menus',
            30
        );

        // Submenú: Dashboard
        add_submenu_page(
            'landing-builder-pro',
            __('Dashboard', 'landing-builder-pro'),
            __('Dashboard', 'landing-builder-pro'),
            'edit_pages',
            'landing-builder-pro',
            [$this, 'render_dashboard']
        );

        // Submenú: Todas las Landings
        add_submenu_page(
            'landing-builder-pro',
            __('Todas las Landings', 'landing-builder-pro'),
            __('Todas las Landings', 'landing-builder-pro'),
            'edit_pages',
            'edit.php?post_type=lbp_landing'
        );

        // Submenú: Crear Nueva
        add_submenu_page(
            'landing-builder-pro',
            __('Crear Nueva', 'landing-builder-pro'),
            __('Crear Nueva', 'landing-builder-pro'),
            'edit_pages',
            'lbp-new-landing',
            [$this, 'render_new_landing']
        );

        // Submenú: Editor (oculto, se accede desde la lista)
        add_submenu_page(
            null, // No mostrar en menú
            __('Editor', 'landing-builder-pro'),
            __('Editor', 'landing-builder-pro'),
            'edit_pages',
            'lbp-editor',
            [$this, 'render_editor']
        );

        // Submenú: Plantillas
        add_submenu_page(
            'landing-builder-pro',
            __('Plantillas', 'landing-builder-pro'),
            __('Plantillas', 'landing-builder-pro'),
            'edit_pages',
            'lbp-templates',
            [$this, 'render_templates']
        );

        // Submenú: Leads
        add_submenu_page(
            'landing-builder-pro',
            __('Leads', 'landing-builder-pro'),
            __('Leads', 'landing-builder-pro'),
            'edit_pages',
            'lbp-leads',
            [$this, 'render_leads']
        );

        // Submenú: Licencia
        add_submenu_page(
            'landing-builder-pro',
            __('Licencia', 'landing-builder-pro'),
            __('Licencia', 'landing-builder-pro'),
            'manage_options',
            'lbp-license',
            [$this, 'render_license']
        );
    }

    /**
     * Enqueue scripts y estilos de admin
     */
    public function enqueue_scripts($hook) {
        // Solo en páginas del plugin
        if (strpos($hook, 'lbp') === false && strpos($hook, 'landing-builder') === false) {
            return;
        }

        // CSS Admin
        wp_enqueue_style(
            'lbp-admin',
            LBP_PLUGIN_URL . 'admin/css/admin-style.css',
            [],
            LBP_VERSION
        );

        // Media uploader
        wp_enqueue_media();

        // Sortable para drag & drop
        wp_enqueue_script('jquery-ui-sortable');

        // JS Admin
        wp_enqueue_script(
            'lbp-admin',
            LBP_PLUGIN_URL . 'admin/js/admin.js',
            ['jquery', 'jquery-ui-sortable'],
            LBP_VERSION,
            true
        );

        // Editor JS (solo en página de editor)
        if (strpos($hook, 'lbp-editor') !== false) {
            wp_enqueue_script(
                'lbp-editor',
                LBP_PLUGIN_URL . 'admin/js/editor.js',
                ['jquery', 'jquery-ui-sortable', 'wp-util'],
                LBP_VERSION,
                true
            );
        }

        // Localización
        wp_localize_script('lbp-admin', 'lbpAdmin', [
            'ajaxUrl'    => admin_url('admin-ajax.php'),
            'nonce'      => wp_create_nonce('lbp_admin_nonce'),
            'strings'    => [
                'confirmDelete' => __('¿Estás seguro de que quieres eliminar este bloque?', 'landing-builder-pro'),
                'saving'        => __('Guardando...', 'landing-builder-pro'),
                'saved'         => __('¡Guardado!', 'landing-builder-pro'),
                'error'         => __('Error al guardar', 'landing-builder-pro'),
                'selectImage'   => __('Seleccionar imagen', 'landing-builder-pro'),
                'useImage'      => __('Usar esta imagen', 'landing-builder-pro'),
            ],
            'previewUrl' => admin_url('admin-ajax.php?action=lbp_get_preview'),
            'blockTypes' => LBP_Block_Manager::get_block_types(),
        ]);
    }

    /**
     * Renderizar Dashboard
     */
    public function render_dashboard() {
        include LBP_PLUGIN_DIR . 'admin/views/dashboard.php';
    }

    /**
     * Renderizar página de nueva landing
     */
    public function render_new_landing() {
        include LBP_PLUGIN_DIR . 'admin/views/new-landing.php';
    }

    /**
     * Renderizar Editor
     */
    public function render_editor() {
        $post_id = isset($_GET['landing_id']) ? intval($_GET['landing_id']) : 0;
        
        if (!$post_id) {
            wp_die(__('Landing no encontrada', 'landing-builder-pro'));
        }

        $post = get_post($post_id);
        
        if (!$post || $post->post_type !== 'lbp_landing') {
            wp_die(__('Landing no válida', 'landing-builder-pro'));
        }

        include LBP_PLUGIN_DIR . 'admin/views/editor.php';
    }

    /**
     * Renderizar Plantillas
     */
    public function render_templates() {
        include LBP_PLUGIN_DIR . 'admin/views/templates.php';
    }

    /**
     * Renderizar Leads
     */
    public function render_leads() {
        include LBP_PLUGIN_DIR . 'admin/views/leads.php';
    }

    /**
     * Renderizar Licencia
     */
    public function render_license() {
        include LBP_PLUGIN_DIR . 'admin/views/license.php';
    }

    /**
     * AJAX: Guardar landing
     */
    public function ajax_save_landing() {
        check_ajax_referer('lbp_admin_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(['message' => __('Sin permisos', 'landing-builder-pro')]);
        }

        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
        
        if (!$post_id) {
            wp_send_json_error(['message' => __('ID no válido', 'landing-builder-pro')]);
        }

        // Actualizar título si se envió
        if (isset($_POST['title'])) {
            wp_update_post([
                'ID'         => $post_id,
                'post_title' => sanitize_text_field($_POST['title']),
            ]);
        }

        // Guardar bloques
        if (isset($_POST['blocks'])) {
            $blocks = json_decode(stripslashes($_POST['blocks']), true);
            if (is_array($blocks)) {
                LBP_Post_Type::save_blocks($post_id, $blocks);
            }
        }

        // Guardar SEO
        if (isset($_POST['seo'])) {
            $seo = json_decode(stripslashes($_POST['seo']), true);
            if (is_array($seo)) {
                LBP_Post_Type::save_seo($post_id, $seo);
            }
        }

        // Guardar integraciones
        if (isset($_POST['integrations'])) {
            $integrations = json_decode(stripslashes($_POST['integrations']), true);
            if (is_array($integrations)) {
                LBP_Post_Type::save_integrations($post_id, $integrations);
            }
        }

        wp_send_json_success([
            'message' => __('Guardado correctamente', 'landing-builder-pro'),
            'post_id' => $post_id,
        ]);
    }

    /**
     * AJAX: Obtener datos de landing
     */
    public function ajax_get_landing() {
        check_ajax_referer('lbp_admin_nonce', 'nonce');

        $post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
        
        if (!$post_id) {
            wp_send_json_error(['message' => __('ID no válido', 'landing-builder-pro')]);
        }

        $post = get_post($post_id);
        
        if (!$post || $post->post_type !== 'lbp_landing') {
            wp_send_json_error(['message' => __('Landing no encontrada', 'landing-builder-pro')]);
        }

        wp_send_json_success([
            'title'        => $post->post_title,
            'status'       => $post->post_status,
            'permalink'    => get_permalink($post_id),
            'blocks'       => LBP_Post_Type::get_blocks($post_id),
            'seo'          => LBP_Post_Type::get_seo($post_id),
            'integrations' => LBP_Post_Type::get_integrations($post_id),
        ]);
    }

    /**
     * AJAX: Eliminar bloque
     */
    public function ajax_delete_block() {
        check_ajax_referer('lbp_admin_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(['message' => __('Sin permisos', 'landing-builder-pro')]);
        }

        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
        $block_id = isset($_POST['block_id']) ? sanitize_text_field($_POST['block_id']) : '';

        if (!$post_id || !$block_id) {
            wp_send_json_error(['message' => __('Datos incompletos', 'landing-builder-pro')]);
        }

        $blocks = LBP_Post_Type::get_blocks($post_id);
        $new_blocks = array_filter($blocks, function($block) use ($block_id) {
            return $block['id'] !== $block_id;
        });

        LBP_Post_Type::save_blocks($post_id, array_values($new_blocks));

        wp_send_json_success(['message' => __('Bloque eliminado', 'landing-builder-pro')]);
    }

    /**
     * AJAX: Reordenar bloques
     */
    public function ajax_reorder_blocks() {
        check_ajax_referer('lbp_admin_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(['message' => __('Sin permisos', 'landing-builder-pro')]);
        }

        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
        $order = isset($_POST['order']) ? $_POST['order'] : [];

        if (!$post_id || !is_array($order)) {
            wp_send_json_error(['message' => __('Datos incompletos', 'landing-builder-pro')]);
        }

        $blocks = LBP_Post_Type::get_blocks($post_id);
        $blocks_by_id = [];
        
        foreach ($blocks as $block) {
            $blocks_by_id[$block['id']] = $block;
        }

        $new_blocks = [];
        foreach ($order as $index => $block_id) {
            if (isset($blocks_by_id[$block_id])) {
                $block = $blocks_by_id[$block_id];
                $block['order'] = $index;
                $new_blocks[] = $block;
            }
        }

        LBP_Post_Type::save_blocks($post_id, $new_blocks);

        wp_send_json_success(['message' => __('Orden actualizado', 'landing-builder-pro')]);
    }

    /**
     * AJAX: Obtener preview
     */
    public function ajax_get_preview() {
        $post_id = isset($_GET['landing_id']) ? intval($_GET['landing_id']) : 0;
        
        if (!$post_id) {
            wp_die(__('Landing no encontrada', 'landing-builder-pro'));
        }

        // Renderizar landing sin cache
        $renderer = new LBP_Renderer();
        $renderer->render_preview($post_id);
        exit;
    }

    /**
     * AJAX: Activar licencia
     */
    public function ajax_activate_license() {
        check_ajax_referer('lbp_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Sin permisos', 'landing-builder-pro')]);
        }

        $license_key = isset($_POST['license_key']) ? sanitize_text_field($_POST['license_key']) : '';
        
        $result = LBP_License::activate($license_key);
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    /**
     * AJAX: Importar plantilla
     */
    public function ajax_import_template() {
        check_ajax_referer('lbp_admin_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(['message' => __('Sin permisos', 'landing-builder-pro')]);
        }

        $template_id = isset($_POST['template_id']) ? sanitize_text_field($_POST['template_id']) : '';
        $landing_title = isset($_POST['title']) ? sanitize_text_field($_POST['title']) : __('Nueva Landing', 'landing-builder-pro');

        if (empty($template_id)) {
            wp_send_json_error(['message' => __('Plantilla no especificada', 'landing-builder-pro')]);
        }

        // Cargar plantilla
        $template_file = LBP_PLUGIN_DIR . 'templates/' . $template_id . '/config.json';
        
        if (!file_exists($template_file)) {
            wp_send_json_error(['message' => __('Plantilla no encontrada', 'landing-builder-pro')]);
        }

        $template_data = json_decode(file_get_contents($template_file), true);

        if (!$template_data) {
            wp_send_json_error(['message' => __('Error al leer la plantilla', 'landing-builder-pro')]);
        }

        // Crear nuevo post
        $post_id = wp_insert_post([
            'post_title'  => $landing_title,
            'post_type'   => 'lbp_landing',
            'post_status' => 'draft',
        ]);

        if (is_wp_error($post_id)) {
            wp_send_json_error(['message' => $post_id->get_error_message()]);
        }

        // Guardar datos de la plantilla
        if (!empty($template_data['blocks'])) {
            // Regenerar IDs de bloques
            $blocks = $template_data['blocks'];
            foreach ($blocks as &$block) {
                $block['id'] = uniqid('block_');
            }
            LBP_Post_Type::save_blocks($post_id, $blocks);
        }

        if (!empty($template_data['seo'])) {
            LBP_Post_Type::save_seo($post_id, $template_data['seo']);
        }

        update_post_meta($post_id, '_lbp_template', $template_id);

        wp_send_json_success([
            'message'    => __('Landing creada correctamente', 'landing-builder-pro'),
            'post_id'    => $post_id,
            'edit_url'   => admin_url('admin.php?page=lbp-editor&landing_id=' . $post_id),
        ]);
    }
}
