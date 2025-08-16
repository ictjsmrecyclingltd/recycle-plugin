<?php
    if (! defined('ABSPATH')) {
        exit;
    }

    class Seller_Taxonomy
    {
        public function __construct()
        {
            add_action('init', [$this, 'register_taxonomy']);
            add_action('seller_add_form_fields', [$this, 'add_fields']);
            add_action('seller_edit_form_fields', [$this, 'edit_fields']);
            add_action('created_seller', [$this, 'save_fields']);
            add_action('edited_seller', [$this, 'save_fields']);
            add_action('delete_term', [$this, 'delete_thumbnail'], 10, 3);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_media']);
            add_action('created_seller', [$this, 'auto_generate_tracking_code'], 10, 2);
        }

        public function register_taxonomy()
        {
            $labels = [
                'name'          => __('Sellers', 'recycle-manager'),
                'singular_name' => __('Seller', 'recycle-manager'),
                'search_items'  => __('Search Sellers', 'recycle-manager'),
                'all_items'     => __('All Sellers', 'recycle-manager'),
                'edit_item'     => __('Edit Seller', 'recycle-manager'),
                'update_item'   => __('Update Seller', 'recycle-manager'),
                'add_new_item'  => __('Add New Seller', 'recycle-manager'),
                'new_item_name' => __('New Seller Name', 'recycle-manager'),
                'menu_name'     => __('Seller', 'recycle-manager'),
                //'parent_item'                => __( 'Parent Seller', 'recycle-manager' ),
                //'parent_item_colon'          => __( 'Parent Seller:', 'recycle-manager' ),

                'view_item'     => __('View Seller', 'recycle-manager'),
                'back_to_items' => __('← Go to Sellers', 'recycle-manager'),
            ];

            $args = [
                'hierarchical'      => false,
                'labels'            => $labels,
                'show_ui'           => true,
                'show_admin_column' => true,
                'rewrite'           => ['slug' => 'seller'],
                'show_in_rest'      => true,
            ];

            register_taxonomy('seller', ['recycle'], $args);
        }

        public function auto_generate_tracking_code($term_id, $tt_id)
        {
            $existing_code = get_term_meta($term_id, 'tracking_code', true);
            if (empty($existing_code)) {
                $random_code = $this->generate_random_numeric_string(10); // 10-digit code
                update_term_meta($term_id, 'tracking_code', $random_code);
            }
        }

        private function generate_random_numeric_string($length = 10)
        {
            $numbers = '0123456789';
            $code    = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $numbers[rand(0, 9)];
            }
            return $code;
        }

        public function add_fields($taxonomy)
        {
        ?>
        <div class="form-field">
            <label for="tracking_code"><?php _e('Tracking Code', 'recycle-manager'); ?></label>
            <input type="text" name="tracking_code" id="tracking_code" value="" />
        </div>
        <div class="form-field">
            <label for="website"><?php _e('Website', 'recycle-manager'); ?></label>
            <input type="url" name="website" id="website" value="" />
        </div>
        <div class="form-field">
            <label for="email"><?php _e('Email', 'recycle-manager'); ?></label>
            <input type="email" name="email" id="email" value="" />
        </div>
        <div class="form-field">
            <label for="phone"><?php _e('Phone', 'recycle-manager'); ?></label>
            <input type="text" name="phone" id="phone" value="" />
        </div>
        <div class="form-field">
            <label><?php _e('Thumbnail', 'recycle-manager'); ?></label>
            <input type="hidden" id="seller_thumbnail" name="seller_thumbnail" value="" />
            <div id="seller_thumbnail_preview"></div>
            <button type="button" class="button" id="seller_thumbnail_upload"><?php _e('Upload Image', 'recycle-manager'); ?></button>
            <button type="button" class="button" id="seller_thumbnail_remove"><?php _e('Remove Image', 'recycle-manager'); ?></button>
        </div>
        <?php
            }

                public function edit_fields($term)
                {
                    $tracking_code = get_term_meta($term->term_id, 'tracking_code', true);
                    $website       = get_term_meta($term->term_id, 'website', true);
                    $email         = get_term_meta($term->term_id, 'email', true);
                    $phone         = get_term_meta($term->term_id, 'phone', true);
                    $thumbnail_id  = get_term_meta($term->term_id, 'thumbnail_id', true);
                    $thumbnail_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';

                ?>
        <tr class="form-field">
            <th scope="row"><label for="tracking_code"><?php _e('Tracking Code', 'recycle-manager'); ?></label></th>
            <td><input type="text" name="tracking_code" id="tracking_code" value="<?php echo esc_attr($tracking_code); ?>" /></td>
        </tr>
        <tr class="form-field">
            <th scope="row"><label for="website"><?php _e('Website', 'recycle-manager'); ?></label></th>
            <td><input type="url" name="website" id="website" value="<?php echo esc_attr($website); ?>" /></td>
        </tr>
        <tr class="form-field">
            <th scope="row"><label for="email"><?php _e('Email', 'recycle-manager'); ?></label></th>
            <td><input type="email" name="email" id="email" value="<?php echo esc_attr($email); ?>" /></td>
        </tr>
        <tr class="form-field">
            <th scope="row"><label for="phone"><?php _e('Phone', 'recycle-manager'); ?></label></th>
            <td><input type="text" name="phone" id="phone" value="<?php echo esc_attr($phone); ?>" /></td>
        </tr>
        <tr class="form-field">
            <th scope="row"><?php _e('Thumbnail', 'recycle-manager'); ?></th>
            <td>
                <input type="hidden" id="seller_thumbnail" name="seller_thumbnail" value="<?php echo esc_attr($thumbnail_id); ?>" />
                <div id="seller_thumbnail_preview">
                    <?php if ($thumbnail_url): ?>
                        <img src="<?php echo esc_url($thumbnail_url); ?>" style="max-width: 150px; height:auto;" />
                    <?php endif; ?>
                </div>
                <button type="button" class="button" id="seller_thumbnail_upload"><?php _e('Upload Image', 'recycle-manager'); ?></button>
                <button type="button" class="button" id="seller_thumbnail_remove"><?php _e('Remove Image', 'recycle-manager'); ?></button>
            </td>
        </tr>
        <?php
            }

                public function save_fields($term_id)
                {
                    if (isset($_POST['tracking_code'])) {
                        update_term_meta($term_id, 'tracking_code', sanitize_text_field($_POST['tracking_code']));
                    }
                    if (isset($_POST['website'])) {
                        update_term_meta($term_id, 'website', esc_url_raw($_POST['website']));
                    }
                    if (isset($_POST['email'])) {
                        update_term_meta($term_id, 'email', sanitize_email($_POST['email']));
                    }
                    if (isset($_POST['phone'])) {
                        update_term_meta($term_id, 'phone', sanitize_text_field($_POST['phone']));
                    }
                    if (isset($_POST['seller_thumbnail'])) {
                        update_term_meta($term_id, 'thumbnail_id', intval($_POST['seller_thumbnail']));
                    }
                }

                public function delete_thumbnail($term_id, $tt_id, $taxonomy)
                {
                    if ('seller' === $taxonomy) {
                        delete_term_meta($term_id, 'thumbnail_id');
                        delete_term_meta($term_id, 'tracking_code');
                        delete_term_meta($term_id, 'website');
                        delete_term_meta($term_id, 'email');
                        delete_term_meta($term_id, 'phone');
                    }
                }

                public function enqueue_media()
                {
                    $screen = get_current_screen();
                    if ('edit-seller' === $screen->id || 'seller' === $screen->taxonomy) {
                        wp_enqueue_media();
                        wp_enqueue_script('rm-seller-media', RM_URL . 'assets/js/seller-media.js', ['jquery'], '1.0', true);
                        wp_enqueue_style('rm-admin-style', RM_URL . 'assets/css/admin.css');
                    }
                }
        }
