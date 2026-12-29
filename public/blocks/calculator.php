<?php
/**
 * Bloque: Calculator / Presupuesto
 */

if (!defined('ABSPATH')) {
    exit;
}

$form_id = 'lbp-calculator-' . $block_id;
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-calculator'); ?>" id="presupuesto">
    <div class="lbp-container">
        <div class="lbp-section-header">
            <?php if (!empty($settings['section_tag'])): ?>
            <span class="lbp-section-tag"><?php LBP_Renderer::e($settings['section_tag']); ?></span>
            <?php endif; ?>

            <?php if (!empty($settings['title'])): ?>
            <h2 class="lbp-section-title">
                <?php echo LBP_Renderer::highlight_title($settings['title'], $settings['title_highlight'] ?? ''); ?>
            </h2>
            <?php endif; ?>

            <?php if (!empty($settings['subtitle'])): ?>
            <p class="lbp-section-subtitle"><?php LBP_Renderer::e($settings['subtitle']); ?></p>
            <?php endif; ?>
        </div>

        <div class="lbp-calculator-wrapper">
            <form id="<?php echo esc_attr($form_id); ?>" class="lbp-calculator-form" data-landing-id="<?php echo esc_attr($post_id); ?>">
                <input type="hidden" name="landing_id" value="<?php echo esc_attr($post_id); ?>">
                <input type="hidden" name="form_type" value="calculator">

                <!-- Progress Bar -->
                <div class="lbp-progress-bar">
                    <div class="lbp-progress-fill" style="width: 33%"></div>
                </div>

                <!-- Step 1: Tipo de Reforma -->
                <div class="lbp-calculator-step active" data-step="1">
                    <h3><?php LBP_Renderer::e($settings['step1_title'] ?? __('¿Qué tipo de reforma necesitas?', 'landing-builder-pro')); ?></h3>

                    <div class="lbp-option-grid">
                        <?php 
                        $reform_types = $settings['reform_types'] ?? [
                            ['value' => 'integral', 'label' => 'Reforma Integral', 'icon' => 'fas fa-home'],
                            ['value' => 'cocina', 'label' => 'Cocina', 'icon' => 'fas fa-utensils'],
                            ['value' => 'bano', 'label' => 'Baño', 'icon' => 'fas fa-bath'],
                            ['value' => 'salon', 'label' => 'Salón', 'icon' => 'fas fa-couch'],
                        ];
                        foreach ($reform_types as $type): ?>
                        <label class="lbp-option-card">
                            <input type="radio" name="reform_type" value="<?php echo esc_attr($type['value'] ?? ''); ?>">
                            <span class="lbp-option-content">
                                <?php echo LBP_Renderer::icon($type['icon'] ?? 'fas fa-check'); ?>
                                <span><?php LBP_Renderer::e($type['label'] ?? ''); ?></span>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Step 2: Metros Cuadrados -->
                <div class="lbp-calculator-step" data-step="2">
                    <h3><?php LBP_Renderer::e($settings['step2_title'] ?? __('¿Cuántos metros cuadrados?', 'landing-builder-pro')); ?></h3>

                    <div class="lbp-size-selector">
                        <input type="range" name="size" id="size-range-<?php echo esc_attr($block_id); ?>" min="20" max="200" value="80" class="lbp-range-slider">
                        <div class="lbp-size-display">
                            <span class="lbp-size-value">80</span> m²
                        </div>
                    </div>

                    <h4><?php _e('Calidad de acabados', 'landing-builder-pro'); ?></h4>
                    <div class="lbp-quality-options">
                        <?php 
                        $quality_options = $settings['quality_options'] ?? [
                            ['value' => 'standard', 'label' => 'Estándar', 'price_modifier' => '1'],
                            ['value' => 'premium', 'label' => 'Premium', 'price_modifier' => '1.5'],
                            ['value' => 'luxury', 'label' => 'Lujo', 'price_modifier' => '2'],
                        ];
                        foreach ($quality_options as $quality): ?>
                        <label class="lbp-quality-card">
                            <input type="radio" name="quality" value="<?php echo esc_attr($quality['value'] ?? ''); ?>">
                            <span><?php LBP_Renderer::e($quality['label'] ?? ''); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Step 3: Datos de Contacto -->
                <div class="lbp-calculator-step" data-step="3">
                    <h3><?php LBP_Renderer::e($settings['step3_title'] ?? __('Recibe tu presupuesto personalizado', 'landing-builder-pro')); ?></h3>

                    <div class="lbp-estimate-preview">
                        <div class="lbp-estimate-label"><?php _e('Presupuesto estimado', 'landing-builder-pro'); ?></div>
                        <div class="lbp-estimate-range">
                            <span class="lbp-estimate-min">€0</span> - <span class="lbp-estimate-max">€0</span>
                        </div>
                    </div>

                    <div class="lbp-contact-fields">
                        <div class="lbp-form-group">
                            <input type="text" name="name" class="lbp-input" placeholder="<?php esc_attr_e('Nombre completo', 'landing-builder-pro'); ?>" required>
                        </div>
                        <div class="lbp-form-row">
                            <div class="lbp-form-group">
                                <input type="tel" name="phone" class="lbp-input" placeholder="<?php esc_attr_e('Teléfono', 'landing-builder-pro'); ?>" required>
                            </div>
                            <div class="lbp-form-group">
                                <input type="email" name="email" class="lbp-input" placeholder="<?php esc_attr_e('Email', 'landing-builder-pro'); ?>" required>
                            </div>
                        </div>
                        <div class="lbp-form-group">
                            <select name="zone" class="lbp-select">
                                <option value=""><?php _e('Selecciona tu zona', 'landing-builder-pro'); ?></option>
                                <?php 
                                $zones = $settings['zones'] ?? [];
                                foreach ($zones as $zone): ?>
                                <option value="<?php echo esc_attr($zone['value'] ?? ''); ?>"><?php LBP_Renderer::e($zone['label'] ?? ''); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="lbp-form-group lbp-checkbox-group">
                        <label>
                            <input type="checkbox" name="privacy" required>
                            <?php printf(__('Acepto la %spolítica de privacidad%s', 'landing-builder-pro'), '<a href="' . esc_url($settings['privacy_url'] ?? '#') . '" target="_blank">', '</a>'); ?>
                        </label>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="lbp-calculator-nav">
                    <button type="button" class="lbp-btn lbp-btn-secondary lbp-prev-step" style="display: none;">
                        <i class="fas fa-arrow-left"></i>
                        <?php _e('Anterior', 'landing-builder-pro'); ?>
                    </button>
                    <button type="button" class="lbp-btn lbp-btn-primary lbp-next-step">
                        <?php _e('Siguiente', 'landing-builder-pro'); ?>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="lbp-btn lbp-btn-primary lbp-submit-step" style="display: none;">
                        <i class="fas fa-paper-plane"></i>
                        <?php _e('Solicitar Presupuesto', 'landing-builder-pro'); ?>
                    </button>
                </div>
            </form>

            <!-- Success Message -->
            <div class="lbp-calculator-success" style="display: none;">
                <div class="lbp-success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3><?php LBP_Renderer::e($settings['success_title'] ?? __('¡Solicitud enviada!', 'landing-builder-pro')); ?></h3>
                <p><?php LBP_Renderer::e($settings['success_message'] ?? __('Te contactaremos en las próximas 24 horas con tu presupuesto personalizado.', 'landing-builder-pro')); ?></p>
            </div>
        </div>
    </div>
</section>
