<?php
/**
 * Bloque: Hero
 */

if (!defined('ABSPATH')) {
    exit;
}

$bg_type = $settings['background_type'] ?? 'image';
$overlay_opacity = $settings['overlay_opacity'] ?? 50;
?>

<section class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-hero'); ?>" id="inicio">
    <?php if ($bg_type === 'video' && !empty($settings['background_video'])): ?>
    <div class="lbp-hero-video-container">
        <video class="lbp-hero-video" autoplay muted loop playsinline>
            <source src="<?php echo esc_url($settings['background_video']); ?>" type="video/mp4">
        </video>
    </div>
    <?php elseif ($bg_type === 'image' && !empty($settings['background_image'])): ?>
    <div class="lbp-hero-image" style="background-image: url('<?php echo esc_url($settings['background_image']); ?>')"></div>
    <?php elseif ($bg_type === 'color' && !empty($settings['background_color'])): ?>
    <div class="lbp-hero-color" style="background-color: <?php echo esc_attr($settings['background_color']); ?>"></div>
    <?php endif; ?>

    <div class="lbp-hero-overlay" style="opacity: <?php echo esc_attr($overlay_opacity / 100); ?>"></div>

    <div class="lbp-container">
        <div class="lbp-hero-content">
            <?php if (!empty($settings['badge_text'])): ?>
            <div class="lbp-hero-badge">
                <?php echo LBP_Renderer::icon($settings['badge_icon'] ?? 'fas fa-award'); ?>
                <span><?php LBP_Renderer::e($settings['badge_text']); ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($settings['title'])): ?>
            <h1 class="lbp-hero-title">
                <?php echo LBP_Renderer::highlight_title($settings['title'], $settings['title_highlight'] ?? ''); ?>
            </h1>
            <?php endif; ?>

            <?php if (!empty($settings['subtitle'])): ?>
            <p class="lbp-hero-subtitle"><?php LBP_Renderer::e($settings['subtitle']); ?></p>
            <?php endif; ?>

            <div class="lbp-hero-cta">
                <?php if (!empty($settings['cta_primary_text'])): ?>
                <a href="<?php echo esc_url($settings['cta_primary_url'] ?? '#'); ?>" class="lbp-btn lbp-btn-primary">
                    <?php if (!empty($settings['cta_primary_icon'])): ?>
                        <?php echo LBP_Renderer::icon($settings['cta_primary_icon']); ?>
                    <?php endif; ?>
                    <?php LBP_Renderer::e($settings['cta_primary_text']); ?>
                </a>
                <?php endif; ?>

                <?php if (!empty($settings['cta_secondary_text'])): ?>
                <a href="<?php echo esc_url($settings['cta_secondary_url'] ?? '#'); ?>" class="lbp-btn lbp-btn-secondary">
                    <?php if (!empty($settings['cta_secondary_icon'])): ?>
                        <?php echo LBP_Renderer::icon($settings['cta_secondary_icon']); ?>
                    <?php endif; ?>
                    <?php LBP_Renderer::e($settings['cta_secondary_text']); ?>
                </a>
                <?php endif; ?>
            </div>

            <?php if (!empty($settings['stats']) && is_array($settings['stats'])): ?>
            <div class="lbp-hero-stats">
                <?php foreach ($settings['stats'] as $stat): ?>
                <div class="lbp-stat" data-count="<?php echo esc_attr($stat['number'] ?? 0); ?>">
                    <span class="lbp-stat-number">0</span>
                    <?php if (!empty($stat['suffix'])): ?>
                    <span class="lbp-stat-suffix"><?php LBP_Renderer::e($stat['suffix']); ?></span>
                    <?php endif; ?>
                    <span class="lbp-stat-label"><?php LBP_Renderer::e($stat['label'] ?? ''); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($settings['show_scroll_indicator'])): ?>
        <div class="lbp-scroll-indicator">
            <div class="lbp-mouse">
                <div class="lbp-wheel"></div>
            </div>
            <span><?php _e('Scroll para descubrir', 'landing-builder-pro'); ?></span>
        </div>
        <?php endif; ?>
    </div>
</section>
