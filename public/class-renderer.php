<?php
/**
 * Renderizador de Landing Pages - Genera el HTML del frontend
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Renderer {

    /**
     * Enqueue assets del frontend
     */
    public function enqueue_assets() {
        global $post;

        if (!$post || $post->post_type !== 'lbp_landing') {
            return;
        }

        // CSS base
        wp_enqueue_style(
            'lbp-frontend',
            LBP_PLUGIN_URL . 'public/css/frontend.css',
            [],
            LBP_VERSION
        );

        // Google Fonts
        wp_enqueue_style(
            'lbp-google-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap',
            [],
            null
        );

        // Font Awesome
        wp_enqueue_style(
            'lbp-fontawesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            [],
            '6.5.1'
        );

        // JavaScript
        wp_enqueue_script(
            'lbp-frontend',
            LBP_PLUGIN_URL . 'public/js/main.js',
            ['jquery'],
            LBP_VERSION,
            true
        );

        // Variables JS
        $integrations = LBP_Post_Type::get_integrations($post->ID);
        wp_localize_script('lbp-frontend', 'lbpFrontend', [
            'ajaxUrl'   => admin_url('admin-ajax.php'),
            'nonce'     => wp_create_nonce('lbp_public_nonce'),
            'landingId' => $post->ID,
        ]);

        // Script de tracking
        if (!empty($integrations['ga4_enabled']) || !empty($integrations['gtm_enabled']) || !empty($integrations['pixel_enabled'])) {
            $tracking_script = LBP_Analytics::get_event_tracking_script($integrations);
            wp_add_inline_script('lbp-frontend', $tracking_script);
        }
    }

    /**
     * Renderizar preview para el editor
     */
    public function render_preview($post_id) {
        $post = get_post($post_id);
        if (!$post) {
            echo '<p>Landing no encontrada</p>';
            return;
        }

        $this->render($post, true);
    }

    /**
     * Renderizar landing page completa
     */
    public function render($post, $is_preview = false) {
        $blocks = LBP_Post_Type::get_blocks($post->ID);
        $seo = LBP_Post_Type::get_seo($post->ID);
        $integrations = LBP_Post_Type::get_integrations($post->ID);

        // Iniciar output
        ?>
        <!DOCTYPE html>
        <html <?php language_attributes(); ?>>
        <head>
            <meta charset="<?php bloginfo('charset'); ?>">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            
            <?php if (!$is_preview): ?>
                <?php wp_head(); ?>
            <?php else: ?>
                <!-- Preview Mode Styles -->
                <link rel="stylesheet" href="<?php echo LBP_PLUGIN_URL; ?>public/css/frontend.css?v=<?php echo LBP_VERSION; ?>">
                <link rel="preconnect" href="https://fonts.googleapis.com">
                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
            <?php endif; ?>
        </head>
        <body class="lbp-landing">
            <?php
            // GTM noscript
            if (!empty($integrations['gtm_enabled']) && !empty($integrations['gtm_container_id'])) {
                LBP_Analytics::render_gtm_body($integrations['gtm_container_id']);
            }

            // Renderizar bloques
            foreach ($blocks as $block) {
                $this->render_block($block, $post->ID);
            }

            // WhatsApp button
            $whatsapp_block = $this->find_block_by_type($blocks, 'whatsapp_button');
            if ($whatsapp_block) {
                echo LBP_WhatsApp::render_float_button($whatsapp_block['settings'], $post->ID);
            }
            ?>

            <?php if (!$is_preview): ?>
                <?php wp_footer(); ?>
            <?php else: ?>
                <script src="<?php echo LBP_PLUGIN_URL; ?>public/js/main.js?v=<?php echo LBP_VERSION; ?>"></script>
            <?php endif; ?>
        </body>
        </html>
        <?php
    }

    /**
     * Renderizar un bloque individual
     */
    public function render_block($block, $post_id) {
        $type = $block['type'];
        $settings = $block['settings'];
        $block_id = $block['id'];

        // Buscar template del bloque
        $template_file = LBP_PLUGIN_DIR . 'public/blocks/' . $type . '.php';
        
        if (file_exists($template_file)) {
            include $template_file;
        } else {
            // Bloque no encontrado
            if (current_user_can('edit_posts')) {
                echo '<!-- Block template not found: ' . esc_html($type) . ' -->';
            }
        }
    }

    /**
     * Buscar bloque por tipo
     */
    private function find_block_by_type($blocks, $type) {
        foreach ($blocks as $block) {
            if ($block['type'] === $type) {
                return $block;
            }
        }
        return null;
    }

    /**
     * Helper: Escapar y mostrar texto
     */
    public static function e($text) {
        echo esc_html($text);
    }

    /**
     * Helper: Generar classes de sección
     */
    public static function section_classes($block_id, $extra = '') {
        $classes = 'lbp-section lbp-block-' . esc_attr($block_id);
        if ($extra) {
            $classes .= ' ' . $extra;
        }
        return $classes;
    }

    /**
     * Helper: Renderizar título con highlight
     */
    public static function highlight_title($title, $highlight) {
        if (empty($highlight)) {
            return esc_html($title);
        }
        
        $pattern = '/(' . preg_quote($highlight, '/') . ')/i';
        $replacement = '<span class="highlight">$1</span>';
        
        return preg_replace($pattern, $replacement, esc_html($title));
    }

    /**
     * Helper: Obtener icono FontAwesome
     */
    public static function icon($icon_class, $fallback = 'fas fa-circle') {
        if (empty($icon_class)) {
            $icon_class = $fallback;
        }
        return '<i class="' . esc_attr($icon_class) . '"></i>';
    }

    /**
     * Helper: Renderizar estrellas
     */
    public static function stars($rating = 5) {
        $html = '';
        for ($i = 0; $i < $rating; $i++) {
            $html .= '<i class="fas fa-star"></i>';
        }
        return $html;
    }
}
