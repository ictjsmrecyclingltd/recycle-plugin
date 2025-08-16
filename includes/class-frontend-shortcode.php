<?php
if (!defined('ABSPATH')) exit;

class Frontend_Shortcode {
    public function __construct() {
        add_shortcode('rm_search', [$this, 'render_search_form']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);

        // AJAX handlers
        add_action('wp_ajax_rm_search_seller', [$this, 'ajax_search_seller']);
        add_action('wp_ajax_nopriv_rm_search_seller', [$this, 'ajax_search_seller']);
        add_action('wp_ajax_rm_get_recycle_detail', [$this, 'ajax_get_recycle_detail']);
        add_action('wp_ajax_nopriv_rm_get_recycle_detail', [$this, 'ajax_get_recycle_detail']);
    }

    public function enqueue_frontend_assets() {
        // Styles
        wp_enqueue_style('rm-bootstrap', RM_URL . 'vendors/bootstrap/css/bootstrap.min.css', [], '5.3.0');
        wp_enqueue_style('rm-select2', RM_URL . 'vendors/select2/css/select2.min.css', [], '4.1.0');

        // Scripts
        wp_enqueue_script('rm-jquery', RM_URL . 'vendors/jquery/jquery.min.js', [], '3.6.0', true);
        wp_enqueue_script('rm-bootstrap-js', RM_URL . 'vendors/bootstrap/js/bootstrap.bundle.min.js', ['rm-jquery'], '5.3.0', true);
        wp_enqueue_script('rm-select2-js', RM_URL . 'vendors/select2/js/select2.min.js', ['rm-jquery'], '4.1.0', true);

        // Frontend JS
        wp_enqueue_script('rm-frontend-js', RM_URL . 'assets/js/frontend.js', ['rm-jquery', 'rm-select2-js'], '1.0', true);

        // Pass variables to JS
        wp_localize_script('rm-frontend-js', 'RM_Ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('rm_frontend_nonce'),
        ]);
    }

    public function render_search_form() {
        ob_start(); ?>
        <div class="container my-4">
            <h3><?php _e('Search Seller by Tracking Code', 'recycle-manager'); ?></h3>
            <form id="rm-search-form" class="mb-3">
                <div class="input-group">
                    <input type="text" class="form-control" id="tracking_code" name="tracking_code" placeholder="<?php esc_attr_e('Enter Tracking Code...', 'recycle-manager'); ?>" required>
                    <button class="btn btn-primary" type="submit"><?php _e('Search', 'recycle-manager'); ?></button>
                </div>
            </form>
            <div id="rm-search-results"></div>

            <!-- Modal -->
            <div id="rm-recycle-details-modal" class="modal fade" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><?php _e('Recycle Details', 'recycle-manager'); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e('Close', 'recycle-manager'); ?>"></button>
                        </div>
                        <div class="modal-body" id="rm-recycle-details-content"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function ajax_search_seller() {
        check_ajax_referer('rm_frontend_nonce', 'nonce');

        $tracking_code = sanitize_text_field($_GET['tracking_code'] ?? '');
        if (!$tracking_code) {
            wp_send_json_error(__('Tracking code required', 'recycle-manager'));
        }

        // Find seller by tracking_code meta
        $terms = get_terms([
            'taxonomy'   => 'seller',
            'hide_empty' => false,
            'meta_query' => [
                [
                    'key'     => 'tracking_code',
                    'value'   => $tracking_code,
                    'compare' => '=',
                ],
            ],
        ]);

        if (empty($terms) || is_wp_error($terms)) {
            wp_send_json_error(__('Seller not found', 'recycle-manager'));
        }

        $seller = $terms[0];

        $seller_data = [
            'name'          => $seller->name,
            'description'   => $seller->description,
            'tracking_code' => get_term_meta($seller->term_id, 'tracking_code', true),
            'website'       => get_term_meta($seller->term_id, 'website', true),
            'email'         => get_term_meta($seller->term_id, 'email', true),
            'phone'         => get_term_meta($seller->term_id, 'phone', true),
            'thumbnail_url' => '',
        ];

        if ($thumb_id = get_term_meta($seller->term_id, 'thumbnail_id', true)) {
            $seller_data['thumbnail_url'] = wp_get_attachment_url($thumb_id);
        }

        // Get Recycle posts for this seller
        $paged = max(1, intval($_GET['paged'] ?? 1));
        $args = [
            'post_type'      => 'recycle',
            'posts_per_page' => 10,
            'paged'          => $paged,
            'tax_query'      => [
                [
                    'taxonomy' => 'seller',
                    'field'    => 'term_id',
                    'terms'    => $seller->term_id,
                ],
            ],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        $query = new WP_Query($args);
        $recycles = [];

        while ($query->have_posts()) {
            $query->the_post();
            $recycles[] = [
                'ID'        => get_the_ID(),
                'title'     => get_the_title(),
                'permalink' => get_permalink(),
                'excerpt'   => get_the_excerpt(),
            ];
        }
        wp_reset_postdata();

        wp_send_json_success([
            'seller'         => $seller_data,
            'recycles'       => $recycles,
            'max_num_pages'  => $query->max_num_pages,
            'current_page'   => $paged,
        ]);
    }

    public function ajax_get_recycle_detail() {
        check_ajax_referer('rm_frontend_nonce', 'nonce');

        $recycle_id = intval($_GET['recycle_id'] ?? 0);
        if (!$recycle_id) {
            wp_send_json_error(__('Invalid Recycle ID', 'recycle-manager'));
        }

        $post = get_post($recycle_id);
        if (!$post || $post->post_type !== 'recycle') {
            wp_send_json_error(__('Recycle not found', 'recycle-manager'));
        }

        setup_postdata($post);

        ob_start(); ?>
        <h4><?php echo esc_html(get_the_title($post)); ?></h4>
        <div><?php echo apply_filters('the_content', $post->post_content); ?></div>
        <p><strong><?php _e('Seller:', 'recycle-manager'); ?></strong>
            <?php
            $terms = wp_get_post_terms($post->ID, 'seller');
            echo !empty($terms) ? esc_html($terms[0]->name) : '-';
            ?>
        </p>
        <p><strong><?php _e('Brand:', 'recycle-manager'); ?></strong>
            <?php
            $terms = wp_get_post_terms($post->ID, 'brand');
            echo !empty($terms) ? esc_html($terms[0]->name) : '-';
            ?>
        </p>
        <p><strong><?php _e('Item:', 'recycle-manager'); ?></strong>
            <?php
            $terms = wp_get_post_terms($post->ID, 'item');
            echo !empty($terms) ? esc_html($terms[0]->name) : '-';
            ?>
        </p>
        <?php
        $content = ob_get_clean();

        wp_reset_postdata();

        wp_send_json_success(['content' => $content]);
    }
}
