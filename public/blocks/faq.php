<?php
/**
 * Bloque: FAQ
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-faq'); ?>">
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
        </div>

        <?php if (!empty($settings['faqs']) && is_array($settings['faqs'])): ?>
        <div class="lbp-accordion">
            <?php foreach ($settings['faqs'] as $index => $faq): ?>
            <div class="lbp-accordion-item<?php echo $index === 0 && !empty($settings['open_first']) ? ' active' : ''; ?>">
                <button class="lbp-accordion-header" type="button">
                    <span><?php LBP_Renderer::e($faq['question'] ?? ''); ?></span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="lbp-accordion-content">
                    <p><?php echo nl2br(esc_html($faq['answer'] ?? '')); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($settings['cta_text'])): ?>
        <div class="lbp-faq-cta">
            <p><?php LBP_Renderer::e($settings['cta_intro'] ?? __('¿Tienes más preguntas?', 'landing-builder-pro')); ?></p>
            <a href="<?php echo esc_url($settings['cta_url'] ?? '#contacto'); ?>" class="lbp-btn lbp-btn-primary">
                <?php LBP_Renderer::e($settings['cta_text']); ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>
