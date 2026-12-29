<?php
/**
 * Bloque: Services
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-services'); ?>" id="servicios">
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

        <?php if (!empty($settings['services']) && is_array($settings['services'])): ?>
        <div class="lbp-services-grid">
            <?php foreach ($settings['services'] as $service): 
                $is_featured = !empty($service['is_featured']);
            ?>
            <div class="lbp-service-card<?php echo $is_featured ? ' lbp-service-featured' : ''; ?>">
                <?php if ($is_featured && !empty($service['badge_text'])): ?>
                <div class="lbp-service-badge"><?php LBP_Renderer::e($service['badge_text']); ?></div>
                <?php endif; ?>

                <?php if (!empty($service['icon'])): ?>
                <div class="lbp-service-icon">
                    <?php echo LBP_Renderer::icon($service['icon']); ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($service['title'])): ?>
                <h3><?php LBP_Renderer::e($service['title']); ?></h3>
                <?php endif; ?>

                <?php if (!empty($service['description'])): ?>
                <p><?php LBP_Renderer::e($service['description']); ?></p>
                <?php endif; ?>

                <?php if (!empty($service['features']) && is_array($service['features'])): ?>
                <ul class="lbp-service-features">
                    <?php foreach ($service['features'] as $feature): ?>
                    <li>
                        <i class="fas fa-check"></i>
                        <?php LBP_Renderer::e($feature['text'] ?? ''); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>

                <?php if (!empty($service['cta_text'])): ?>
                <a href="<?php echo esc_url($service['cta_url'] ?? '#'); ?>" class="lbp-service-link">
                    <?php LBP_Renderer::e($service['cta_text']); ?>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
