<?php
/**
 * Integración con GoHighLevel
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_GoHighLevel {

    /**
     * Enviar lead a GoHighLevel
     */
    public function send_lead($landing_id, $data) {
        $integrations = LBP_Post_Type::get_integrations($landing_id);
        
        if (empty($integrations['ghl_enabled']) || empty($integrations['ghl_webhook_url'])) {
            return false;
        }

        $webhook_url = $integrations['ghl_webhook_url'];

        // Preparar datos para GHL
        $ghl_data = $this->prepare_data($data, $integrations);

        // Enviar webhook
        $response = wp_remote_post($webhook_url, [
            'method'  => 'POST',
            'timeout' => 30,
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'body' => json_encode($ghl_data)
        ]);

        if (is_wp_error($response)) {
            $this->log_error($landing_id, $response->get_error_message());
            return false;
        }

        $code = wp_remote_retrieve_response_code($response);
        
        if ($code >= 200 && $code < 300) {
            $this->mark_lead_as_sent($landing_id, $data);
            return true;
        }

        $this->log_error($landing_id, 'HTTP ' . $code);
        return false;
    }

    /**
     * Preparar datos para el formato de GHL
     */
    private function prepare_data($data, $integrations) {
        // Mapeo de campos comunes
        $ghl_data = [
            'source' => 'Landing Builder Pro',
        ];

        // Mapear campos conocidos
        $field_mapping = [
            'name'      => 'full_name',
            'nombre'    => 'full_name',
            'first_name'=> 'first_name',
            'last_name' => 'last_name',
            'email'     => 'email',
            'correo'    => 'email',
            'phone'     => 'phone',
            'telefono'  => 'phone',
            'tel'       => 'phone',
            'mensaje'   => 'message',
            'message'   => 'message',
            'zone'      => 'city',
            'zona'      => 'city',
        ];

        foreach ($data as $key => $value) {
            $key_lower = strtolower($key);
            
            if (isset($field_mapping[$key_lower])) {
                $ghl_data[$field_mapping[$key_lower]] = $value;
            } else {
                // Campo personalizado
                $ghl_data['custom_' . $key] = $value;
            }
        }

        // Si hay nombre completo, dividirlo
        if (!empty($ghl_data['full_name']) && empty($ghl_data['first_name'])) {
            $name_parts = explode(' ', $ghl_data['full_name'], 2);
            $ghl_data['first_name'] = $name_parts[0];
            $ghl_data['last_name'] = isset($name_parts[1]) ? $name_parts[1] : '';
        }

        // Agregar campos adicionales para la calculadora
        if (isset($data['reformType'])) {
            $ghl_data['custom_reform_type'] = $data['reformType'];
        }
        if (isset($data['size'])) {
            $ghl_data['custom_size'] = $data['size'];
        }
        if (isset($data['quality'])) {
            $ghl_data['custom_quality'] = $data['quality'];
        }
        if (isset($data['budget_min'])) {
            $ghl_data['custom_budget_min'] = $data['budget_min'];
        }
        if (isset($data['budget_max'])) {
            $ghl_data['custom_budget_max'] = $data['budget_max'];
        }

        return $ghl_data;
    }

    /**
     * Marcar lead como enviado en BD
     */
    private function mark_lead_as_sent($landing_id, $data) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'lbp_leads';
        
        // Buscar el lead más reciente sin enviar
        $lead = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $table 
             WHERE landing_id = %d 
             AND sent_to_ghl = 0 
             ORDER BY id DESC 
             LIMIT 1",
            $landing_id
        ));

        if ($lead) {
            $wpdb->update(
                $table,
                ['sent_to_ghl' => 1],
                ['id' => $lead->id],
                ['%d'],
                ['%d']
            );
        }
    }

    /**
     * Log de errores
     */
    private function log_error($landing_id, $message) {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('[Landing Builder Pro] GHL Error for landing #' . $landing_id . ': ' . $message);
        }
    }

    /**
     * Verificar conexión con webhook
     */
    public static function test_webhook($webhook_url) {
        if (empty($webhook_url)) {
            return [
                'success' => false,
                'message' => __('URL de webhook vacía', 'landing-builder-pro')
            ];
        }

        $test_data = [
            'test' => true,
            'source' => 'Landing Builder Pro - Test',
            'timestamp' => current_time('mysql'),
        ];

        $response = wp_remote_post($webhook_url, [
            'method'  => 'POST',
            'timeout' => 15,
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'body' => json_encode($test_data)
        ]);

        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => $response->get_error_message()
            ];
        }

        $code = wp_remote_retrieve_response_code($response);
        
        if ($code >= 200 && $code < 300) {
            return [
                'success' => true,
                'message' => __('Conexión exitosa', 'landing-builder-pro')
            ];
        }

        return [
            'success' => false,
            'message' => sprintf(__('Error HTTP: %d', 'landing-builder-pro'), $code)
        ];
    }
}
