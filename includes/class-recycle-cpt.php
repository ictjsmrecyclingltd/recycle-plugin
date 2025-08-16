<?php
if (!defined('ABSPATH')) exit;

class Recycle_CPT {
    public function __construct() {
        add_action('init', [$this, 'register_cpt']);
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_recycle', [$this, 'save_meta_boxes']);
    }

    public function register_cpt() {
        $labels = [
            'name' => __('Recycles', 'recycle-manager'),
            'singular_name' => __('Recycle', 'recycle-manager'),
            'menu_name' => __('Recycle', 'recycle-manager'),
            'all_items' => __('All Recycles', 'recycle-manager'),
            'add_new' => __('Add New', 'recycle-manager'),
            'add_new_item' => __('Add New Recycle', 'recycle-manager'),
            'edit_item' => __('Edit Recycle', 'recycle-manager'),
            'new_item' => __('New Recycle', 'recycle-manager'),
            'view_item' => __('View Recycle', 'recycle-manager'),
            'search_items' => __('Search Recycles', 'recycle-manager'),
            'not_found' => __('No recycles found', 'recycle-manager'),
            'not_found_in_trash' => __('No recycles found in trash', 'recycle-manager'),
        ];

        $args = [
            'labels' => $labels,
            'public' => true,
            'show_in_menu' => 'recycle-manager', // top menu slug, will be created by Admin_Menus class
            'supports' => ['title', 'editor', 'thumbnail', 'author'],
            'has_archive' => true,
            'rewrite' => ['slug' => 'recycle'],
            'show_in_rest' => true,
        ];

        register_post_type('recycle', $args);
    }

    public function add_meta_boxes() {
        add_meta_box(
            'recycle_seller_brand_item',
            __('Recycle Details', 'recycle-manager'),
            [$this, 'render_meta_box'],
            'recycle',
            'normal',
            'default'
        );
    }
    

    public function render_meta_box($post) {
        wp_nonce_field('save_recycle_details', 'recycle_nonce');

        // Seller and Brand will be select2 ajax selects
        // Item taxonomy is hierarchical, use default wp_dropdown_categories

        $selected_seller = wp_get_post_terms($post->ID, 'seller', ['fields' => 'ids']);
        $selected_brand = wp_get_post_terms($post->ID, 'brand', ['fields' => 'ids']);
        $selected_items = wp_get_post_terms($post->ID, 'item', ['fields' => 'ids']);
        
        ?>
        <p>
            <label for="recycle_seller"><?php _e('Seller', 'recycle-manager'); ?></label><br>
            <select id="recycle_seller" name="recycle_seller" style="width: 100%;">
                <?php
                if ($selected_seller) {
                    $term = get_term($selected_seller[0]);
                    echo '<option value="' . esc_attr($term->term_id) . '" selected>' . esc_html($term->name) . '</option>';
                }
                ?>
            </select>
        </p>
        <p>
            <label for="recycle_brand"><?php _e('Brand', 'recycle-manager'); ?></label><br>
            <select id="recycle_brand" name="recycle_brand" style="width: 100%;">
                <?php
                if ($selected_brand) {
                    $term = get_term($selected_brand[0]);
                    echo '<option value="' . esc_attr($term->term_id) . '" selected>' . esc_html($term->name) . '</option>';
                }
                ?>
            </select>
        </p>
        <p>
            <label for="recycle_item"><?php _e('Item', 'recycle-manager'); ?></label><br>
            <?php
            wp_dropdown_categories([
                'taxonomy' => 'item',
                'hide_empty' => false,
                'name' => 'recycle_item',
                'orderby' => 'name',
                'selected' => ($selected_items ? $selected_items[0] : 0),
                'show_option_none' => __('Select Item', 'recycle-manager'),
            ]);
            ?>
        </p>
        <?php
    }

    public function save_meta_boxes($post_id) {
        if (!isset($_POST['recycle_nonce']) || !wp_verify_nonce($_POST['recycle_nonce'], 'save_recycle_details')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save seller
        if (isset($_POST['recycle_seller'])) {
            $seller_id = intval($_POST['recycle_seller']);
            wp_set_post_terms($post_id, [$seller_id], 'seller', false);
        }

        // Save brand
        if (isset($_POST['recycle_brand'])) {
            $brand_id = intval($_POST['recycle_brand']);
            wp_set_post_terms($post_id, [$brand_id], 'brand', false);
        }

        // Save item
        if (isset($_POST['recycle_item'])) {
            $item_id = intval($_POST['recycle_item']);
            wp_set_post_terms($post_id, [$item_id], 'item', false);
        }
    }
}
