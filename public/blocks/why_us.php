<?php
/**
 * Bloque: Why Us / Características
 */

if (!defined('ABSPATH')) {
    exit;
}

$columns = $settings['columns'] ?? '3';
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-why-us'); ?>" id="nosotros">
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

        <?php if (!empty($settings['features']) && is_array($settings['features'])): ?>
        <div class="lbp-features-grid lbp-grid-<?php echo esc_attr($columns); ?>">
            <?php foreach ($settings['features'] as $index => $feature): ?>
            <div class="lbp-feature-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <?php if (!empty($feature['icon'])): ?>
                <div class="lbp-feature-icon">
                    <?php echo LBP_Renderer::icon($feature['icon']); ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($feature['title'])): ?>
                <h3><?php LBP_Renderer::e($feature['title']); ?></h3>
                <?php endif; ?>

                <?php if (!empty($feature['description'])): ?>
                <p><?php LBP_Renderer::e($feature['description']); ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
