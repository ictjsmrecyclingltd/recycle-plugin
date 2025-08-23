<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Metal_Model {
    private $table;
    public function __construct(){ $this->table = RM_Helpers::table('metals'); }

    public function all($paged=1,$per_page=20){
        global $wpdb;
        $offset = ($paged-1)*$per_page;
        $rows = $wpdb->get_results($wpdb->prepare("SELECT m.*, c.name as company_name FROM {$this->table} m LEFT JOIN ".RM_Helpers::table('companies')." c ON c.id=m.company_id ORDER BY m.id DESC LIMIT %d OFFSET %d", $per_page,$offset), ARRAY_A);
        $total = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$this->table}");
        return ['rows'=>$rows,'total'=>$total];
    }

    public function find($id){
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table} WHERE id=%d", $id), ARRAY_A);
    }

    public function create($data){
        global $wpdb;
        $user_id = get_current_user_id();
        $name = sanitize_text_field($data['name'] ?? '');
        if (!$name) return new WP_Error('rm', __('Name is required','recycle-manager'));
        $lot = sanitize_text_field($data['lot_number'] ?? '');
        if ($lot==='') $lot = RM_Helpers::generate_alnum(8);
        $slug = sanitize_text_field($data['slug'] ?? '');
        if ($slug==='') $slug = RM_Helpers::generate_slug($name);
        $company_id = absint($data['company_id'] ?? 0);
        if (!$company_id) return new WP_Error('rm', __('Company is required','recycle-manager'));
        $weight = isset($data['weight_kg']) ? floatval($data['weight_kg']) : 0;
        if ($weight < 0) $weight = 0;

        $ins = [
            'name'=>$name,
            'description'=>sanitize_textarea_field($data['description'] ?? ''),
            'lot_number'=>$lot,
            'company_id'=>$company_id,
            'weight_kg'=>$weight,
            'slug'=>$slug,
            'create_id'=>$user_id
        ];
        $res = $wpdb->insert($this->table, $ins);
        if (!$res) return new WP_Error('rm', __('Insert failed','recycle-manager'));
        return $wpdb->insert_id;
    }

    public function update($id, $data){
        global $wpdb;
        $row = $this->find($id);
        if (!$row) return new WP_Error('rm',__('Not found','recycle-manager'));
        $name = sanitize_text_field($data['name'] ?? $row['name']);
        $lot = sanitize_text_field($data['lot_number'] ?? $row['lot_number']);
        if ($lot==='') $lot = RM_Helpers::generate_alnum(8);
        $slug = sanitize_text_field($data['slug'] ?? $row['slug']);
        if ($slug==='') $slug = RM_Helpers::generate_slug($name);
        $company_id = absint($data['company_id'] ?? $row['company_id']);
        $weight = isset($data['weight_kg']) ? floatval($data['weight_kg']) : $row['weight_kg'];
        if ($weight < 0) $weight = 0;

        $upd = [
            'name'=>$name,
            'description'=>sanitize_textarea_field($data['description'] ?? $row['description']),
            'lot_number'=>$lot,
            'company_id'=>$company_id,
            'weight_kg'=>$weight,
            'slug'=>$slug
        ];
        $res = $wpdb->update($this->table, $upd, ['id'=>absint($id)]);
        if ($res===false) return new WP_Error('rm', __('Update failed','recycle-manager'));
        return true;
    }

    public function delete($id){
        global $wpdb;
        return $wpdb->delete($this->table, ['id'=>absint($id)]) !== false;
    }
}
