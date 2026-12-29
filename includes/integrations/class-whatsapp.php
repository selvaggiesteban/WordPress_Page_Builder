<?php
/**
 * Integración con WhatsApp Business
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_WhatsApp {

    /**
     * Generar URL de WhatsApp
     */
    public static function get_url($phone_number, $message = '', $utm_source = '') {
        if (empty($phone_number)) {
            return '#';
        }

        // Limpiar número de teléfono (solo dígitos)
        $phone = preg_replace('/[^0-9]/', '', $phone_number);
        
        // Construir URL
        $url = 'https://wa.me/' . $phone;
        
        if (!empty($message)) {
            // Agregar UTM source si está disponible
            if (!empty($utm_source)) {
                $message .= "\n\n[Desde: " . $utm_source . "]";
            }
            $url .= '?text=' . rawurlencode($message);
        }

        return $url;
    }

    /**
     * Renderizar botón flotante de WhatsApp
     */
    public static function render_float_button($settings, $landing_id = 0) {
        if (empty($settings['phone_number'])) {
            return '';
        }

        $phone = sanitize_text_field($settings['phone_number']);
        $message = isset($settings['default_message']) ? sanitize_textarea_field($settings['default_message']) : '';
        $tooltip = isset($settings['tooltip_text']) ? sanitize_text_field($settings['tooltip_text']) : __('¿Hablamos?', 'landing-builder-pro');
        $position = isset($settings['position']) ? sanitize_text_field($settings['position']) : 'bottom-right';

        $url = self::get_url($phone, $message);

        ob_start();
        ?>
        <a href="<?php echo esc_url($url); ?>" 
           class="lbp-whatsapp-float lbp-whatsapp-<?php echo esc_attr($position); ?>" 
           target="_blank" 
           rel="noopener noreferrer"
           aria-label="<?php esc_attr_e('Contactar por WhatsApp', 'landing-builder-pro'); ?>"
           data-landing-id="<?php echo esc_attr($landing_id); ?>"
           onclick="if(typeof lbpTrackWhatsAppClick === 'function') lbpTrackWhatsAppClick();">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor">
                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
            </svg>
            <span class="lbp-whatsapp-tooltip"><?php echo esc_html($tooltip); ?></span>
        </a>
        <?php
        return ob_get_clean();
    }

    /**
     * Generar CSS del botón flotante
     */
    public static function get_styles() {
        return '
        .lbp-whatsapp-float {
            position: fixed;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: #25D366;
            border-radius: 50%;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .lbp-whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(37, 211, 102, 0.5);
        }

        .lbp-whatsapp-float svg {
            width: 32px;
            height: 32px;
            color: white;
        }

        .lbp-whatsapp-bottom-right {
            bottom: 30px;
            right: 30px;
        }

        .lbp-whatsapp-bottom-left {
            bottom: 30px;
            left: 30px;
        }

        .lbp-whatsapp-tooltip {
            position: absolute;
            right: 70px;
            background: #333;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .lbp-whatsapp-bottom-left .lbp-whatsapp-tooltip {
            right: auto;
            left: 70px;
        }

        .lbp-whatsapp-tooltip::after {
            content: "";
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            border: 6px solid transparent;
            border-left-color: #333;
        }

        .lbp-whatsapp-bottom-left .lbp-whatsapp-tooltip::after {
            right: auto;
            left: -6px;
            border-left-color: transparent;
            border-right-color: #333;
        }

        .lbp-whatsapp-float:hover .lbp-whatsapp-tooltip {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 768px) {
            .lbp-whatsapp-float {
                width: 50px;
                height: 50px;
                bottom: 20px;
            }

            .lbp-whatsapp-bottom-right {
                right: 20px;
            }

            .lbp-whatsapp-bottom-left {
                left: 20px;
            }

            .lbp-whatsapp-float svg {
                width: 26px;
                height: 26px;
            }

            .lbp-whatsapp-tooltip {
                display: none;
            }
        }
        ';
    }
}
