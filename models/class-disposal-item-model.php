<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Disposal_Item_Model {
    private $table;
    public function __construct(){ $this->table = RM_Helpers::table('items'); }

    public function by_disposal($disposal_id,$paged=1,$per_page=10){
        global $wpdb;
        $offset = ($paged-1)*$per_page;
        $rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table} WHERE disposal_id=%d ORDER BY id DESC LIMIT %d OFFSET %d", $disposal_id,$per_page,$offset), ARRAY_A);
        $total = (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$this->table} WHERE disposal_id=%d", $disposal_id));
        return ['rows'=>$rows,'total'=>$total];
    }
    public function create($data){
        global $wpdb;
        $user_id = get_current_user_id();
        $disposal_id = absint($data['disposal_id'] ?? 0);
        if (!$disposal_id) return new WP_Error('rm',__('Disposal required','recycle-manager'));
        $qty = isset($data['quantity']) ? intval($data['quantity']) : null;
        if ($qty===null) return new WP_Error('rm',__('Quantity required','recycle-manager'));
        $w = isset($data['weight_kg']) ? floatval($data['weight_kg']) : 0;
        if ($w<0) $w=0;
        $slug = sanitize_text_field($data['slug'] ?? '');
        if ($slug==='') $slug = RM_Helpers::generate_slug('item');

        $ins = [
            'disposal_id'=>$disposal_id,
            'description'=>sanitize_textarea_field($data['description'] ?? ''),
            'quantity'=>$qty,
            'weight_kg'=>$w,
            'remark'=>sanitize_text_field($data['remark'] ?? ''),
            'slug'=>$slug,
            'create_id'=>$user_id,
        ];
        $r = $wpdb->insert($this->table,$ins);
        if (!$r) return new WP_Error('rm',__('Insert failed','recycle-manager'));
        return $wpdb->insert_id;
    }
    public function delete($id){
        global $wpdb;
        return $wpdb->delete($this->table, ['id'=>absint($id)]) !== false;
    }
}
