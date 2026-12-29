<?php
/**
 * Bloque: Process / Timeline
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-process'); ?>">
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

        <?php if (!empty($settings['steps']) && is_array($settings['steps'])): ?>
        <div class="lbp-timeline">
            <?php foreach ($settings['steps'] as $index => $step): ?>
            <div class="lbp-timeline-item" data-step="<?php echo $index + 1; ?>">
                <div class="lbp-timeline-icon">
                    <?php echo LBP_Renderer::icon($step['icon'] ?? 'fas fa-check'); ?>
                </div>
                <div class="lbp-timeline-content">
                    <?php if (!empty($step['title'])): ?>
                    <h3><?php LBP_Renderer::e($step['title']); ?></h3>
                    <?php endif; ?>

                    <?php if (!empty($step['description'])): ?>
                    <p><?php LBP_Renderer::e($step['description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
