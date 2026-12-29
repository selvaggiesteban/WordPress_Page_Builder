<?php
/**
 * SEO Manager - Gestiona todos los aspectos SEO de las landing pages
 */

if (!defined('ABSPATH')) {
    exit;
}

class LBP_SEO_Manager {

    /**
     * Renderizar meta tags en wp_head
     */
    public function render_meta_tags() {
        global $post;
        
        if (!$post || $post->post_type !== 'lbp_landing') {
            return;
        }

        $seo = LBP_Post_Type::get_seo($post->ID);
        
        // Meta title (si hay, sobrescribir)
        if (!empty($seo['meta_title'])) {
            add_filter('pre_get_document_title', function() use ($seo) {
                return esc_attr($seo['meta_title']);
            }, 100);
        }

        // Meta description
        if (!empty($seo['meta_description'])) {
            echo '<meta name="description" content="' . esc_attr($seo['meta_description']) . '">' . "\n";
        }

        // Meta keywords
        if (!empty($seo['meta_keywords'])) {
            echo '<meta name="keywords" content="' . esc_attr($seo['meta_keywords']) . '">' . "\n";
        }

        // Robots
        $robots_parts = [];
        $robots_parts[] = !empty($seo['robots_index']) ? 'index' : 'noindex';
        $robots_parts[] = !empty($seo['robots_follow']) ? 'follow' : 'nofollow';
        echo '<meta name="robots" content="' . implode(', ', $robots_parts) . '">' . "\n";

        // Canonical URL
        $canonical = !empty($seo['canonical_url']) ? $seo['canonical_url'] : get_permalink($post->ID);
        echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";

        // Open Graph
        $this->render_open_graph($post, $seo);

        // Twitter Cards
        $this->render_twitter_cards($post, $seo);

        // Schema.org
        $this->render_schema($post, $seo);
    }

    /**
     * Renderizar Open Graph tags
     */
    private function render_open_graph($post, $seo) {
        $og_title = !empty($seo['og_title']) ? $seo['og_title'] : 
                    (!empty($seo['meta_title']) ? $seo['meta_title'] : get_the_title($post->ID));
        
        $og_description = !empty($seo['og_description']) ? $seo['og_description'] : 
                          (!empty($seo['meta_description']) ? $seo['meta_description'] : '');
        
        $og_image = !empty($seo['og_image']) ? $seo['og_image'] : 
                    (has_post_thumbnail($post->ID) ? get_the_post_thumbnail_url($post->ID, 'large') : '');

        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:url" content="' . esc_url(get_permalink($post->ID)) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
        
        if (!empty($og_description)) {
            echo '<meta property="og:description" content="' . esc_attr($og_description) . '">' . "\n";
        }
        
        if (!empty($og_image)) {
            echo '<meta property="og:image" content="' . esc_url($og_image) . '">' . "\n";
        }
        
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        echo '<meta property="og:locale" content="' . esc_attr(get_locale()) . '">' . "\n";
    }

    /**
     * Renderizar Twitter Cards
     */
    private function render_twitter_cards($post, $seo) {
        $card_type = !empty($seo['twitter_card']) ? $seo['twitter_card'] : 'summary_large_image';
        
        $title = !empty($seo['og_title']) ? $seo['og_title'] : 
                 (!empty($seo['meta_title']) ? $seo['meta_title'] : get_the_title($post->ID));
        
        $description = !empty($seo['og_description']) ? $seo['og_description'] : 
                       (!empty($seo['meta_description']) ? $seo['meta_description'] : '');
        
        $image = !empty($seo['og_image']) ? $seo['og_image'] : 
                 (has_post_thumbnail($post->ID) ? get_the_post_thumbnail_url($post->ID, 'large') : '');

        echo '<meta name="twitter:card" content="' . esc_attr($card_type) . '">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
        
        if (!empty($description)) {
            echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
        }
        
        if (!empty($image)) {
            echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
        }
    }

    /**
     * Renderizar Schema.org JSON-LD
     */
    private function render_schema($post, $seo) {
        $schema_type = !empty($seo['schema_type']) ? $seo['schema_type'] : 'LocalBusiness';
        
        // Obtener datos de la landing para el schema
        $blocks = LBP_Post_Type::get_blocks($post->ID);
        $footer_block = $this->find_block_by_type($blocks, 'footer');
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => $schema_type,
            'name'     => get_the_title($post->ID),
            'url'      => get_permalink($post->ID),
        ];

        // Agregar descripción
        if (!empty($seo['meta_description'])) {
            $schema['description'] = $seo['meta_description'];
        }

        // Agregar imagen
        if (has_post_thumbnail($post->ID)) {
            $schema['image'] = get_the_post_thumbnail_url($post->ID, 'large');
        }

        // Si hay footer, agregar datos de contacto
        if ($footer_block && !empty($footer_block['settings']['contact_info'])) {
            $contact = $footer_block['settings']['contact_info'];
            
            if (!empty($contact['address'])) {
                $schema['address'] = [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $contact['address'],
                ];
            }
            
            if (!empty($contact['phone'])) {
                $schema['telephone'] = $contact['phone'];
            }
            
            if (!empty($contact['email'])) {
                $schema['email'] = $contact['email'];
            }

            if (!empty($contact['hours'])) {
                $schema['openingHours'] = $contact['hours'];
            }
        }

        // Schema específico para HomeAndConstructionBusiness
        if ($schema_type === 'HomeAndConstructionBusiness') {
            $schema['@type'] = 'HomeAndConstructionBusiness';
            $schema['priceRange'] = '€€€';
            
            // Agregar servicios si hay bloque de servicios
            $services_block = $this->find_block_by_type($blocks, 'services');
            if ($services_block && !empty($services_block['settings']['services'])) {
                $services = [];
                foreach ($services_block['settings']['services'] as $service) {
                    if (!empty($service['title'])) {
                        $services[] = [
                            '@type' => 'Service',
                            'name'  => $service['title'],
                            'description' => !empty($service['description']) ? $service['description'] : '',
                        ];
                    }
                }
                if (!empty($services)) {
                    $schema['hasOfferCatalog'] = [
                        '@type' => 'OfferCatalog',
                        'name'  => __('Nuestros Servicios', 'landing-builder-pro'),
                        'itemListElement' => $services,
                    ];
                }
            }
        }

        // Renderizar JSON-LD
        echo '<script type="application/ld+json">' . "\n";
        echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo "\n</script>\n";

        // Schema de BreadcrumbList
        $this->render_breadcrumb_schema($post);
    }

    /**
     * Renderizar schema de breadcrumbs
     */
    private function render_breadcrumb_schema($post) {
        $breadcrumbs = [
            '@context' => 'https://schema.org',
            '@type'    => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => __('Inicio', 'landing-builder-pro'),
                    'item'     => home_url('/'),
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => get_the_title($post->ID),
                    'item'     => get_permalink($post->ID),
                ],
            ],
        ];

        echo '<script type="application/ld+json">' . "\n";
        echo json_encode($breadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        echo "\n</script>\n";
    }

    /**
     * Buscar un bloque por tipo en el array de bloques
     */
    private function find_block_by_type($blocks, $type) {
        if (empty($blocks)) {
            return null;
        }
        
        foreach ($blocks as $block) {
            if ($block['type'] === $type) {
                return $block;
            }
        }
        
        return null;
    }

    /**
     * Obtener tipos de schema disponibles
     */
    public static function get_schema_types() {
        return [
            'LocalBusiness'              => __('Negocio Local', 'landing-builder-pro'),
            'HomeAndConstructionBusiness'=> __('Empresa de Reformas/Construcción', 'landing-builder-pro'),
            'ProfessionalService'        => __('Servicio Profesional', 'landing-builder-pro'),
            'RealEstateAgent'            => __('Inmobiliaria', 'landing-builder-pro'),
            'HealthAndBeautyBusiness'    => __('Salud y Belleza', 'landing-builder-pro'),
            'LegalService'               => __('Servicios Legales', 'landing-builder-pro'),
            'FinancialService'           => __('Servicios Financieros', 'landing-builder-pro'),
            'EducationalOrganization'    => __('Educación', 'landing-builder-pro'),
            'Organization'               => __('Organización General', 'landing-builder-pro'),
            'WebPage'                    => __('Página Web', 'landing-builder-pro'),
        ];
    }

    /**
     * Validar longitud de meta campos
     */
    public static function validate_meta_length($field, $value) {
        $limits = [
            'meta_title'       => ['min' => 30, 'max' => 60, 'recommended' => 55],
            'meta_description' => ['min' => 120, 'max' => 160, 'recommended' => 155],
        ];

        if (!isset($limits[$field])) {
            return ['valid' => true];
        }

        $length = strlen($value);
        $limit = $limits[$field];

        return [
            'valid'       => $length >= $limit['min'] && $length <= $limit['max'],
            'length'      => $length,
            'min'         => $limit['min'],
            'max'         => $limit['max'],
            'recommended' => $limit['recommended'],
            'status'      => $length < $limit['min'] ? 'too_short' : 
                            ($length > $limit['max'] ? 'too_long' : 'good'),
        ];
    }
}
