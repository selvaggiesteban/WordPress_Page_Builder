<?php
/**
 * Vista: Dashboard principal
 */

if (!defined('ABSPATH')) {
    exit;
}

// Obtener estadísticas
$landings_count = wp_count_posts('lbp_landing');
$total_landings = isset($landings_count->publish) ? $landings_count->publish : 0;
$draft_landings = isset($landings_count->draft) ? $landings_count->draft : 0;

// Obtener leads recientes
global $wpdb;
$table_leads = $wpdb->prefix . 'lbp_leads';
$total_leads = $wpdb->get_var("SELECT COUNT(*) FROM $table_leads");
$recent_leads = $wpdb->get_results("SELECT * FROM $table_leads ORDER BY created_at DESC LIMIT 5");

// Landing pages recientes
$recent_landings = get_posts([
    'post_type'      => 'lbp_landing',
    'posts_per_page' => 5,
    'orderby'        => 'modified',
    'order'          => 'DESC',
]);

$license_valid = LBP_License::is_valid();
?>

<div class="wrap lbp-dashboard">
    <div class="lbp-header">
        <h1>
            <span class="dashicons dashicons-welcome-widgets-menus"></span>
            <?php _e('Landing Builder Pro', 'landing-builder-pro'); ?>
        </h1>
        <div class="lbp-header-actions">
            <a href="<?php echo admin_url('admin.php?page=lbp-new-landing'); ?>" class="button button-primary button-hero">
                <span class="dashicons dashicons-plus-alt2"></span>
                <?php _e('Crear Nueva Landing', 'landing-builder-pro'); ?>
            </a>
        </div>
    </div>

    <?php if (!$license_valid): ?>
    <div class="lbp-notice lbp-notice-warning">
        <span class="dashicons dashicons-warning"></span>
        <div class="lbp-notice-content">
            <strong><?php _e('Licencia no activada', 'landing-builder-pro'); ?></strong>
            <p><?php _e('Activa tu licencia para acceder a todas las funciones y actualizaciones.', 'landing-builder-pro'); ?></p>
        </div>
        <a href="<?php echo admin_url('admin.php?page=lbp-license'); ?>" class="button"><?php _e('Activar Licencia', 'landing-builder-pro'); ?></a>
    </div>
    <?php endif; ?>

    <div class="lbp-stats-grid">
        <div class="lbp-stat-card">
            <div class="lbp-stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <span class="dashicons dashicons-media-document"></span>
            </div>
            <div class="lbp-stat-content">
                <span class="lbp-stat-number"><?php echo esc_html($total_landings); ?></span>
                <span class="lbp-stat-label"><?php _e('Landings Publicadas', 'landing-builder-pro'); ?></span>
            </div>
        </div>

        <div class="lbp-stat-card">
            <div class="lbp-stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <span class="dashicons dashicons-edit"></span>
            </div>
            <div class="lbp-stat-content">
                <span class="lbp-stat-number"><?php echo esc_html($draft_landings); ?></span>
                <span class="lbp-stat-label"><?php _e('Borradores', 'landing-builder-pro'); ?></span>
            </div>
        </div>

        <div class="lbp-stat-card">
            <div class="lbp-stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <span class="dashicons dashicons-groups"></span>
            </div>
            <div class="lbp-stat-content">
                <span class="lbp-stat-number"><?php echo esc_html($total_leads ? $total_leads : 0); ?></span>
                <span class="lbp-stat-label"><?php _e('Leads Totales', 'landing-builder-pro'); ?></span>
            </div>
        </div>

        <div class="lbp-stat-card">
            <div class="lbp-stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <span class="dashicons dashicons-yes-alt"></span>
            </div>
            <div class="lbp-stat-content">
                <?php echo LBP_License::get_status_html(); ?>
                <span class="lbp-stat-label"><?php _e('Estado Licencia', 'landing-builder-pro'); ?></span>
            </div>
        </div>
    </div>

    <div class="lbp-dashboard-grid">
        <!-- Landing Pages Recientes -->
        <div class="lbp-dashboard-card">
            <div class="lbp-card-header">
                <h2><?php _e('Landing Pages Recientes', 'landing-builder-pro'); ?></h2>
                <a href="<?php echo admin_url('edit.php?post_type=lbp_landing'); ?>" class="button button-small">
                    <?php _e('Ver todas', 'landing-builder-pro'); ?>
                </a>
            </div>
            <div class="lbp-card-content">
                <?php if (empty($recent_landings)): ?>
                    <div class="lbp-empty-state">
                        <span class="dashicons dashicons-welcome-add-page"></span>
                        <p><?php _e('No hay landing pages todavía.', 'landing-builder-pro'); ?></p>
                        <a href="<?php echo admin_url('admin.php?page=lbp-new-landing'); ?>" class="button button-primary">
                            <?php _e('Crear primera landing', 'landing-builder-pro'); ?>
                        </a>
                    </div>
                <?php else: ?>
                    <table class="lbp-table">
                        <thead>
                            <tr>
                                <th><?php _e('Título', 'landing-builder-pro'); ?></th>
                                <th><?php _e('Estado', 'landing-builder-pro'); ?></th>
                                <th><?php _e('Modificado', 'landing-builder-pro'); ?></th>
                                <th><?php _e('Acciones', 'landing-builder-pro'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_landings as $landing): ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($landing->post_title); ?></strong>
                                </td>
                                <td>
                                    <span class="lbp-status lbp-status-<?php echo esc_attr($landing->post_status); ?>">
                                        <?php echo $landing->post_status === 'publish' ? __('Publicada', 'landing-builder-pro') : __('Borrador', 'landing-builder-pro'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo human_time_diff(strtotime($landing->post_modified), current_time('timestamp')) . ' ' . __('ago', 'landing-builder-pro'); ?>
                                </td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=lbp-editor&landing_id=' . $landing->ID); ?>" class="button button-small">
                                        <?php _e('Editar', 'landing-builder-pro'); ?>
                                    </a>
                                    <?php if ($landing->post_status === 'publish'): ?>
                                    <a href="<?php echo get_permalink($landing->ID); ?>" class="button button-small" target="_blank">
                                        <?php _e('Ver', 'landing-builder-pro'); ?>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Leads Recientes -->
        <div class="lbp-dashboard-card">
            <div class="lbp-card-header">
                <h2><?php _e('Leads Recientes', 'landing-builder-pro'); ?></h2>
                <a href="<?php echo admin_url('admin.php?page=lbp-leads'); ?>" class="button button-small">
                    <?php _e('Ver todos', 'landing-builder-pro'); ?>
                </a>
            </div>
            <div class="lbp-card-content">
                <?php if (empty($recent_leads)): ?>
                    <div class="lbp-empty-state">
                        <span class="dashicons dashicons-groups"></span>
                        <p><?php _e('No hay leads todavía.', 'landing-builder-pro'); ?></p>
                    </div>
                <?php else: ?>
                    <table class="lbp-table">
                        <thead>
                            <tr>
                                <th><?php _e('Contacto', 'landing-builder-pro'); ?></th>
                                <th><?php _e('Landing', 'landing-builder-pro'); ?></th>
                                <th><?php _e('Fecha', 'landing-builder-pro'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_leads as $lead): 
                                $data = json_decode($lead->lead_data, true);
                                $name = isset($data['name']) ? $data['name'] : (isset($data['nombre']) ? $data['nombre'] : '—');
                                $email = isset($data['email']) ? $data['email'] : (isset($data['correo']) ? $data['correo'] : '—');
                                $landing_title = get_the_title($lead->landing_id);
                            ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($name); ?></strong>
                                    <br><small><?php echo esc_html($email); ?></small>
                                </td>
                                <td><?php echo esc_html($landing_title); ?></td>
                                <td><?php echo date_i18n(get_option('date_format'), strtotime($lead->created_at)); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos -->
    <div class="lbp-quick-actions">
        <h2><?php _e('Acciones Rápidas', 'landing-builder-pro'); ?></h2>
        <div class="lbp-actions-grid">
            <a href="<?php echo admin_url('admin.php?page=lbp-templates'); ?>" class="lbp-action-card">
                <span class="dashicons dashicons-layout"></span>
                <span class="lbp-action-title"><?php _e('Plantillas', 'landing-builder-pro'); ?></span>
                <span class="lbp-action-desc"><?php _e('Usar plantilla predefinida', 'landing-builder-pro'); ?></span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=lbp-leads'); ?>" class="lbp-action-card">
                <span class="dashicons dashicons-email"></span>
                <span class="lbp-action-title"><?php _e('Leads', 'landing-builder-pro'); ?></span>
                <span class="lbp-action-desc"><?php _e('Gestionar contactos', 'landing-builder-pro'); ?></span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=lbp-license'); ?>" class="lbp-action-card">
                <span class="dashicons dashicons-admin-network"></span>
                <span class="lbp-action-title"><?php _e('Licencia', 'landing-builder-pro'); ?></span>
                <span class="lbp-action-desc"><?php _e('Gestionar activación', 'landing-builder-pro'); ?></span>
            </a>
        </div>
    </div>
</div>
