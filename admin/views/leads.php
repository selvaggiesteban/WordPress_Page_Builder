<?php
/**
 * Vista: Leads
 */

if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$table_leads = $wpdb->prefix . 'lbp_leads';

// Paginación
$per_page = 20;
$current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$offset = ($current_page - 1) * $per_page;

// Filtro por landing
$filter_landing = isset($_GET['landing_id']) ? intval($_GET['landing_id']) : 0;

// Construir query
$where = "1=1";
if ($filter_landing) {
    $where .= $wpdb->prepare(" AND landing_id = %d", $filter_landing);
}

$total_items = $wpdb->get_var("SELECT COUNT(*) FROM $table_leads WHERE $where");
$total_pages = ceil($total_items / $per_page);

$leads = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM $table_leads WHERE $where ORDER BY created_at DESC LIMIT %d OFFSET %d",
    $per_page, $offset
));

// Obtener landings para filtro
$landings = get_posts([
    'post_type'      => 'lbp_landing',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
]);
?>

<div class="wrap lbp-leads">
    <h1>
        <span class="dashicons dashicons-groups"></span>
        <?php _e('Leads', 'landing-builder-pro'); ?>
    </h1>

    <div class="lbp-leads-filters">
        <form method="get">
            <input type="hidden" name="page" value="lbp-leads">
            <select name="landing_id" class="lbp-select">
                <option value=""><?php _e('Todas las landings', 'landing-builder-pro'); ?></option>
                <?php foreach ($landings as $landing): ?>
                <option value="<?php echo $landing->ID; ?>" <?php selected($filter_landing, $landing->ID); ?>>
                    <?php echo esc_html($landing->post_title); ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button"><?php _e('Filtrar', 'landing-builder-pro'); ?></button>
            <?php if ($total_items > 0): ?>
            <a href="#" class="button" id="lbp-export-leads"><?php _e('Exportar CSV', 'landing-builder-pro'); ?></a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($leads)): ?>
    <div class="lbp-empty-state">
        <span class="dashicons dashicons-groups"></span>
        <p><?php _e('No hay leads todavía.', 'landing-builder-pro'); ?></p>
    </div>
    <?php else: ?>
    <table class="wp-list-table widefat fixed striped lbp-leads-table">
        <thead>
            <tr>
                <th class="column-name"><?php _e('Nombre', 'landing-builder-pro'); ?></th>
                <th class="column-email"><?php _e('Email', 'landing-builder-pro'); ?></th>
                <th class="column-phone"><?php _e('Teléfono', 'landing-builder-pro'); ?></th>
                <th class="column-landing"><?php _e('Landing', 'landing-builder-pro'); ?></th>
                <th class="column-details"><?php _e('Detalles', 'landing-builder-pro'); ?></th>
                <th class="column-date"><?php _e('Fecha', 'landing-builder-pro'); ?></th>
                <th class="column-ghl"><?php _e('GHL', 'landing-builder-pro'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leads as $lead): 
                $data = json_decode($lead->lead_data, true);
                $name = $data['name'] ?? $data['nombre'] ?? '—';
                $email = $data['email'] ?? $data['correo'] ?? '—';
                $phone = $data['phone'] ?? $data['telefono'] ?? $data['tel'] ?? '—';
                $landing_title = get_the_title($lead->landing_id);
            ?>
            <tr>
                <td class="column-name"><strong><?php echo esc_html($name); ?></strong></td>
                <td class="column-email">
                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                </td>
                <td class="column-phone">
                    <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
                </td>
                <td class="column-landing"><?php echo esc_html($landing_title); ?></td>
                <td class="column-details">
                    <button type="button" class="button button-small lbp-view-lead-details" data-lead='<?php echo esc_attr(json_encode($data)); ?>'>
                        <?php _e('Ver', 'landing-builder-pro'); ?>
                    </button>
                </td>
                <td class="column-date">
                    <?php echo date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($lead->created_at)); ?>
                </td>
                <td class="column-ghl">
                    <?php if ($lead->sent_to_ghl): ?>
                    <span class="dashicons dashicons-yes-alt" style="color: #46b450;" title="<?php esc_attr_e('Enviado', 'landing-builder-pro'); ?>"></span>
                    <?php else: ?>
                    <span class="dashicons dashicons-minus" style="color: #999;" title="<?php esc_attr_e('No enviado', 'landing-builder-pro'); ?>"></span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($total_pages > 1): ?>
    <div class="tablenav bottom">
        <div class="tablenav-pages">
            <span class="displaying-num">
                <?php printf(_n('%s lead', '%s leads', $total_items, 'landing-builder-pro'), number_format_i18n($total_items)); ?>
            </span>
            <span class="pagination-links">
                <?php
                $page_links = paginate_links([
                    'base'      => add_query_arg('paged', '%#%'),
                    'format'    => '',
                    'prev_text' => '&laquo;',
                    'next_text' => '&raquo;',
                    'total'     => $total_pages,
                    'current'   => $current_page,
                ]);
                echo $page_links;
                ?>
            </span>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Modal: Detalles del lead -->
    <div class="lbp-modal" id="lbp-lead-details-modal">
        <div class="lbp-modal-content">
            <div class="lbp-modal-header">
                <h3><?php _e('Detalles del Lead', 'landing-builder-pro'); ?></h3>
                <button type="button" class="lbp-modal-close">&times;</button>
            </div>
            <div class="lbp-modal-body" id="lbp-lead-details-content">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Ver detalles
    $('.lbp-view-lead-details').on('click', function() {
        var data = $(this).data('lead');
        var html = '<table class="lbp-details-table">';
        for (var key in data) {
            if (data.hasOwnProperty(key)) {
                html += '<tr><td><strong>' + key + '</strong></td><td>' + data[key] + '</td></tr>';
            }
        }
        html += '</table>';
        $('#lbp-lead-details-content').html(html);
        $('#lbp-lead-details-modal').addClass('active');
    });

    // Cerrar modal
    $('.lbp-modal-close').on('click', function() {
        $(this).closest('.lbp-modal').removeClass('active');
    });

    // Exportar CSV
    $('#lbp-export-leads').on('click', function(e) {
        e.preventDefault();
        var url = '<?php echo admin_url('admin-ajax.php'); ?>?action=lbp_export_leads&nonce=<?php echo wp_create_nonce('lbp_admin_nonce'); ?>';
        <?php if ($filter_landing): ?>
        url += '&landing_id=<?php echo $filter_landing; ?>';
        <?php endif; ?>
        window.location.href = url;
    });
});
</script>
