<?php
/**
 * Vista: Licencia
 */

if (!defined('ABSPATH')) {
    exit;
}

$license = LBP_License::get_license();
?>

<div class="wrap lbp-license">
    <h1>
        <span class="dashicons dashicons-admin-network"></span>
        <?php _e('Licencia', 'landing-builder-pro'); ?>
    </h1>

    <div class="lbp-license-card">
        <div class="lbp-license-status">
            <?php echo LBP_License::get_status_html(); ?>
        </div>

        <?php if (empty($license['key'])): ?>
        <div class="lbp-license-form">
            <p><?php _e('Introduce tu clave de licencia para activar todas las funciones del plugin y recibir actualizaciones.', 'landing-builder-pro'); ?></p>
            
            <div class="lbp-form-group">
                <label for="lbp-license-key"><?php _e('Clave de licencia', 'landing-builder-pro'); ?></label>
                <input type="text" id="lbp-license-key" class="lbp-input lbp-input-large" placeholder="XXXX-XXXX-XXXX-XXXX">
            </div>

            <button type="button" class="button button-primary button-hero" id="lbp-activate-license">
                <?php _e('Activar Licencia', 'landing-builder-pro'); ?>
            </button>

            <div class="lbp-license-message" id="lbp-license-message"></div>
        </div>
        <?php else: ?>
        <div class="lbp-license-info">
            <table class="lbp-info-table">
                <tr>
                    <td><strong><?php _e('Clave', 'landing-builder-pro'); ?></strong></td>
                    <td><code><?php echo esc_html(substr($license['key'], 0, 8) . '••••••••'); ?></code></td>
                </tr>
                <?php if (!empty($license['email'])): ?>
                <tr>
                    <td><strong><?php _e('Email', 'landing-builder-pro'); ?></strong></td>
                    <td><?php echo esc_html($license['email']); ?></td>
                </tr>
                <?php endif; ?>
                <?php if (!empty($license['expires_at'])): ?>
                <tr>
                    <td><strong><?php _e('Expira', 'landing-builder-pro'); ?></strong></td>
                    <td><?php echo date_i18n(get_option('date_format'), strtotime($license['expires_at'])); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td><strong><?php _e('Última verificación', 'landing-builder-pro'); ?></strong></td>
                    <td><?php echo !empty($license['last_check']) ? date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $license['last_check']) : '—'; ?></td>
                </tr>
            </table>

            <div class="lbp-license-actions">
                <button type="button" class="button" id="lbp-revalidate-license">
                    <?php _e('Verificar Licencia', 'landing-builder-pro'); ?>
                </button>
                <button type="button" class="button" id="lbp-deactivate-license">
                    <?php _e('Desactivar', 'landing-builder-pro'); ?>
                </button>
            </div>

            <div class="lbp-license-message" id="lbp-license-message"></div>
        </div>
        <?php endif; ?>
    </div>

    <div class="lbp-license-help">
        <h3><?php _e('¿No tienes licencia?', 'landing-builder-pro'); ?></h3>
        <p><?php _e('Adquiere tu licencia para desbloquear todas las funciones y recibir soporte y actualizaciones.', 'landing-builder-pro'); ?></p>
        <a href="https://your-website.com/landing-builder-pro" class="button button-secondary" target="_blank">
            <?php _e('Comprar Licencia', 'landing-builder-pro'); ?>
        </a>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Activar licencia
    $('#lbp-activate-license').on('click', function() {
        var key = $('#lbp-license-key').val().trim();
        var $btn = $(this);
        var $msg = $('#lbp-license-message');

        if (!key) {
            $msg.html('<span class="lbp-error"><?php echo esc_js(__('Por favor, introduce una clave de licencia.', 'landing-builder-pro')); ?></span>');
            return;
        }

        $btn.prop('disabled', true).text('<?php echo esc_js(__('Activando...', 'landing-builder-pro')); ?>');
        $msg.html('');

        $.ajax({
            url: lbpAdmin.ajaxUrl,
            method: 'POST',
            data: {
                action: 'lbp_activate_license',
                nonce: lbpAdmin.nonce,
                license_key: key
            },
            success: function(response) {
                if (response.success) {
                    $msg.html('<span class="lbp-success">' + response.data.message + '</span>');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    $msg.html('<span class="lbp-error">' + response.data.message + '</span>');
                    $btn.prop('disabled', false).text('<?php echo esc_js(__('Activar Licencia', 'landing-builder-pro')); ?>');
                }
            },
            error: function() {
                $msg.html('<span class="lbp-error"><?php echo esc_js(__('Error de conexión', 'landing-builder-pro')); ?></span>');
                $btn.prop('disabled', false).text('<?php echo esc_js(__('Activar Licencia', 'landing-builder-pro')); ?>');
            }
        });
    });

    // Desactivar licencia
    $('#lbp-deactivate-license').on('click', function() {
        if (!confirm('<?php echo esc_js(__('¿Seguro que quieres desactivar la licencia?', 'landing-builder-pro')); ?>')) {
            return;
        }

        $.ajax({
            url: lbpAdmin.ajaxUrl,
            method: 'POST',
            data: {
                action: 'lbp_deactivate_license',
                nonce: lbpAdmin.nonce
            },
            success: function() {
                location.reload();
            }
        });
    });
});
</script>
