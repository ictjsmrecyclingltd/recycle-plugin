<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Disposal_Model {
    private $table;
    public function __construct(){ $this->table = RM_Helpers::table('disposals'); }

    public function all($paged=1,$per_page=20){
        global $wpdb;
        $offset = ($paged-1)*$per_page;
        $rows = $wpdb->get_results($wpdb->prepare("SELECT d.*, c.name as company_name, m.name as metal_name, m.lot_number FROM {$this->table} d 
            LEFT JOIN ".RM_Helpers::table('companies')." c ON c.id=d.company_id
            LEFT JOIN ".RM_Helpers::table('metals')." m ON m.id=d.metal_id
            ORDER BY d.id DESC LIMIT %d OFFSET %d", $per_page,$offset), ARRAY_A);
        $total = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$this->table}");
        return ['rows'=>$rows,'total'=>$total];
    }

    public function find($id){
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table} WHERE id=%d", $id), ARRAY_A);
    }
    public function find_by_slug($slug){
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table} WHERE slug=%s", $slug), ARRAY_A);
    }
    public function by_company($company_id,$paged=1,$per_page=10){
        global $wpdb;
        $offset = ($paged-1)*$per_page;
        $rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table} WHERE company_id=%d ORDER BY id DESC LIMIT %d OFFSET %d", $company_id,$per_page,$offset), ARRAY_A);
        $total = (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$this->table} WHERE company_id=%d", $company_id));
        return ['rows'=>$rows,'total'=>$total];
    }
    public function create($data){
        global $wpdb;
        $user_id = get_current_user_id();
        $date = sanitize_text_field($data['disposal_date'] ?? '');
        if (!$date) return new WP_Error('rm',__('Disposal date required','recycle-manager'));
        $company_id = absint($data['company_id'] ?? 0);
        if (!$company_id) return new WP_Error('rm',__('Company required','recycle-manager'));
        $metal_id = absint($data['metal_id'] ?? 0);
        if (!$metal_id) return new WP_Error('rm',__('Metal Composition required','recycle-manager'));
        $slug = sanitize_text_field($data['slug'] ?? '');
        if ($slug==='') $slug = RM_Helpers::generate_slug('disposal');

        $ins = [
            'disposal_date'=>$date,
            'company_id'=>$company_id,
            'metal_id'=>$metal_id,
            'slug'=>$slug,
            'create_id'=>$user_id
        ];
        $res = $wpdb->insert($this->table, $ins);
        if (!$res) return new WP_Error('rm', __('Insert failed','recycle-manager'));
        return $wpdb->insert_id;
    }
    public function update($id,$data){
        global $wpdb;
        $row = $this->find($id);
        if (!$row) return new WP_Error('rm',__('Not found','recycle-manager'));
        $upd = [
            'disposal_date'=>sanitize_text_field($data['disposal_date'] ?? $row['disposal_date']),
            'company_id'=>absint($data['company_id'] ?? $row['company_id']),
            'metal_id'=>absint($data['metal_id'] ?? $row['metal_id']),
            'slug'=>sanitize_text_field($data['slug'] ?? $row['slug'] ?: RM_Helpers::generate_slug('disposal'))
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
