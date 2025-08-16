<?php
    // class-brand-taxonomy.php

    if (! defined('ABSPATH')) {
        exit;
    }

    class Brand_Taxonomy
    {

        public function __construct()
        {
            add_action('init', [$this, 'register_taxonomy']);
            add_action('brand_add_form_fields', [$this, 'add_brand_fields']);
            add_action('brand_edit_form_fields', [$this, 'edit_brand_fields']);
            add_action('created_brand', [$this, 'save_brand_fields']);
            add_action('edited_brand', [$this, 'save_brand_fields']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_media_scripts']);
        }

        public function register_taxonomy()
        {
            $labels = [
                'name'              => __('Brands', 'recycle-manager'),
                'singular_name'     => __('Brand', 'recycle-manager'),
                'search_items'      => __('Search Brands', 'recycle-manager'),
                'all_items'         => __('All Brands', 'recycle-manager'),
                'parent_item'       => __('Parent Brand', 'recycle-manager'),
                'parent_item_colon' => __('Parent Brand:', 'recycle-manager'),
                'edit_item'         => __('Edit Brand', 'recycle-manager'),
                'update_item'       => __('Update Brand', 'recycle-manager'),
                'add_new_item'      => __('Add New Brand', 'recycle-manager'),
                'new_item_name'     => __('New Brand Name', 'recycle-manager'),
                'menu_name'         => __('Brands', 'recycle-manager'),

                //'parent_item'                => __( 'Parent Brand', 'recycle-manager' ),
                //'parent_item_colon'          => __( 'Parent Brand:', 'recycle-manager' ),

                'view_item'         => __('View Brand', 'recycle-manager'),
                'back_to_items'     => __('← Go to Brands', 'recycle-manager'),
            ];

            $args = [
                'labels'            => $labels,
                'hierarchical'      => false,
                'public'            => true,
                'show_ui'           => true,
                'show_admin_column' => true,
                'rewrite'           => ['slug' => 'brand'],
                'show_in_rest'      => true,
            ];

            register_taxonomy('brand', ['recycle'], $args);
        }

        public function add_brand_fields()
        {
        ?>
        <div class="form-field term-thumbnail-wrap">
            <label for="brand_thumbnail"><?php esc_html_e('Thumbnail', 'recycle-manager'); ?></label>
            <input type="hidden" id="brand_thumbnail" name="brand_thumbnail" value="">
            <button class="button" id="brand_thumbnail_upload"><?php esc_html_e('Upload/Add image', 'recycle-manager'); ?></button>
            <button class="button" id="brand_thumbnail_remove"><?php esc_html_e('Remove image', 'recycle-manager'); ?></button>
            <div id="brand_thumbnail_preview"></div>
        </div>
        <?php
            }

                public function edit_brand_fields($term)
                {
                    $thumbnail_id  = get_term_meta($term->term_id, 'brand_thumbnail', true);
                    $thumbnail_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
                ?>
        <tr class="form-field term-thumbnail-wrap">
            <th scope="row"><label for="brand_thumbnail"><?php esc_html_e('Thumbnail', 'recycle-manager'); ?></label></th>
            <td>
                <input type="hidden" id="brand_thumbnail" name="brand_thumbnail" value="<?php echo esc_attr($thumbnail_id); ?>">
                <button class="button" id="brand_thumbnail_upload"><?php esc_html_e('Upload/Add image', 'recycle-manager'); ?></button>
                <button class="button" id="brand_thumbnail_remove"><?php esc_html_e('Remove image', 'recycle-manager'); ?></button>
                <div id="brand_thumbnail_preview">
                    <?php if ($thumbnail_url): ?>
                        <img src="<?php echo esc_url($thumbnail_url); ?>" style="max-width:150px;height:auto;">
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php
            }

                public function save_brand_fields($term_id)
                {
                    if (isset($_POST['brand_thumbnail'])) {
                        $thumbnail_id = intval($_POST['brand_thumbnail']);
                        update_term_meta($term_id, 'brand_thumbnail', $thumbnail_id);
                    }
                }

                public function enqueue_media_scripts($hook)
                {
                    $screen = get_current_screen();
                    if ('edit-tags.php' === $hook && $screen->taxonomy === 'brand') {
                        wp_enqueue_media();
                        wp_enqueue_script('rm-brand-media', RM_URL . 'assets/js/brand-media.js', ['jquery'], '1.0', true);
                    }
                }
        }
