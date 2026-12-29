<?php
/**
 * Bloque: Footer
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<footer class="<?php echo LBP_Renderer::section_classes($block_id, 'lbp-footer'); ?>">
    <div class="lbp-container">
        <div class="lbp-footer-grid">
            <!-- Company Info -->
            <div class="lbp-footer-column lbp-footer-about">
                <?php if (!empty($settings['logo'])): ?>
                <img src="<?php echo esc_url($settings['logo']); ?>" alt="<?php echo esc_attr($settings['company_name'] ?? ''); ?>" class="lbp-footer-logo">
                <?php elseif (!empty($settings['company_name'])): ?>
                <h3 class="lbp-footer-title"><?php LBP_Renderer::e($settings['company_name']); ?></h3>
                <?php endif; ?>

                <?php if (!empty($settings['description'])): ?>
                <p><?php LBP_Renderer::e($settings['description']); ?></p>
                <?php endif; ?>

                <?php if (!empty($settings['social_links']) && is_array($settings['social_links'])): ?>
                <div class="lbp-social-links">
                    <?php foreach ($settings['social_links'] as $social): ?>
                    <a href="<?php echo esc_url($social['url'] ?? '#'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($social['platform'] ?? ''); ?>">
                        <?php echo LBP_Renderer::icon($social['icon'] ?? 'fab fa-link'); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Quick Links -->
            <?php if (!empty($settings['quick_links']) && is_array($settings['quick_links'])): ?>
            <div class="lbp-footer-column">
                <h4><?php LBP_Renderer::e($settings['quick_links_title'] ?? __('Enlaces Rápidos', 'landing-builder-pro')); ?></h4>
                <ul class="lbp-footer-links">
                    <?php foreach ($settings['quick_links'] as $link): ?>
                    <li>
                        <a href="<?php echo esc_url($link['url'] ?? '#'); ?>">
                            <?php LBP_Renderer::e($link['label'] ?? ''); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Services Links -->
            <?php if (!empty($settings['services_links']) && is_array($settings['services_links'])): ?>
            <div class="lbp-footer-column">
                <h4><?php LBP_Renderer::e($settings['services_title'] ?? __('Servicios', 'landing-builder-pro')); ?></h4>
                <ul class="lbp-footer-links">
                    <?php foreach ($settings['services_links'] as $link): ?>
                    <li>
                        <a href="<?php echo esc_url($link['url'] ?? '#'); ?>">
                            <?php LBP_Renderer::e($link['label'] ?? ''); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Contact Info -->
            <div class="lbp-footer-column lbp-footer-contact">
                <h4><?php LBP_Renderer::e($settings['contact_title'] ?? __('Contacto', 'landing-builder-pro')); ?></h4>
                
                <?php if (!empty($settings['contact_info'])): 
                    $contact = $settings['contact_info'];
                ?>
                <ul class="lbp-footer-contact-list">
                    <?php if (!empty($contact['address'])): ?>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php LBP_Renderer::e($contact['address']); ?></span>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($contact['phone'])): ?>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $contact['phone'])); ?>">
                            <?php LBP_Renderer::e($contact['phone']); ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($contact['email'])): ?>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo esc_attr($contact['email']); ?>">
                            <?php LBP_Renderer::e($contact['email']); ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($contact['hours'])): ?>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span><?php LBP_Renderer::e($contact['hours']); ?></span>
                    </li>
                    <?php endif; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="lbp-footer-bottom">
            <p class="lbp-copyright">
                <?php echo wp_kses_post($settings['copyright'] ?? sprintf(__('© %s %s. Todos los derechos reservados.', 'landing-builder-pro'), date('Y'), $settings['company_name'] ?? '')); ?>
            </p>

            <?php if (!empty($settings['legal_links']) && is_array($settings['legal_links'])): ?>
            <div class="lbp-legal-links">
                <?php foreach ($settings['legal_links'] as $link): ?>
                <a href="<?php echo esc_url($link['url'] ?? '#'); ?>">
                    <?php LBP_Renderer::e($link['label'] ?? ''); ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</footer>
