<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Company_Model {
    private $table;
    public function __construct(){ $this->table = RM_Helpers::table('companies'); }

    public function all($paged=1, $per_page=20){
        global $wpdb;
        $offset = ($paged-1)*$per_page;
        $rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table} ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset), ARRAY_A);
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
    public function find_by_uniqid($uniqid){
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table} WHERE uniqid=%s", $uniqid), ARRAY_A);
    }

    public function create($data){
        global $wpdb;
        $user_id = get_current_user_id();
        $name = sanitize_text_field($data['name'] ?? '');
        if (!$name) return new WP_Error('rm', __('Name is required','recycle-manager'));
        $uniqid = sanitize_text_field($data['uniqid'] ?? '');
        if ($uniqid==='') $uniqid = RM_Helpers::generate_alnum(10);
        $slug = sanitize_text_field($data['slug'] ?? '');
        if ($slug==='') $slug = RM_Helpers::generate_slug($name);

        $ins = [
            'name' => $name,
            'description' => sanitize_textarea_field($data['description'] ?? ''),
            'uniqid' => $uniqid,
            'address' => sanitize_textarea_field($data['address'] ?? ''),
            'url' => esc_url_raw($data['url'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'phone' => RM_Helpers::sanitize_phone($data['phone'] ?? ''),
            'thumbnail' => isset($data['thumbnail']) ? absint($data['thumbnail']) : null,
            'slug' => $slug,
            'contact_name' => sanitize_text_field($data['contact_name'] ?? ''),
            'contact_designation' => sanitize_text_field($data['contact_designation'] ?? ''),
            'contact_email' => sanitize_email($data['contact_email'] ?? ''),
            'contact_phone' => RM_Helpers::sanitize_phone($data['contact_phone'] ?? ''),
            'create_id' => $user_id,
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
        $uniqid = sanitize_text_field($data['uniqid'] ?? $row['uniqid']);
        if ($uniqid==='') $uniqid = RM_Helpers::generate_alnum(10);
        $slug = sanitize_text_field($data['slug'] ?? $row['slug']);
        if ($slug==='') $slug = RM_Helpers::generate_slug($name);

        $upd = [
            'name' => $name,
            'description' => sanitize_textarea_field($data['description'] ?? $row['description']),
            'uniqid' => $uniqid,
            'address' => sanitize_textarea_field($data['address'] ?? $row['address']),
            'url' => esc_url_raw($data['url'] ?? $row['url']),
            'email' => sanitize_email($data['email'] ?? $row['email']),
            'phone' => RM_Helpers::sanitize_phone($data['phone'] ?? $row['phone']),
            'thumbnail' => isset($data['thumbnail']) ? absint($data['thumbnail']) : $row['thumbnail'],
            'slug' => $slug,
            'contact_name' => sanitize_text_field($data['contact_name'] ?? $row['contact_name']),
            'contact_designation' => sanitize_text_field($data['contact_designation'] ?? $row['contact_designation']),
            'contact_email' => sanitize_email($data['contact_email'] ?? $row['contact_email']),
            'contact_phone' => RM_Helpers::sanitize_phone($data['contact_phone'] ?? $row['contact_phone']),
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
