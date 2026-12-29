<?php
/**
 * Bloque: CTA
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-cta'); ?>">
    <div class="lbp-container">
        <div class="lbp-cta-content">
            <?php if (!empty($settings['title'])): ?>
            <h2><?php LBP_Renderer::e($settings['title']); ?></h2>
            <?php endif; ?>

            <?php if (!empty($settings['subtitle'])): ?>
            <p><?php LBP_Renderer::e($settings['subtitle']); ?></p>
            <?php endif; ?>

            <div class="lbp-cta-buttons">
                <?php if (!empty($settings['cta_primary_text'])): ?>
                <a href="<?php echo esc_url($settings['cta_primary_url'] ?? '#'); ?>" class="lbp-btn lbp-btn-primary lbp-btn-lg">
                    <?php if (!empty($settings['cta_primary_icon'])): ?>
                        <?php echo LBP_Renderer::icon($settings['cta_primary_icon']); ?>
                    <?php endif; ?>
                    <?php LBP_Renderer::e($settings['cta_primary_text']); ?>
                </a>
                <?php endif; ?>

                <?php if (!empty($settings['cta_secondary_text'])): ?>
                <a href="<?php echo esc_url($settings['cta_secondary_url'] ?? '#'); ?>" class="lbp-btn lbp-btn-outline lbp-btn-lg">
                    <?php if (!empty($settings['cta_secondary_icon'])): ?>
                        <?php echo LBP_Renderer::icon($settings['cta_secondary_icon']); ?>
                    <?php endif; ?>
                    <?php LBP_Renderer::e($settings['cta_secondary_text']); ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
