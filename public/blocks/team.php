<?php
/**
 * Bloque: Team
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-team'); ?>">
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

        <?php if (!empty($settings['members']) && is_array($settings['members'])): ?>
        <div class="lbp-team-grid">
            <?php foreach ($settings['members'] as $member): ?>
            <div class="lbp-team-card">
                <div class="lbp-team-photo">
                    <?php if (!empty($member['photo'])): ?>
                    <img src="<?php echo esc_url($member['photo']); ?>" alt="<?php echo esc_attr($member['name'] ?? ''); ?>">
                    <?php else: ?>
                    <div class="lbp-team-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="lbp-team-info">
                    <?php if (!empty($member['name'])): ?>
                    <h4><?php LBP_Renderer::e($member['name']); ?></h4>
                    <?php endif; ?>

                    <?php if (!empty($member['position'])): ?>
                    <span class="lbp-team-position"><?php LBP_Renderer::e($member['position']); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($member['description'])): ?>
                    <p><?php LBP_Renderer::e($member['description']); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($member['experience'])): ?>
                    <span class="lbp-team-experience"><?php LBP_Renderer::e($member['experience']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
