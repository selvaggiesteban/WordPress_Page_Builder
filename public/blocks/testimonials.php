<?php
/**
 * Bloque: Testimonials
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-testimonials'); ?>">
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

        <?php if (!empty($settings['testimonials']) && is_array($settings['testimonials'])): ?>
        <div class="lbp-testimonials-slider" 
             data-auto-slide="<?php echo !empty($settings['auto_slide']) ? 'true' : 'false'; ?>"
             data-interval="<?php echo esc_attr($settings['slide_interval'] ?? 5000); ?>">
            <?php foreach ($settings['testimonials'] as $testimonial): ?>
            <div class="lbp-testimonial-card">
                <?php if (!empty($testimonial['rating'])): ?>
                <div class="lbp-testimonial-rating">
                    <?php echo LBP_Renderer::stars(intval($testimonial['rating'])); ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($testimonial['text'])): ?>
                <p class="lbp-testimonial-text">"<?php LBP_Renderer::e($testimonial['text']); ?>"</p>
                <?php endif; ?>

                <div class="lbp-testimonial-author">
                    <div class="lbp-author-avatar">
                        <?php if (!empty($testimonial['avatar'])): ?>
                        <img src="<?php echo esc_url($testimonial['avatar']); ?>" alt="<?php echo esc_attr($testimonial['author'] ?? ''); ?>">
                        <?php else: ?>
                        <i class="fas fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div class="lbp-author-info">
                        <?php if (!empty($testimonial['author'])): ?>
                        <span class="lbp-author-name"><?php LBP_Renderer::e($testimonial['author']); ?></span>
                        <?php endif; ?>
                        
                        <?php if (!empty($testimonial['location'])): ?>
                        <span class="lbp-author-location"><?php LBP_Renderer::e($testimonial['location']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
