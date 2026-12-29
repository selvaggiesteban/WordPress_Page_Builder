<?php
/**
 * Sistema de Licencias - Integración con LemonSqueezy
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_License {

    /**
     * URL de la API de LemonSqueezy
     */
    const API_URL = 'https://api.lemonsqueezy.com/v1/';

    /**
     * Opción donde se guarda la licencia
     */
    const OPTION_KEY = 'lbp_license';

    /**
     * Verificar si la licencia es válida
     */
    public static function is_valid() {
        $license = self::get_license();
        
        if (empty($license) || empty($license['key'])) {
            return false;
        }

        // Verificar si necesita revalidación (cada 7 días)
        if (!empty($license['last_check'])) {
            $days_since_check = (time() - $license['last_check']) / DAY_IN_SECONDS;
            if ($days_since_check < 7 && !empty($license['valid'])) {
                return $license['valid'];
            }
        }

        // Revalidar con API
        return self::validate_with_api($license['key']);
    }

    /**
     * Obtener datos de licencia guardados
     */
    public static function get_license() {
        return get_option(self::OPTION_KEY, [
            'key'        => '',
            'valid'      => false,
            'email'      => '',
            'expires_at' => '',
            'last_check' => 0,
            'instance_id'=> '',
        ]);
    }

    /**
     * Activar licencia
     */
    public static function activate($license_key) {
        if (empty($license_key)) {
            return [
                'success' => false,
                'message' => __('Por favor, introduce una clave de licencia válida.', 'landing-builder-pro')
            ];
        }

        // Limpiar la clave
        $license_key = sanitize_text_field(trim($license_key));

        // Validar formato básico
        if (strlen($license_key) < 10) {
            return [
                'success' => false,
                'message' => __('El formato de la clave de licencia no es válido.', 'landing-builder-pro')
            ];
        }

        // Llamar a la API de LemonSqueezy para activar
        $response = self::api_request('licenses/activate', [
            'license_key' => $license_key,
            'instance_name' => self::get_instance_name()
        ]);

        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => $response->get_error_message()
            ];
        }

        if (!empty($response['activated']) && $response['activated'] === true) {
            // Guardar licencia
            $license_data = [
                'key'        => $license_key,
                'valid'      => true,
                'email'      => isset($response['meta']['customer_email']) ? $response['meta']['customer_email'] : '',
                'expires_at' => isset($response['license_key']['expires_at']) ? $response['license_key']['expires_at'] : '',
                'last_check' => time(),
                'instance_id'=> isset($response['instance']['id']) ? $response['instance']['id'] : '',
            ];

            update_option(self::OPTION_KEY, $license_data);

            return [
                'success' => true,
                'message' => __('¡Licencia activada correctamente!', 'landing-builder-pro'),
                'data'    => $license_data
            ];
        }

        // Error de activación
        $error_message = isset($response['error']) ? $response['error'] : __('No se pudo activar la licencia.', 'landing-builder-pro');
        
        return [
            'success' => false,
            'message' => $error_message
        ];
    }

    /**
     * Desactivar licencia
     */
    public static function deactivate() {
        $license = self::get_license();
        
        if (empty($license['key']) || empty($license['instance_id'])) {
            delete_option(self::OPTION_KEY);
            return [
                'success' => true,
                'message' => __('Licencia eliminada.', 'landing-builder-pro')
            ];
        }

        // Llamar a la API para desactivar
        $response = self::api_request('licenses/deactivate', [
            'license_key' => $license['key'],
            'instance_id' => $license['instance_id']
        ]);

        // Eliminar localmente independientemente del resultado
        delete_option(self::OPTION_KEY);

        if (is_wp_error($response)) {
            return [
                'success' => true,
                'message' => __('Licencia eliminada localmente.', 'landing-builder-pro')
            ];
        }

        return [
            'success' => true,
            'message' => __('Licencia desactivada correctamente.', 'landing-builder-pro')
        ];
    }

    /**
     * Validar licencia con la API
     */
    public static function validate_with_api($license_key) {
        $response = self::api_request('licenses/validate', [
            'license_key' => $license_key
        ]);

        if (is_wp_error($response)) {
            return false;
        }

        $is_valid = !empty($response['valid']) && $response['valid'] === true;

        // Actualizar estado local
        $license = self::get_license();
        $license['valid'] = $is_valid;
        $license['last_check'] = time();
        
        if ($is_valid && isset($response['license_key']['expires_at'])) {
            $license['expires_at'] = $response['license_key']['expires_at'];
        }

        update_option(self::OPTION_KEY, $license);

        return $is_valid;
    }

    /**
     * Realizar petición a la API de LemonSqueezy
     */
    private static function api_request($endpoint, $data = []) {
        $url = self::API_URL . $endpoint;

        $args = [
            'method'  => 'POST',
            'timeout' => 30,
            'headers' => [
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
            ],
            'body' => json_encode($data)
        ];

        $response = wp_remote_post($url, $args);

        if (is_wp_error($response)) {
            return $response;
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($code !== 200) {
            $error_message = isset($data['error']) ? $data['error'] : __('Error de conexión con el servidor de licencias.', 'landing-builder-pro');
            return new WP_Error('api_error', $error_message);
        }

        return $data;
    }

    /**
     * Obtener nombre de instancia único
     */
    private static function get_instance_name() {
        $site_url = get_site_url();
        $parsed = parse_url($site_url);
        return isset($parsed['host']) ? $parsed['host'] : $site_url;
    }

    /**
     * Obtener estado de la licencia para mostrar en admin
     */
    public static function get_status_html() {
        $license = self::get_license();
        
        if (empty($license['key'])) {
            return '<span class="lbp-license-status lbp-license-inactive">' . 
                   '<span class="dashicons dashicons-warning"></span> ' . 
                   __('No activada', 'landing-builder-pro') . 
                   '</span>';
        }

        if ($license['valid']) {
            $expires_text = '';
            if (!empty($license['expires_at'])) {
                $expires_date = date_i18n(get_option('date_format'), strtotime($license['expires_at']));
                $expires_text = ' - ' . sprintf(__('Expira: %s', 'landing-builder-pro'), $expires_date);
            }
            
            return '<span class="lbp-license-status lbp-license-active">' . 
                   '<span class="dashicons dashicons-yes-alt"></span> ' . 
                   __('Activa', 'landing-builder-pro') . $expires_text .
                   '</span>';
        }

        return '<span class="lbp-license-status lbp-license-expired">' . 
               '<span class="dashicons dashicons-dismiss"></span> ' . 
               __('Expirada o inválida', 'landing-builder-pro') . 
               '</span>';
    }

    /**
     * Verificar permisos para funciones Pro
     */
    public static function can_use_pro_features() {
        // En desarrollo, permitir todo
        if (defined('WP_DEBUG') && WP_DEBUG && defined('LBP_DEV_MODE') && LBP_DEV_MODE) {
            return true;
        }

        return self::is_valid();
    }
}
