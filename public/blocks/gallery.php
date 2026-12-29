<?php
/**
 * Bloque: Gallery / Projects
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-gallery'); ?>" id="proyectos">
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

        <?php if (!empty($settings['show_filters']) && !empty($settings['categories'])): ?>
        <div class="lbp-gallery-filters">
            <button class="lbp-filter-btn active" data-filter="all"><?php _e('Todos', 'landing-builder-pro'); ?></button>
            <?php foreach ($settings['categories'] as $cat): ?>
            <button class="lbp-filter-btn" data-filter="<?php echo esc_attr($cat['slug'] ?? ''); ?>">
                <?php LBP_Renderer::e($cat['label'] ?? ''); ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($settings['projects']) && is_array($settings['projects'])): ?>
        <div class="lbp-masonry-gallery">
            <?php foreach ($settings['projects'] as $project): 
                $size_class = ($project['size'] ?? 'normal') === 'large' ? ' lbp-gallery-item-large' : '';
            ?>
            <div class="lbp-gallery-item<?php echo $size_class; ?>" data-category="<?php echo esc_attr($project['category'] ?? ''); ?>">
                <?php if (!empty($project['image'])): ?>
                <img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['title'] ?? ''); ?>" loading="lazy">
                <?php endif; ?>
                
                <div class="lbp-gallery-overlay">
                    <div class="lbp-gallery-info">
                        <?php if (!empty($project['title'])): ?>
                        <h4><?php LBP_Renderer::e($project['title']); ?></h4>
                        <?php endif; ?>
                        
                        <?php if (!empty($project['location'])): ?>
                        <p><?php LBP_Renderer::e($project['location']); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($project['tag'])): ?>
                        <span class="lbp-gallery-tag"><?php LBP_Renderer::e($project['tag']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
