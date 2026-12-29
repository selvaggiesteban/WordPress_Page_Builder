<?php
/**
 * Vista: Editor de Landing Page
 */

if (!defined('ABSPATH')) {
    exit;
}

$blocks = LBP_Post_Type::get_blocks($post_id);
$seo = LBP_Post_Type::get_seo($post_id);
$integrations = LBP_Post_Type::get_integrations($post_id);
$block_types = LBP_Block_Manager::get_block_types();
?>

<div class="wrap lbp-editor-wrap">
    <input type="hidden" id="lbp-post-id" value="<?php echo esc_attr($post_id); ?>">
    
    <!-- Header -->
    <div class="lbp-editor-header">
        <div class="lbp-editor-header-left">
            <a href="<?php echo admin_url('admin.php?page=landing-builder-pro'); ?>" class="lbp-back-link">
                <span class="dashicons dashicons-arrow-left-alt"></span>
            </a>
            <input type="text" id="lbp-landing-title" class="lbp-title-input" 
                   value="<?php echo esc_attr($post->post_title); ?>" 
                   placeholder="<?php esc_attr_e('Título de la landing...', 'landing-builder-pro'); ?>">
            <span class="lbp-status-badge lbp-status-<?php echo esc_attr($post->post_status); ?>">
                <?php echo $post->post_status === 'publish' ? __('Publicada', 'landing-builder-pro') : __('Borrador', 'landing-builder-pro'); ?>
            </span>
        </div>
        <div class="lbp-editor-header-right">
            <button type="button" class="button" id="lbp-preview-btn">
                <span class="dashicons dashicons-visibility"></span>
                <?php _e('Vista previa', 'landing-builder-pro'); ?>
            </button>
            <button type="button" class="button button-primary" id="lbp-save-btn">
                <span class="dashicons dashicons-saved"></span>
                <?php _e('Guardar', 'landing-builder-pro'); ?>
            </button>
            <?php if ($post->post_status === 'draft'): ?>
            <button type="button" class="button button-primary" id="lbp-publish-btn">
                <span class="dashicons dashicons-upload"></span>
                <?php _e('Publicar', 'landing-builder-pro'); ?>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabs de navegación -->
    <div class="lbp-editor-tabs">
        <button type="button" class="lbp-tab active" data-tab="blocks">
            <span class="dashicons dashicons-screenoptions"></span>
            <?php _e('Bloques', 'landing-builder-pro'); ?>
        </button>
        <button type="button" class="lbp-tab" data-tab="seo">
            <span class="dashicons dashicons-search"></span>
            <?php _e('SEO', 'landing-builder-pro'); ?>
        </button>
        <button type="button" class="lbp-tab" data-tab="integrations">
            <span class="dashicons dashicons-admin-plugins"></span>
            <?php _e('Integraciones', 'landing-builder-pro'); ?>
        </button>
    </div>

    <!-- Contenido del editor -->
    <div class="lbp-editor-content">
        <!-- Panel izquierdo: Bloques -->
        <div class="lbp-editor-sidebar">
            <!-- Tab Bloques -->
            <div class="lbp-tab-content active" data-tab="blocks">
                <div class="lbp-blocks-list" id="lbp-blocks-list">
                    <?php if (empty($blocks)): ?>
                    <div class="lbp-empty-blocks" id="lbp-empty-blocks">
                        <span class="dashicons dashicons-welcome-add-page"></span>
                        <p><?php _e('Añade tu primer bloque', 'landing-builder-pro'); ?></p>
                    </div>
                    <?php else: ?>
                        <?php foreach ($blocks as $block): ?>
                        <div class="lbp-block-item" data-block-id="<?php echo esc_attr($block['id']); ?>" data-block-type="<?php echo esc_attr($block['type']); ?>">
                            <div class="lbp-block-handle">
                                <span class="dashicons dashicons-menu"></span>
                            </div>
                            <div class="lbp-block-info">
                                <span class="lbp-block-icon">
                                    <span class="dashicons <?php echo esc_attr($block_types[$block['type']]['icon'] ?? 'dashicons-block-default'); ?>"></span>
                                </span>
                                <span class="lbp-block-name"><?php echo esc_html($block_types[$block['type']]['name'] ?? $block['type']); ?></span>
                            </div>
                            <div class="lbp-block-actions">
                                <button type="button" class="lbp-block-edit" title="<?php esc_attr_e('Editar', 'landing-builder-pro'); ?>">
                                    <span class="dashicons dashicons-edit"></span>
                                </button>
                                <button type="button" class="lbp-block-delete" title="<?php esc_attr_e('Eliminar', 'landing-builder-pro'); ?>">
                                    <span class="dashicons dashicons-trash"></span>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="lbp-add-block">
                    <button type="button" class="button button-primary button-large" id="lbp-add-block-btn">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        <?php _e('Añadir Bloque', 'landing-builder-pro'); ?>
                    </button>
                </div>
            </div>

            <!-- Tab SEO -->
            <div class="lbp-tab-content" data-tab="seo">
                <div class="lbp-seo-form">
                    <div class="lbp-form-group">
                        <label for="lbp-seo-title"><?php _e('Meta Title', 'landing-builder-pro'); ?></label>
                        <input type="text" id="lbp-seo-title" class="lbp-input" 
                               value="<?php echo esc_attr($seo['meta_title'] ?? ''); ?>"
                               maxlength="60">
                        <div class="lbp-char-count"><span id="seo-title-count">0</span>/60</div>
                    </div>

                    <div class="lbp-form-group">
                        <label for="lbp-seo-description"><?php _e('Meta Description', 'landing-builder-pro'); ?></label>
                        <textarea id="lbp-seo-description" class="lbp-textarea" rows="3" 
                                  maxlength="160"><?php echo esc_textarea($seo['meta_description'] ?? ''); ?></textarea>
                        <div class="lbp-char-count"><span id="seo-desc-count">0</span>/160</div>
                    </div>

                    <div class="lbp-form-group">
                        <label for="lbp-seo-keywords"><?php _e('Keywords', 'landing-builder-pro'); ?></label>
                        <input type="text" id="lbp-seo-keywords" class="lbp-input" 
                               value="<?php echo esc_attr($seo['meta_keywords'] ?? ''); ?>"
                               placeholder="<?php esc_attr_e('palabra1, palabra2, palabra3', 'landing-builder-pro'); ?>">
                    </div>

                    <hr>
                    <h4><?php _e('Open Graph', 'landing-builder-pro'); ?></h4>

                    <div class="lbp-form-group">
                        <label for="lbp-og-title"><?php _e('OG Title', 'landing-builder-pro'); ?></label>
                        <input type="text" id="lbp-og-title" class="lbp-input" 
                               value="<?php echo esc_attr($seo['og_title'] ?? ''); ?>">
                    </div>

                    <div class="lbp-form-group">
                        <label for="lbp-og-description"><?php _e('OG Description', 'landing-builder-pro'); ?></label>
                        <textarea id="lbp-og-description" class="lbp-textarea" rows="2"><?php echo esc_textarea($seo['og_description'] ?? ''); ?></textarea>
                    </div>

                    <div class="lbp-form-group">
                        <label for="lbp-og-image"><?php _e('OG Image', 'landing-builder-pro'); ?></label>
                        <div class="lbp-image-field">
                            <input type="text" id="lbp-og-image" class="lbp-input" 
                                   value="<?php echo esc_attr($seo['og_image'] ?? ''); ?>">
                            <button type="button" class="button lbp-media-upload" data-target="lbp-og-image">
                                <span class="dashicons dashicons-upload"></span>
                            </button>
                        </div>
                    </div>

                    <hr>
                    <h4><?php _e('Schema.org', 'landing-builder-pro'); ?></h4>

                    <div class="lbp-form-group">
                        <label for="lbp-schema-type"><?php _e('Tipo de Schema', 'landing-builder-pro'); ?></label>
                        <select id="lbp-schema-type" class="lbp-select">
                            <?php foreach (LBP_SEO_Manager::get_schema_types() as $value => $label): ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($seo['schema_type'] ?? 'LocalBusiness', $value); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="lbp-form-row">
                        <div class="lbp-form-group lbp-form-half">
                            <label>
                                <input type="checkbox" id="lbp-robots-index" <?php checked($seo['robots_index'] ?? true); ?>>
                                <?php _e('Index', 'landing-builder-pro'); ?>
                            </label>
                        </div>
                        <div class="lbp-form-group lbp-form-half">
                            <label>
                                <input type="checkbox" id="lbp-robots-follow" <?php checked($seo['robots_follow'] ?? true); ?>>
                                <?php _e('Follow', 'landing-builder-pro'); ?>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Integraciones -->
            <div class="lbp-tab-content" data-tab="integrations">
                <div class="lbp-integrations-form">
                    <!-- GoHighLevel -->
                    <div class="lbp-integration-section">
                        <div class="lbp-integration-header">
                            <label class="lbp-toggle">
                                <input type="checkbox" id="lbp-ghl-enabled" <?php checked($integrations['ghl_enabled'] ?? false); ?>>
                                <span class="lbp-toggle-slider"></span>
                            </label>
                            <h4><?php _e('GoHighLevel', 'landing-builder-pro'); ?></h4>
                        </div>
                        <div class="lbp-integration-fields" id="lbp-ghl-fields">
                            <div class="lbp-form-group">
                                <label for="lbp-ghl-webhook"><?php _e('Webhook URL', 'landing-builder-pro'); ?></label>
                                <input type="url" id="lbp-ghl-webhook" class="lbp-input" 
                                       value="<?php echo esc_attr($integrations['ghl_webhook_url'] ?? ''); ?>"
                                       placeholder="https://...">
                                <button type="button" class="button button-small" id="lbp-test-ghl">
                                    <?php _e('Probar conexión', 'landing-builder-pro'); ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Google Analytics 4 -->
                    <div class="lbp-integration-section">
                        <div class="lbp-integration-header">
                            <label class="lbp-toggle">
                                <input type="checkbox" id="lbp-ga4-enabled" <?php checked($integrations['ga4_enabled'] ?? false); ?>>
                                <span class="lbp-toggle-slider"></span>
                            </label>
                            <h4><?php _e('Google Analytics 4', 'landing-builder-pro'); ?></h4>
                        </div>
                        <div class="lbp-integration-fields" id="lbp-ga4-fields">
                            <div class="lbp-form-group">
                                <label for="lbp-ga4-id"><?php _e('Measurement ID', 'landing-builder-pro'); ?></label>
                                <input type="text" id="lbp-ga4-id" class="lbp-input" 
                                       value="<?php echo esc_attr($integrations['ga4_measurement_id'] ?? ''); ?>"
                                       placeholder="G-XXXXXXXXXX">
                            </div>
                        </div>
                    </div>

                    <!-- Google Tag Manager -->
                    <div class="lbp-integration-section">
                        <div class="lbp-integration-header">
                            <label class="lbp-toggle">
                                <input type="checkbox" id="lbp-gtm-enabled" <?php checked($integrations['gtm_enabled'] ?? false); ?>>
                                <span class="lbp-toggle-slider"></span>
                            </label>
                            <h4><?php _e('Google Tag Manager', 'landing-builder-pro'); ?></h4>
                        </div>
                        <div class="lbp-integration-fields" id="lbp-gtm-fields">
                            <div class="lbp-form-group">
                                <label for="lbp-gtm-id"><?php _e('Container ID', 'landing-builder-pro'); ?></label>
                                <input type="text" id="lbp-gtm-id" class="lbp-input" 
                                       value="<?php echo esc_attr($integrations['gtm_container_id'] ?? ''); ?>"
                                       placeholder="GTM-XXXXXXX">
                            </div>
                        </div>
                    </div>

                    <!-- Facebook Pixel -->
                    <div class="lbp-integration-section">
                        <div class="lbp-integration-header">
                            <label class="lbp-toggle">
                                <input type="checkbox" id="lbp-pixel-enabled" <?php checked($integrations['pixel_enabled'] ?? false); ?>>
                                <span class="lbp-toggle-slider"></span>
                            </label>
                            <h4><?php _e('Facebook Pixel', 'landing-builder-pro'); ?></h4>
                        </div>
                        <div class="lbp-integration-fields" id="lbp-pixel-fields">
                            <div class="lbp-form-group">
                                <label for="lbp-pixel-id"><?php _e('Pixel ID', 'landing-builder-pro'); ?></label>
                                <input type="text" id="lbp-pixel-id" class="lbp-input" 
                                       value="<?php echo esc_attr($integrations['pixel_id'] ?? ''); ?>"
                                       placeholder="XXXXXXXXXXXXXXXX">
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp -->
                    <div class="lbp-integration-section">
                        <div class="lbp-integration-header">
                            <label class="lbp-toggle">
                                <input type="checkbox" id="lbp-whatsapp-enabled" <?php checked($integrations['whatsapp_enabled'] ?? false); ?>>
                                <span class="lbp-toggle-slider"></span>
                            </label>
                            <h4><?php _e('WhatsApp', 'landing-builder-pro'); ?></h4>
                        </div>
                        <div class="lbp-integration-fields" id="lbp-whatsapp-fields">
                            <div class="lbp-form-group">
                                <label for="lbp-whatsapp-number"><?php _e('Número (con código país)', 'landing-builder-pro'); ?></label>
                                <input type="text" id="lbp-whatsapp-number" class="lbp-input" 
                                       value="<?php echo esc_attr($integrations['whatsapp_number'] ?? ''); ?>"
                                       placeholder="34600000000">
                            </div>
                            <div class="lbp-form-group">
                                <label for="lbp-whatsapp-message"><?php _e('Mensaje predeterminado', 'landing-builder-pro'); ?></label>
                                <textarea id="lbp-whatsapp-message" class="lbp-textarea" rows="2"><?php echo esc_textarea($integrations['whatsapp_message'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel derecho: Preview -->
        <div class="lbp-editor-preview">
            <div class="lbp-preview-controls">
                <button type="button" class="lbp-preview-device active" data-device="desktop" title="<?php esc_attr_e('Escritorio', 'landing-builder-pro'); ?>">
                    <span class="dashicons dashicons-desktop"></span>
                </button>
                <button type="button" class="lbp-preview-device" data-device="tablet" title="<?php esc_attr_e('Tablet', 'landing-builder-pro'); ?>">
                    <span class="dashicons dashicons-tablet"></span>
                </button>
                <button type="button" class="lbp-preview-device" data-device="mobile" title="<?php esc_attr_e('Móvil', 'landing-builder-pro'); ?>">
                    <span class="dashicons dashicons-smartphone"></span>
                </button>
                <button type="button" class="lbp-preview-refresh" id="lbp-refresh-preview" title="<?php esc_attr_e('Refrescar', 'landing-builder-pro'); ?>">
                    <span class="dashicons dashicons-update"></span>
                </button>
            </div>
            <div class="lbp-preview-frame-container" data-device="desktop">
                <iframe id="lbp-preview-iframe" src="<?php echo esc_url(admin_url('admin-ajax.php?action=lbp_get_preview&landing_id=' . $post_id)); ?>"></iframe>
            </div>
        </div>
    </div>

    <!-- Modal: Añadir Bloque -->
    <div class="lbp-modal" id="lbp-add-block-modal">
        <div class="lbp-modal-content">
            <div class="lbp-modal-header">
                <h3><?php _e('Añadir Bloque', 'landing-builder-pro'); ?></h3>
                <button type="button" class="lbp-modal-close">&times;</button>
            </div>
            <div class="lbp-modal-body">
                <div class="lbp-block-categories">
                    <button type="button" class="lbp-category-btn active" data-category="all"><?php _e('Todos', 'landing-builder-pro'); ?></button>
                    <button type="button" class="lbp-category-btn" data-category="header"><?php _e('Cabecera', 'landing-builder-pro'); ?></button>
                    <button type="button" class="lbp-category-btn" data-category="content"><?php _e('Contenido', 'landing-builder-pro'); ?></button>
                    <button type="button" class="lbp-category-btn" data-category="forms"><?php _e('Formularios', 'landing-builder-pro'); ?></button>
                    <button type="button" class="lbp-category-btn" data-category="social"><?php _e('Social', 'landing-builder-pro'); ?></button>
                    <button type="button" class="lbp-category-btn" data-category="cta"><?php _e('CTA', 'landing-builder-pro'); ?></button>
                    <button type="button" class="lbp-category-btn" data-category="footer"><?php _e('Pie', 'landing-builder-pro'); ?></button>
                </div>
                <div class="lbp-blocks-grid">
                    <?php foreach ($block_types as $type => $config): ?>
                    <div class="lbp-block-type-card" data-block-type="<?php echo esc_attr($type); ?>" data-category="<?php echo esc_attr($config['category']); ?>">
                        <span class="dashicons <?php echo esc_attr($config['icon']); ?>"></span>
                        <span class="lbp-block-type-name"><?php echo esc_html($config['name']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Bloque -->
    <div class="lbp-modal lbp-modal-large" id="lbp-edit-block-modal">
        <div class="lbp-modal-content">
            <div class="lbp-modal-header">
                <h3 id="lbp-edit-block-title"><?php _e('Editar Bloque', 'landing-builder-pro'); ?></h3>
                <button type="button" class="lbp-modal-close">&times;</button>
            </div>
            <div class="lbp-modal-body" id="lbp-edit-block-form">
                <!-- Formulario dinámico generado por JS -->
            </div>
            <div class="lbp-modal-footer">
                <button type="button" class="button" id="lbp-cancel-block-edit"><?php _e('Cancelar', 'landing-builder-pro'); ?></button>
                <button type="button" class="button button-primary" id="lbp-save-block-edit"><?php _e('Guardar Cambios', 'landing-builder-pro'); ?></button>
            </div>
        </div>
    </div>

    <!-- Datos ocultos para JS -->
    <script type="text/javascript">
        var lbpEditorData = {
            postId: <?php echo $post_id; ?>,
            blocks: <?php echo json_encode($blocks); ?>,
            seo: <?php echo json_encode($seo); ?>,
            integrations: <?php echo json_encode($integrations); ?>,
            blockTypes: <?php echo json_encode($block_types); ?>
        };
    </script>
</div>
