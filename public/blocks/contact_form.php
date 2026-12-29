<?php
/**
 * Bloque: Contact Form
 */

if (!defined('ABSPATH')) {
    exit;
}

$form_id = 'lbp-contact-' . $block_id;
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-contact'); ?>" id="contacto">
    <div class="lbp-container">
        <div class="lbp-contact-layout">
            <!-- Info Column -->
            <div class="lbp-contact-info">
                <?php if (!empty($settings['title'])): ?>
                <h2><?php echo LBP_Renderer::highlight_title($settings['title'], $settings['title_highlight'] ?? ''); ?></h2>
                <?php endif; ?>

                <?php if (!empty($settings['subtitle'])): ?>
                <p class="lbp-contact-intro"><?php LBP_Renderer::e($settings['subtitle']); ?></p>
                <?php endif; ?>

                <div class="lbp-contact-details">
                    <?php if (!empty($settings['phone'])): ?>
                    <div class="lbp-contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong><?php _e('Teléfono', 'landing-builder-pro'); ?></strong>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $settings['phone'])); ?>">
                                <?php LBP_Renderer::e($settings['phone']); ?>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($settings['email'])): ?>
                    <div class="lbp-contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong><?php _e('Email', 'landing-builder-pro'); ?></strong>
                            <a href="mailto:<?php echo esc_attr($settings['email']); ?>">
                                <?php LBP_Renderer::e($settings['email']); ?>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($settings['address'])): ?>
                    <div class="lbp-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong><?php _e('Dirección', 'landing-builder-pro'); ?></strong>
                            <span><?php LBP_Renderer::e($settings['address']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($settings['hours'])): ?>
                    <div class="lbp-contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong><?php _e('Horario', 'landing-builder-pro'); ?></strong>
                            <span><?php LBP_Renderer::e($settings['hours']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Form Column -->
            <div class="lbp-contact-form-wrapper">
                <form id="<?php echo esc_attr($form_id); ?>" class="lbp-contact-form" data-landing-id="<?php echo esc_attr($post_id); ?>">
                    <input type="hidden" name="landing_id" value="<?php echo esc_attr($post_id); ?>">
                    <input type="hidden" name="form_type" value="contact">

                    <div class="lbp-form-row">
                        <div class="lbp-form-group">
                            <label for="<?php echo esc_attr($form_id); ?>-name"><?php _e('Nombre', 'landing-builder-pro'); ?></label>
                            <input type="text" id="<?php echo esc_attr($form_id); ?>-name" name="name" class="lbp-input" required>
                        </div>
                        <div class="lbp-form-group">
                            <label for="<?php echo esc_attr($form_id); ?>-phone"><?php _e('Teléfono', 'landing-builder-pro'); ?></label>
                            <input type="tel" id="<?php echo esc_attr($form_id); ?>-phone" name="phone" class="lbp-input" required>
                        </div>
                    </div>

                    <div class="lbp-form-group">
                        <label for="<?php echo esc_attr($form_id); ?>-email"><?php _e('Email', 'landing-builder-pro'); ?></label>
                        <input type="email" id="<?php echo esc_attr($form_id); ?>-email" name="email" class="lbp-input" required>
                    </div>

                    <div class="lbp-form-group">
                        <label for="<?php echo esc_attr($form_id); ?>-message"><?php _e('Mensaje', 'landing-builder-pro'); ?></label>
                        <textarea id="<?php echo esc_attr($form_id); ?>-message" name="message" class="lbp-textarea" rows="4"></textarea>
                    </div>

                    <div class="lbp-form-group lbp-checkbox-group">
                        <label>
                            <input type="checkbox" name="privacy" required>
                            <?php printf(__('Acepto la %spolítica de privacidad%s', 'landing-builder-pro'), '<a href="' . esc_url($settings['privacy_url'] ?? '#') . '" target="_blank">', '</a>'); ?>
                        </label>
                    </div>

                    <button type="submit" class="lbp-btn lbp-btn-primary lbp-btn-block">
                        <i class="fas fa-paper-plane"></i>
                        <?php LBP_Renderer::e($settings['submit_text'] ?? __('Enviar Mensaje', 'landing-builder-pro')); ?>
                    </button>
                </form>

                <!-- Success Message -->
                <div class="lbp-form-success" style="display: none;">
                    <div class="lbp-success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3><?php LBP_Renderer::e($settings['success_title'] ?? __('¡Mensaje enviado!', 'landing-builder-pro')); ?></h3>
                    <p><?php LBP_Renderer::e($settings['success_message'] ?? __('Te responderemos lo antes posible.', 'landing-builder-pro')); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
