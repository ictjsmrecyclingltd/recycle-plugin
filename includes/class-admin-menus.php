<?php
    if (! defined('ABSPATH')) {
        exit;
    }

    class Admin_Menus
    {
        public function __construct()
        {
            add_action('admin_menu', [$this, 'add_recycle_menu']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
            add_action('admin_footer', [$this, 'add_inline_scripts']);
        }

        public function add_recycle_menu()
        {
            add_menu_page(
                __('Recycle Manager', 'recycle-manager'),
                __('Recycle', 'recycle-manager'),
                'manage_options',
                'recycle-manager',
                null,
                'dashicons-trash',
                25
            );

            add_submenu_page('recycle-manager', __('Recycle', 'recycle-manager'), __('Recycle', 'recycle-manager'), 'manage_options', 'edit.php?post_type=recycle');
            add_submenu_page('recycle-manager', __('Sellers', 'recycle-manager'), __('Sellers', 'recycle-manager'), 'manage_options', 'edit-tags.php?taxonomy=seller&post_type=recycle');
            add_submenu_page('recycle-manager', __('Brands', 'recycle-manager'), __('Brands', 'recycle-manager'), 'manage_options', 'edit-tags.php?taxonomy=brand&post_type=recycle');
            add_submenu_page('recycle-manager', __('Items', 'recycle-manager'), __('Items', 'recycle-manager'), 'manage_options', 'edit-tags.php?taxonomy=item&post_type=recycle');
        }

        public function enqueue_admin_assets($hook)
        {
            // Load on Recycle CPT and taxonomies pages only
            $allowed_pages = [
                'post.php',
                'post-new.php',
                'edit-tags.php',
            ];

            if (! in_array($hook, $allowed_pages)) {
                return;
            }

            // Enqueue jQuery (WP core)
            wp_enqueue_script('jquery');

            // Bootstrap 5 CSS & JS
            wp_enqueue_style('rm-bootstrap', RM_URL . 'vendors/bootstrap/css/bootstrap.min.css', [], '5.3.0');
            wp_enqueue_script('rm-bootstrap-js', RM_URL . 'vendors/bootstrap/js/bootstrap.bundle.min.js', ['jquery'], '5.3.0', true);

            // Select2 CSS & JS
            wp_enqueue_style('rm-select2', RM_URL . 'vendors/select2/css/select2.min.css', [], '4.1.0');
            wp_enqueue_script('rm-select2-js', RM_URL . 'vendors/select2/js/select2.min.js', ['jquery'], '4.1.0', true);
            wp_enqueue_script('rm-select2-bootstrap-5-theme-js', RM_URL . 'vendors/select2/js/select2-bootstrap-5-theme.min.js', ['jquery', 'rm-select2-js'], '4.1.0', true);

            // Your admin custom CSS and JS
            wp_enqueue_style('rm-admin-css', RM_URL . 'assets/css/admin.css');
            wp_enqueue_script('rm-admin-js', RM_URL . 'assets/js/admin.js', ['jquery', 'rm-select2-js'], '1.0', true);

            // Enqueue media uploader on Seller and Brand taxonomy screens
            $screen = get_current_screen();
            if (in_array($screen->taxonomy ?? '', ['seller', 'brand'])) {
                wp_enqueue_media();

                if ($screen->taxonomy === 'seller') {
                    wp_enqueue_script('rm-seller-media', RM_URL . 'assets/js/seller-media.js', ['jquery'], '1.0', true);
                } elseif ($screen->taxonomy === 'brand') {
                    wp_enqueue_script('rm-brand-media', RM_URL . 'assets/js/brand-media.js', ['jquery'], '1.0', true);
                }
            }

            // Pass nonce for AJAX in admin.js if needed
            wp_localize_script('rm-admin-js', 'rm_admin', [
                'nonce' => wp_create_nonce('rm_search_terms_nonce'),
            ]);
        }

        public function add_inline_scripts()
        {
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Init select2 for seller and brand selects in Recycle CPT meta box
            $('#recycle_seller, #recycle_brand').select2({
                ajax: {
                    url: ajaxurl,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            action: 'rm_search_terms',
                            q: params.term,
                            taxonomy: this[0].id === 'recycle_seller' ? 'seller' : 'brand',
                            nonce: '<?php echo wp_create_nonce('rm_search_terms_nonce'); ?>'
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                placeholder: '<?php _e('Search...', 'recycle-manager'); ?>',
                allowClear: true,
            });
        });
        </script>
        <?php
            }

        }
