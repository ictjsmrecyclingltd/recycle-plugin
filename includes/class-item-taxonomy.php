<?php
if (! defined('ABSPATH')) {
    exit;
}

class Item_Taxonomy
{
    public function __construct()
    {
        add_action('init', [$this, 'register_taxonomy']);
        add_action('item_add_form_fields', [$this, 'add_fields']);
        add_action('item_edit_form_fields', [$this, 'edit_fields']);
        add_action('created_item', [$this, 'save_fields']);
        add_action('edited_item', [$this, 'save_fields']);
    }

    public function register_taxonomy()
    {
        $labels = [
            'name'          => __('Items', 'recycle-manager'),
            'singular_name' => __('Item', 'recycle-manager'),
            'search_items'  => __('Search Items', 'recycle-manager'),
            'all_items'     => __('All Items', 'recycle-manager'),
            'edit_item'     => __('Edit Item', 'recycle-manager'),
            'update_item'   => __('Update Item', 'recycle-manager'),
            'add_new_item'  => __('Add New Item', 'recycle-manager'),
            'new_item_name' => __('New Item Name', 'recycle-manager'),
            'menu_name'     => __('Item', 'recycle-manager'),

            //'parent_item'                => __( 'Parent Item', 'recycle-manager' ),
            //'parent_item_colon'          => __( 'Parent Item:', 'recycle-manager' ),

            'view_item'     => __('View Item', 'recycle-manager'),
            'back_to_items' => __('← Go to Items', 'recycle-manager'),
        ];

        $args = [
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'rewrite'           => ['slug' => 'item'],
            'show_in_rest'      => true,
        ];

        register_taxonomy('item', ['recycle'], $args);
    }

    public function add_fields($taxonomy)
    {
        // No extra fields for now
    }

    public function edit_fields($term)
    {
        // No extra fields for now
    }

    public function save_fields($term_id)
    {
        // No extra fields for now
    }
}
