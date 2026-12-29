<?php
/**
 * Bloque: Coverage Map
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-coverage'); ?>">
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

        <div class="lbp-coverage-content">
            <!-- Map or Image -->
            <?php if (!empty($settings['map_image'])): ?>
            <div class="lbp-coverage-map">
                <img src="<?php echo esc_url($settings['map_image']); ?>" alt="<?php esc_attr_e('Zona de cobertura', 'landing-builder-pro'); ?>">
            </div>
            <?php elseif (!empty($settings['map_embed'])): ?>
            <div class="lbp-coverage-map lbp-map-embed">
                <?php echo $settings['map_embed']; ?>
            </div>
            <?php endif; ?>

            <!-- Zones List -->
            <?php if (!empty($settings['zones']) && is_array($settings['zones'])): ?>
            <div class="lbp-coverage-zones">
                <h3><?php LBP_Renderer::e($settings['zones_title'] ?? __('Zonas de servicio', 'landing-builder-pro')); ?></h3>
                <ul class="lbp-zones-list">
                    <?php foreach ($settings['zones'] as $zone): ?>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <?php LBP_Renderer::e($zone['name'] ?? ''); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <?php if (!empty($settings['cta_text'])): ?>
                <a href="<?php echo esc_url($settings['cta_url'] ?? '#contacto'); ?>" class="lbp-btn lbp-btn-primary">
                    <?php LBP_Renderer::e($settings['cta_text']); ?>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
