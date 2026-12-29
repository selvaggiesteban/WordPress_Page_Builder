<?php
/**
 * Integración con Analytics (GA4, GTM, Facebook Pixel)
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_Analytics {

    /**
     * Renderizar scripts de tracking en wp_head
     */
    public function render_tracking_scripts() {
        global $post;
        
        if (!$post || $post->post_type !== 'lbp_landing') {
            return;
        }

        $integrations = LBP_Post_Type::get_integrations($post->ID);
        
        // Google Tag Manager (siempre primero si está activo)
        if (!empty($integrations['gtm_enabled']) && !empty($integrations['gtm_container_id'])) {
            $this->render_gtm_head($integrations['gtm_container_id']);
        }
        
        // Google Analytics 4
        if (!empty($integrations['ga4_enabled']) && !empty($integrations['ga4_measurement_id'])) {
            // Solo si no hay GTM (GTM ya incluye GA4)
            if (empty($integrations['gtm_enabled'])) {
                $this->render_ga4($integrations['ga4_measurement_id']);
            }
        }
        
        // Facebook Pixel
        if (!empty($integrations['pixel_enabled']) && !empty($integrations['pixel_id'])) {
            $this->render_facebook_pixel($integrations['pixel_id']);
        }
    }

    /**
     * Renderizar GTM en head
     */
    private function render_gtm_head($container_id) {
        $container_id = sanitize_text_field($container_id);
        ?>
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','<?php echo esc_js($container_id); ?>');</script>
        <!-- End Google Tag Manager -->
        <?php
    }

    /**
     * Renderizar GTM noscript (para body)
     */
    public static function render_gtm_body($container_id) {
        $container_id = sanitize_text_field($container_id);
        ?>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr($container_id); ?>"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        <?php
    }

    /**
     * Renderizar Google Analytics 4
     */
    private function render_ga4($measurement_id) {
        $measurement_id = sanitize_text_field($measurement_id);
        ?>
        <!-- Google Analytics 4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($measurement_id); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo esc_js($measurement_id); ?>', {
                'send_page_view': true
            });
        </script>
        <!-- End Google Analytics 4 -->
        <?php
    }

    /**
     * Renderizar Facebook Pixel
     */
    private function render_facebook_pixel($pixel_id) {
        $pixel_id = sanitize_text_field($pixel_id);
        ?>
        <!-- Facebook Pixel -->
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '<?php echo esc_js($pixel_id); ?>');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=<?php echo esc_attr($pixel_id); ?>&ev=PageView&noscript=1"
        /></noscript>
        <!-- End Facebook Pixel -->
        <?php
    }

    /**
     * Obtener script de tracking de eventos para el frontend
     */
    public static function get_event_tracking_script($integrations) {
        $script = "window.lbpTrackEvent = function(eventName, eventData) {\n";
        
        // GA4 tracking
        if (!empty($integrations['ga4_enabled']) || !empty($integrations['gtm_enabled'])) {
            $script .= "    if (typeof gtag === 'function') {\n";
            $script .= "        gtag('event', eventName, eventData);\n";
            $script .= "    }\n";
        }
        
        // Facebook Pixel tracking
        if (!empty($integrations['pixel_enabled'])) {
            $script .= "    if (typeof fbq === 'function') {\n";
            $script .= "        fbq('trackCustom', eventName, eventData);\n";
            $script .= "    }\n";
        }

        // GTM dataLayer
        if (!empty($integrations['gtm_enabled'])) {
            $script .= "    if (typeof dataLayer !== 'undefined') {\n";
            $script .= "        dataLayer.push({'event': eventName, ...eventData});\n";
            $script .= "    }\n";
        }
        
        $script .= "};\n\n";

        // Eventos predefinidos
        $script .= "// Helper functions for common events\n";
        $script .= "window.lbpTrackFormStart = function() { lbpTrackEvent('form_start', {form_name: 'calculator'}); };\n";
        $script .= "window.lbpTrackFormStep = function(step) { lbpTrackEvent('form_step', {step_number: step}); };\n";
        $script .= "window.lbpTrackFormSubmit = function(data) { lbpTrackEvent('form_submit', data); };\n";
        $script .= "window.lbpTrackCTAClick = function(ctaName) { lbpTrackEvent('cta_click', {cta_name: ctaName}); };\n";
        $script .= "window.lbpTrackWhatsAppClick = function() { lbpTrackEvent('whatsapp_click', {}); };\n";

        return $script;
    }

    /**
     * Tracking de conversión para formularios
     */
    public static function get_conversion_script($integrations, $form_type = 'calculator') {
        $script = '';
        
        // GA4 conversion
        if (!empty($integrations['ga4_enabled']) || !empty($integrations['gtm_enabled'])) {
            $script .= "if (typeof gtag === 'function') {\n";
            $script .= "    gtag('event', 'conversion', {\n";
            $script .= "        'send_to': '" . esc_js($integrations['ga4_measurement_id'] ?? '') . "',\n";
            $script .= "        'event_category': 'form',\n";
            $script .= "        'event_label': '" . esc_js($form_type) . "'\n";
            $script .= "    });\n";
            $script .= "}\n";
        }
        
        // Facebook Lead event
        if (!empty($integrations['pixel_enabled'])) {
            $script .= "if (typeof fbq === 'function') {\n";
            $script .= "    fbq('track', 'Lead', {content_name: '" . esc_js($form_type) . "'});\n";
            $script .= "}\n";
        }

        return $script;
    }
}
