<?php
/**
 * Vista: Nueva Landing
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap lbp-new-landing">
    <h1><?php _e('Crear Nueva Landing Page', 'landing-builder-pro'); ?></h1>
    
    <div class="lbp-new-options">
        <div class="lbp-option-card">
            <div class="lbp-option-icon">
                <span class="dashicons dashicons-welcome-write-blog"></span>
            </div>
            <h3><?php _e('Empezar desde cero', 'landing-builder-pro'); ?></h3>
            <p><?php _e('Crea una landing page en blanco y añade tus propios bloques.', 'landing-builder-pro'); ?></p>
            <form method="post" action="" id="lbp-new-blank-form">
                <?php wp_nonce_field('lbp_create_landing', 'lbp_nonce'); ?>
                <input type="text" name="landing_title" class="lbp-input" placeholder="<?php esc_attr_e('Nombre de la landing...', 'landing-builder-pro'); ?>" required>
                <button type="submit" class="button button-primary"><?php _e('Crear Landing', 'landing-builder-pro'); ?></button>
            </form>
        </div>

        <div class="lbp-option-card lbp-option-featured">
            <div class="lbp-option-badge"><?php _e('Recomendado', 'landing-builder-pro'); ?></div>
            <div class="lbp-option-icon">
                <span class="dashicons dashicons-layout"></span>
            </div>
            <h3><?php _e('Usar una plantilla', 'landing-builder-pro'); ?></h3>
            <p><?php _e('Comienza con una plantilla profesional prediseñada y personalízala.', 'landing-builder-pro'); ?></p>
            <a href="<?php echo admin_url('admin.php?page=lbp-templates'); ?>" class="button button-primary">
                <?php _e('Ver Plantillas', 'landing-builder-pro'); ?>
            </a>
        </div>
    </div>
</div>

<?php
// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lbp_nonce'])) {
    if (wp_verify_nonce($_POST['lbp_nonce'], 'lbp_create_landing')) {
        $title = sanitize_text_field($_POST['landing_title']);
        
        $post_id = wp_insert_post([
            'post_title'  => $title,
            'post_type'   => 'lbp_landing',
            'post_status' => 'draft',
        ]);

        if ($post_id && !is_wp_error($post_id)) {
            wp_redirect(admin_url('admin.php?page=lbp-editor&landing_id=' . $post_id));
            exit;
        }
    }
}
?>
