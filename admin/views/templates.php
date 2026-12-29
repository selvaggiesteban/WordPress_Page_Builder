<?php
/**
 * Vista: Plantillas
 */

if (!defined('ABSPATH')) {
    exit;
}

// Plantillas disponibles
$templates = [
    'reformas-integrales' => [
        'name'        => __('Reformas Integrales', 'landing-builder-pro'),
        'description' => __('Plantilla completa para empresas de reformas y construcción. Incluye calculadora de presupuesto, galería de proyectos y testimonios.', 'landing-builder-pro'),
        'preview'     => LBP_PLUGIN_URL . 'templates/reformas-integrales/preview.jpg',
        'category'    => 'business',
        'blocks'      => ['hero', 'why_us', 'process', 'gallery', 'services', 'calculator', 'testimonials', 'cta', 'footer'],
    ],
];

// Verificar si hay más plantillas en el directorio
$templates_dir = LBP_PLUGIN_DIR . 'templates/';
if (is_dir($templates_dir)) {
    $dirs = glob($templates_dir . '*', GLOB_ONLYDIR);
    foreach ($dirs as $dir) {
        $template_id = basename($dir);
        $config_file = $dir . '/config.json';
        if (file_exists($config_file) && !isset($templates[$template_id])) {
            $config = json_decode(file_get_contents($config_file), true);
            if ($config) {
                $templates[$template_id] = [
                    'name'        => $config['name'] ?? $template_id,
                    'description' => $config['description'] ?? '',
                    'preview'     => file_exists($dir . '/preview.jpg') ? LBP_PLUGIN_URL . 'templates/' . $template_id . '/preview.jpg' : '',
                    'category'    => $config['category'] ?? 'general',
                    'blocks'      => $config['blocks'] ?? [],
                ];
            }
        }
    }
}
?>

<div class="wrap lbp-templates">
    <div class="lbp-header">
        <h1>
            <span class="dashicons dashicons-layout"></span>
            <?php _e('Plantillas', 'landing-builder-pro'); ?>
        </h1>
        <p class="description"><?php _e('Elige una plantilla para comenzar tu landing page', 'landing-builder-pro'); ?></p>
    </div>

    <div class="lbp-templates-grid">
        <?php foreach ($templates as $template_id => $template): ?>
        <div class="lbp-template-card" data-template-id="<?php echo esc_attr($template_id); ?>">
            <div class="lbp-template-preview">
                <?php if (!empty($template['preview'])): ?>
                <img src="<?php echo esc_url($template['preview']); ?>" alt="<?php echo esc_attr($template['name']); ?>">
                <?php else: ?>
                <div class="lbp-template-placeholder">
                    <span class="dashicons dashicons-format-image"></span>
                </div>
                <?php endif; ?>
            </div>
            <div class="lbp-template-info">
                <h3><?php echo esc_html($template['name']); ?></h3>
                <p><?php echo esc_html($template['description']); ?></p>
                <div class="lbp-template-meta">
                    <span class="lbp-template-blocks">
                        <span class="dashicons dashicons-screenoptions"></span>
                        <?php echo count($template['blocks']); ?> <?php _e('bloques', 'landing-builder-pro'); ?>
                    </span>
                </div>
            </div>
            <div class="lbp-template-actions">
                <button type="button" class="button button-primary lbp-use-template" data-template="<?php echo esc_attr($template_id); ?>">
                    <?php _e('Usar Plantilla', 'landing-builder-pro'); ?>
                </button>
                <button type="button" class="button lbp-preview-template" data-template="<?php echo esc_attr($template_id); ?>">
                    <?php _e('Vista Previa', 'landing-builder-pro'); ?>
                </button>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($templates)): ?>
        <div class="lbp-empty-state">
            <span class="dashicons dashicons-layout"></span>
            <p><?php _e('No hay plantillas disponibles.', 'landing-builder-pro'); ?></p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal: Crear desde plantilla -->
    <div class="lbp-modal" id="lbp-template-modal">
        <div class="lbp-modal-content">
            <div class="lbp-modal-header">
                <h3><?php _e('Crear Landing desde Plantilla', 'landing-builder-pro'); ?></h3>
                <button type="button" class="lbp-modal-close">&times;</button>
            </div>
            <div class="lbp-modal-body">
                <input type="hidden" id="lbp-selected-template" value="">
                <div class="lbp-form-group">
                    <label for="lbp-new-landing-title"><?php _e('Nombre de la Landing', 'landing-builder-pro'); ?></label>
                    <input type="text" id="lbp-new-landing-title" class="lbp-input" placeholder="<?php esc_attr_e('Mi nueva landing...', 'landing-builder-pro'); ?>">
                </div>
            </div>
            <div class="lbp-modal-footer">
                <button type="button" class="button" id="lbp-cancel-template"><?php _e('Cancelar', 'landing-builder-pro'); ?></button>
                <button type="button" class="button button-primary" id="lbp-create-from-template"><?php _e('Crear Landing', 'landing-builder-pro'); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Usar plantilla
    $('.lbp-use-template').on('click', function() {
        var templateId = $(this).data('template');
        $('#lbp-selected-template').val(templateId);
        $('#lbp-template-modal').addClass('active');
    });

    // Cerrar modal
    $('.lbp-modal-close, #lbp-cancel-template').on('click', function() {
        $('#lbp-template-modal').removeClass('active');
    });

    // Crear desde plantilla
    $('#lbp-create-from-template').on('click', function() {
        var templateId = $('#lbp-selected-template').val();
        var title = $('#lbp-new-landing-title').val() || '<?php echo esc_js(__('Nueva Landing', 'landing-builder-pro')); ?>';

        $(this).prop('disabled', true).text('<?php echo esc_js(__('Creando...', 'landing-builder-pro')); ?>');

        $.ajax({
            url: lbpAdmin.ajaxUrl,
            method: 'POST',
            data: {
                action: 'lbp_import_template',
                nonce: lbpAdmin.nonce,
                template_id: templateId,
                title: title
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = response.data.edit_url;
                } else {
                    alert(response.data.message);
                    $('#lbp-create-from-template').prop('disabled', false).text('<?php echo esc_js(__('Crear Landing', 'landing-builder-pro')); ?>');
                }
            },
            error: function() {
                alert('<?php echo esc_js(__('Error de conexión', 'landing-builder-pro')); ?>');
                $('#lbp-create-from-template').prop('disabled', false).text('<?php echo esc_js(__('Crear Landing', 'landing-builder-pro')); ?>');
            }
        });
    });
});
</script>
