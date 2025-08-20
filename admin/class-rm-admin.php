<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RM_Admin {

    private $tables;

    public function __construct() {
        $this->tables = RM_Install::get_tables();
        add_action( 'admin_menu', array( $this, 'add_menus' ) );
        add_action( 'admin_post_rm_save_company', array( $this, 'save_company' ) );
        add_action( 'admin_post_rm_delete_company', array( $this, 'delete_company' ) );

        add_action( 'admin_post_rm_save_metal', array( $this, 'save_metal' ) );
        add_action( 'admin_post_rm_delete_metal', array( $this, 'delete_metal' ) );

        add_action( 'admin_post_rm_save_disposal', array( $this, 'save_disposal' ) );
        add_action( 'admin_post_rm_delete_disposal', array( $this, 'delete_disposal' ) );

        // AJAX endpoints for Select2 (admin)
        add_action( 'wp_ajax_rm_select_companies', array( $this, 'ajax_select_companies' ) );
        add_action( 'wp_ajax_rm_select_metals', array( $this, 'ajax_select_metals' ) );
    }

    public function add_menus() {
        add_menu_page( 'Recycle', 'Recycle', 'manage_options', 'rm_recycle', '', 'dashicons-update', 26 );

        add_submenu_page( 'rm_recycle', 'Companies', 'Company', 'manage_options', 'rm_companies', array( $this, 'page_companies' ) );
        add_submenu_page( 'rm_recycle', 'Metal Compositions', 'Metal Composition', 'manage_options', 'rm_metals', array( $this, 'page_metals' ) );
        add_submenu_page( 'rm_recycle', 'Disposals', 'Disposal', 'manage_options', 'rm_disposals', array( $this, 'page_disposals' ) );
    }

    private function verify_admin() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'No.' );
        }
    }

    /* --------------------
       Companies page
       -------------------- */
    public function page_companies() {
        $this->verify_admin();
        global $wpdb;
        $table = $this->tables->companies;

        // handle pagination
        $paged = isset( $_GET['paged'] ) ? max(1, intval($_GET['paged']) ) : 1;
        $per_page = 20;
        $offset = ($paged - 1) * $per_page;

        $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
        $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
        $total_pages = ceil( $total / $per_page );

        // simple list + Add new link
        ?>
        <div class="wrap">
            <h1>Companies <a href="<?php echo admin_url('admin.php?page=rm_companies&action=add'); ?>" class="page-title-action">Add New</a></h1>
            <?php if ( isset($_GET['action']) && $_GET['action'] == 'add' || ( isset($_GET['action']) && $_GET['action'] == 'edit' ) ): 
                $editing = ( $_GET['action'] == 'edit' && isset($_GET['id']) ) ? true : false;
                $company = null;
                if ( $editing ) {
                    $company = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", intval( $_GET['id'] ) ) );
                }
            ?>
                <h2><?php echo $editing ? 'Edit Company' : 'Add Company'; ?></h2>
                <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>">
                    <?php wp_nonce_field( 'rm_save_company' ); ?>
                    <input type="hidden" name="action" value="rm_save_company">
                    <input type="hidden" name="id" value="<?php echo esc_attr( $editing ? $company->id : '' ); ?>">

                    <h3>Company Info</h3>
                    <table class="form-table">
                        <tr>
                            <th><label>Name*</label></th>
                            <td><input type="text" name="name" class="regular-text" required value="<?php echo esc_attr( $editing ? $company->name : '' ); ?>"></td>
                        </tr>
                        <tr>
                            <th><label>Description</label></th>
                            <td><textarea name="description" rows="4" cols="50"><?php echo esc_textarea( $editing ? $company->description : '' ); ?></textarea></td>
                        </tr>
                        <tr>
                            <th><label>Address</label></th>
                            <td><input type="text" name="address" class="regular-text" value="<?php echo esc_attr( $editing ? $company->address : '' ); ?>"></td>
                        </tr>
                        <tr>
                            <th><label>URL</label></th>
                            <td><input type="url" name="url" class="regular-text" value="<?php echo esc_attr( $editing ? $company->url : '' ); ?>"></td>
                        </tr>
                        <tr>
                            <th><label>Email</label></th>
                            <td><input type="email" name="email" class="regular-text" value="<?php echo esc_attr( $editing ? $company->email : '' ); ?>"></td>
                        </tr>
                        <tr>
                            <th><label>Phone</label></th>
                            <td><input type="text" name="phone" class="regular-text" value="<?php echo esc_attr( $editing ? $company->phone : '' ); ?>"></td>
                        </tr>
                    </table>

                    <h3>Contact Person</h3>
                    <table class="form-table">
                        <tr><th><label>Contact Person</label></th>
                            <td><input type="text" name="contact_person" class="regular-text" value="<?php echo esc_attr( $editing ? $company->contact_person : '' ); ?>"></td></tr>
                        <tr><th><label>Designation</label></th>
                            <td><input type="text" name="contact_person_designation" class="regular-text" value="<?php echo esc_attr( $editing ? $company->contact_person_designation : '' ); ?>"></td></tr>
                        <tr><th><label>Contact Email</label></th>
                            <td><input type="email" name="contact_person_email" class="regular-text" value="<?php echo esc_attr( $editing ? $company->contact_person_email : '' ); ?>"></td></tr>
                        <tr><th><label>Contact Phone</label></th>
                            <td><input type="text" name="contact_person_phone" class="regular-text" value="<?php echo esc_attr( $editing ? $company->contact_person_phone : '' ); ?>"></td></tr>
                    </table>

                    <p class="submit"><button class="button button-primary" type="submit"><?php echo $editing ? 'Update' : 'Create'; ?></button></p>
                </form>

                <hr>
                <a href="<?php echo admin_url('admin.php?page=rm_companies'); ?>">Back to list</a>

            <?php else: ?>
                <table class="widefat fixed striped">
                    <thead><tr><th>Name</th><th>UniqId</th><th>Contact Person</th><th>Contact Email</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php if ( $rows ): foreach ( $rows as $r ): ?>
                        <tr>
                            <td><?php echo esc_html( $r->name ); ?></td>
                            <td><?php echo esc_html( $r->uniqid ); ?></td>
                            <td><?php echo esc_html( $r->contact_person ); ?></td>
                            <td><?php echo esc_html( $r->contact_person_email ); ?></td>
                            <td>
                                <a href="<?php echo admin_url( 'admin.php?page=rm_companies&action=edit&id=' . $r->id ); ?>">Edit</a> |
                                <form style="display:inline" method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                    <?php wp_nonce_field( 'rm_delete_company' ); ?>
                                    <input type="hidden" name="action" value="rm_delete_company">
                                    <input type="hidden" name="id" value="<?php echo intval( $r->id ); ?>">
                                    <button type="submit" class="button-link" onclick="return confirm('Delete?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5">No companies yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>

                <?php
                // pagination links
                $base = add_query_arg( 'paged', '%#%' );
                echo '<p>';
                for ( $i = 1; $i <= $total_pages; $i++ ) {
                    $link = esc_url( str_replace( '%#%', $i, $base ) );
                    if ( $i == $paged ) echo '<strong>' . $i . '</strong> ';
                    else echo '<a href="' . $link . '">' . $i . '</a> ';
                }
                echo '</p>';
                ?>
            <?php endif; ?>
        </div>
        <?php
    }

    /* --------------------
       Save Company
       -------------------- */
    public function save_company() {
        $this->verify_admin();
        check_admin_referer( 'rm_save_company' );
        global $wpdb;
        $table = $this->tables->companies;

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $name = sanitize_text_field( $_POST['name'] );
        $description = sanitize_textarea_field( $_POST['description'] );
        $address = sanitize_text_field( $_POST['address'] );
        $url = esc_url_raw( $_POST['url'] );
        $email = sanitize_email( $_POST['email'] );
        $phone = sanitize_text_field( $_POST['phone'] );
        $contact_person = sanitize_text_field( $_POST['contact_person'] );
        $contact_person_designation = sanitize_text_field( $_POST['contact_person_designation'] );
        $contact_person_email = sanitize_email( $_POST['contact_person_email'] );
        $contact_person_phone = sanitize_text_field( $_POST['contact_person_phone'] );

        // validate email & phone
        if ( $email && ! RM_Helpers::validate_email( $email ) ) {
            wp_die( 'Invalid company email.' );
        }
        if ( $contact_person_email && ! RM_Helpers::validate_email( $contact_person_email ) ) {
            wp_die( 'Invalid contact person email.' );
        }
        if ( $phone && ! RM_Helpers::validate_phone( $phone ) ) {
            wp_die( 'Invalid phone.' );
        }

        $now = RM_Helpers::now_datetime();
        $current_user = wp_get_current_user();

        if ( $id ) {
            // update logic; ensure uniqid exists (do not regenerate if present)
            $wpdb->update( $table, array(
                'name' => $name,
                'description' => $description,
                'address' => $address,
                'url' => $url,
                'email' => $email,
                'phone' => $phone,
                'contact_person' => $contact_person,
                'contact_person_designation' => $contact_person_designation,
                'contact_person_email' => $contact_person_email,
                'contact_person_phone' => $contact_person_phone,
                'updated_at' => $now,
            ), array( 'id' => $id ), array( '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s' ), array( '%d' ) );

        } else {
            // create new
            $uniqid = RM_Helpers::make_uniqid();
            $slug = RM_Helpers::make_slug( $name );
            $wpdb->insert( $table, array(
                'name' => $name,
                'description' => $description,
                'uniqid' => $uniqid,
                'address' => $address,
                'url' => $url,
                'email' => $email,
                'phone' => $phone,
                'slug' => $slug,
                'contact_person' => $contact_person,
                'contact_person_designation' => $contact_person_designation,
                'contact_person_email' => $contact_person_email,
                'contact_person_phone' => $contact_person_phone,
                'created_by' => $current_user->ID,
                'created_at' => $now,
                'updated_at' => $now,
            ), array( '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%d','%s','%s' ) );
        }

        wp_redirect( admin_url( 'admin.php?page=rm_companies' ) );
        exit;
    }

    public function delete_company() {
        $this->verify_admin();
        check_admin_referer( 'rm_delete_company' );
        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        if ( ! $id ) wp_die( 'Invalid ID' );
        global $wpdb;
        $table = $this->tables->companies;
        $wpdb->delete( $table, array( 'id' => $id ), array( '%d' ) );
        wp_redirect( admin_url( 'admin.php?page=rm_companies' ) );
        exit;
    }

    /* --------------------
       Metal compositions page + save/delete
       -------------------- */
    public function page_metals() {
        $this->verify_admin();
        global $wpdb;
        $table = $this->tables->metal_compositions;
        $company_table = $this->tables->companies;

        // list / add / edit similar to companies
        $paged = isset( $_GET['paged'] ) ? max(1, intval($_GET['paged']) ) : 1;
        $per_page = 20;
        $offset = ($paged - 1) * $per_page;
        $rows = $wpdb->get_results( $wpdb->prepare( "SELECT m.*, c.name as company_name FROM {$table} m LEFT JOIN {$company_table} c ON m.company_id = c.id ORDER BY m.id DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
        $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
        $total_pages = ceil( $total / $per_page );

        ?>
        <div class="wrap">
            <h1>Metal Compositions <a href="<?php echo admin_url('admin.php?page=rm_metals&action=add'); ?>" class="page-title-action">Add New</a></h1>

            <?php if ( isset($_GET['action']) && ($_GET['action'] == 'add' || $_GET['action'] == 'edit') ){
                $editing = ($_GET['action'] == 'edit' && isset($_GET['id'])) ? true : false;
                $item = null;
                if ( $editing ) {
                    $item = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", intval( $_GET['id'] ) ) );
                }
            ?>
                <h2><?php echo $editing ? 'Edit Metal Composition' : 'Add Metal Composition'; ?></h2>
                <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>">
                    <?php wp_nonce_field( 'rm_save_metal' ); ?>
                    <input type="hidden" name="action" value="rm_save_metal">
                    <input type="hidden" name="id" value="<?php echo esc_attr( $editing ? $item->id : '' ); ?>">

                    <table class="form-table">
                        <tr><th><label>Name*</label></th>
                            <td><input type="text" name="name" class="regular-text" required value="<?php echo esc_attr( $editing ? $item->name : '' ); ?>"></td></tr>

                        <tr><th><label>Description</label></th>
                            <td><textarea name="description"><?php echo esc_textarea( $editing ? $item->description : '' ); ?></textarea></td></tr>

                        <tr><th><label>Lot Number</label></th>
                            <td><input type="text" name="lot_number" class="regular-text" value="<?php echo esc_attr( $editing ? $item->lot_number : '' ); ?>"></td></tr>

                        <tr><th><label>Company</label></th>
                            <td>
                                <select name="company_id" class="regular-text">
                                    <?php
                                    $companies = $wpdb->get_results( "SELECT id, name FROM {$company_table} ORDER BY name" );
                                    foreach( $companies as $c ) {
                                        $sel = ( $editing && $item->company_id == $c->id ) ? 'selected' : '';
                                        echo "<option value=\"{$c->id}\" {$sel}>{$c->name}</option>";
                                    }
                                    ?>
                                </select>
                            </td></tr>

                        <tr><th><label>Weight (Kg)</label></th>
                            <td><input type="number" step="0.001" min="0" name="weight" value="<?php echo esc_attr( $editing ? $item->weight : '' ); ?>"></td></tr>
                    </table>

                    <p class="submit"><button type="submit" class="button button-primary"><?php echo $editing ? 'Update' : 'Create'; ?></button></p>
                </form>

                <hr>
                <a href="<?php echo admin_url('admin.php?page=rm_metals'); ?>">Back to list</a>
            <?php } else { ?>

                <table class="widefat fixed striped">
                    <thead><tr><th>Name</th><th>Lot Number</th><th>Company</th><th>Weight</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php if ( $rows ): foreach ( $rows as $r ): ?>
                        <tr>
                            <td><?php echo esc_html( $r->name ); ?></td>
                            <td><?php echo esc_html( $r->lot_number ); ?></td>
                            <td><?php echo esc_html( $r->company_name ); ?></td>
                            <td><?php echo esc_html( $r->weight ); ?></td>
                            <td>
                                <a href="<?php echo admin_url( 'admin.php?page=rm_metals&action=edit&id=' . $r->id ); ?>">Edit</a> |
                                <form style="display:inline" method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                    <?php wp_nonce_field( 'rm_delete_metal' ); ?>
                                    <input type="hidden" name="action" value="rm_delete_metal">
                                    <input type="hidden" name="id" value="<?php echo intval( $r->id ); ?>">
                                    <button type="submit" class="button-link" onclick="return confirm('Delete?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5">No metal compositions yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>

                <?php
                $base = add_query_arg( 'paged', '%#%' );
                echo '<p>';
                for ( $i = 1; $i <= $total_pages; $i++ ) {
                    $link = esc_url( str_replace( '%#%', $i, $base ) );
                    if ( $i == $paged ) echo '<strong>' . $i . '</strong> ';
                    else echo '<a href="' . $link . '">' . $i . '</a> ';
                }
                echo '</p>';
                ?>
            <?php } ?>
        </div>
        <?php
    }

    public function save_metal() {
        $this->verify_admin();
        check_admin_referer( 'rm_save_metal' );
        global $wpdb;
        $table = $this->tables->metal_compositions;

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $name = sanitize_text_field( $_POST['name'] );
        $description = sanitize_textarea_field( $_POST['description'] );
        $lot = sanitize_text_field( $_POST['lot_number'] );
        $company_id = intval( $_POST['company_id'] );
        $weight = floatval( $_POST['weight'] );
        $now = RM_Helpers::now_datetime();
        $current_user = wp_get_current_user();

        if ( $id ) {
            $wpdb->update( $table, array(
                'name' => $name,
                'description' => $description,
                'lot_number' => $lot,
                'company_id' => $company_id,
                'weight' => $weight,
                'updated_at' => $now,
            ), array( 'id' => $id ), array( '%s','%s','%s','%d','%f','%s' ), array( '%d' ) );
        } else {
            if ( empty( $lot ) ) {
                // auto-generate lot if empty
                $lot = 'LOT-' . strtoupper( RM_Helpers::random_string(6) );
            }
            $slug = RM_Helpers::make_slug( $name );
            $wpdb->insert( $table, array(
                'name' => $name,
                'description' => $description,
                'lot_number' => $lot,
                'company_id' => $company_id,
                'weight' => $weight,
                'slug' => $slug,
                'created_by' => $current_user->ID,
                'created_at' => $now,
                'updated_at' => $now,
            ) );
        }

        wp_redirect( admin_url( 'admin.php?page=rm_metals' ) );
        exit;
    }

    public function delete_metal() {
        $this->verify_admin();
        check_admin_referer( 'rm_delete_metal' );
        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        if ( ! $id ) wp_die( 'Invalid ID' );
        global $wpdb;
        $table = $this->tables->metal_compositions;
        $wpdb->delete( $table, array( 'id' => $id ), array( '%d' ) );
        wp_redirect( admin_url( 'admin.php?page=rm_metals' ) );
        exit;
    }

    /* --------------------
       Disposals page (create/edit with dynamic disposal items)
       -------------------- */
    public function page_disposals() {
        $this->verify_admin();
        global $wpdb;
        $table = $this->tables->disposals;
        $companies = $wpdb->get_results( "SELECT id, name FROM {$this->tables->companies} ORDER BY name" );

        $paged = isset( $_GET['paged'] ) ? max(1, intval($_GET['paged']) ) : 1;
        $per_page = 20;
        $offset = ($paged - 1) * $per_page;

        $rows = $wpdb->get_results( $wpdb->prepare( "SELECT d.*, c.name as company_name, m.name as metal_name, m.lot_number FROM {$table} d LEFT JOIN {$this->tables->companies} c ON d.company_id = c.id LEFT JOIN {$this->tables->metal_compositions} m ON d.metal_composition_id = m.id ORDER BY d.id DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
        $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
        $total_pages = ceil( $total / $per_page );

        if ( isset($_GET['action']) && ( $_GET['action'] == 'add' || $_GET['action'] == 'edit' ) ) {
            $editing = ( $_GET['action'] == 'edit' && isset( $_GET['id'] ) ) ? true : false;
            $disposal = null;
            $items = array();
            if ( $editing ) {
                $disposal = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", intval( $_GET['id'] ) ) );
                $items = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$this->tables->disposal_items} WHERE disposal_id = %d ORDER BY id ASC", intval( $_GET['id'] ) ) );
            }
            ?>
            <div class="wrap">
                <h1><?php echo $editing ? 'Edit Disposal' : 'Add Disposal'; ?></h1>
                <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                    <?php wp_nonce_field( 'rm_save_disposal' ); ?>
                    <input type="hidden" name="action" value="rm_save_disposal">
                    <input type="hidden" name="id" value="<?php echo esc_attr( $editing ? $disposal->id : '' ); ?>">

                    <table class="form-table">
                        <tr><th><label>Disposal Date*</label></th>
                            <td><input type="date" name="disposal_date" required value="<?php echo esc_attr( $editing ? $disposal->disposal_date : date('Y-m-d') ); ?>"></td></tr>

                        <tr><th><label>Company*</label></th>
                            <td>
                                <select id="rm_company_select" name="company_id" required>
                                    <?php foreach ( $companies as $c ) {
                                        $sel = ( $editing && $disposal->company_id == $c->id ) ? 'selected' : '';
                                        echo "<option value=\"{$c->id}\" {$sel}>{$c->name}</option>";
                                    } ?>
                                </select>
                            </td></tr>

                        <tr><th><label>Metal Composition*</label></th>
                            <td>
                                <select id="rm_metal_select" name="metal_composition_id" required>
                                    <?php
                                    // load options filtered by chosen company (if editing)
                                    if ( $editing ) {
                                        $metals = $wpdb->get_results( $wpdb->prepare( "SELECT id, name, lot_number FROM {$this->tables->metal_compositions} WHERE company_id = %d ORDER BY name", $disposal->company_id ) );
                                        foreach ( $metals as $m ) {
                                            $sel = ( $editing && $disposal->metal_composition_id == $m->id ) ? 'selected' : '';
                                            echo "<option value=\"{$m->id}\" {$sel}>{$m->name} ({$m->lot_number})</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <p class="description">Metal compositions are loaded by company using Select2/AJAX.</p>
                            </td></tr>
                    </table>

                    <h2>Disposal Items</h2>
                    <p>Use the button to add/remove items. There must be no duplicate entries.</p>
                    <table id="rm_items_table" class="widefat">
                        <thead><tr><th>Description</th><th>Quantity</th><th>Weight (Kg)</th><th>Remark</th><th>Action</th></tr></thead>
                        <tbody>
                        <?php if ( $items ) : foreach ( $items as $it ): ?>
                            <tr>
                                <td><input type="text" name="items[<?php echo $it->id; ?>][description]" value="<?php echo esc_attr( $it->description ); ?>"></td>
                                <td><input type="number" name="items[<?php echo $it->id; ?>][quantity]" value="<?php echo esc_attr( $it->quantity ); ?>"></td>
                                <td><input type="number" step="0.001" name="items[<?php echo $it->id; ?>][weight]" value="<?php echo esc_attr( $it->weight ); ?>"></td>
                                <td><input type="text" name="items[<?php echo $it->id; ?>][remark]" value="<?php echo esc_attr( $it->remark ); ?>"></td>
                                <td><button type="button" class="button rm-remove-item">Remove</button></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                    <p><button type="button" class="button" id="rm-add-item">Add Item</button></p>

                    <p class="submit"><button type="submit" class="button button-primary">Save Disposal</button></p>
                </form>

                <hr><a href="<?php echo admin_url('admin.php?page=rm_disposals'); ?>">Back to list</a>
            </div>

            <?php
        } else {
            ?>
            <div class="wrap">
                <h1>Disposals <a href="<?php echo admin_url('admin.php?page=rm_disposals&action=add'); ?>" class="page-title-action">Add New</a></h1>
                <table class="widefat fixed striped">
                    <thead><tr><th>Date</th><th>Company</th><th>Metal (Lot)</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php if ( $rows ): foreach ( $rows as $r ): ?>
                        <tr>
                            <td><?php echo esc_html( $r->disposal_date ); ?></td>
                            <td><?php echo esc_html( $r->company_name ); ?></td>
                            <td><?php echo esc_html( $r->metal_name . ' (' . $r->lot_number . ')' ); ?></td>
                            <td>
                                <a href="<?php echo admin_url( 'admin.php?page=rm_disposals&action=edit&id=' . $r->id ); ?>">Edit</a> |
                                <form style="display:inline" method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                    <?php wp_nonce_field( 'rm_delete_disposal' ); ?>
                                    <input type="hidden" name="action" value="rm_delete_disposal">
                                    <input type="hidden" name="id" value="<?php echo intval( $r->id ); ?>">
                                    <button type="submit" class="button-link" onclick="return confirm('Delete?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="4">No disposals yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>

                <?php
                $base = add_query_arg( 'paged', '%#%' );
                echo '<p>';
                for ( $i = 1; $i <= $total_pages; $i++ ) {
                    $link = esc_url( str_replace( '%#%', $i, $base ) );
                    if ( $i == $paged ) echo '<strong>' . $i . '</strong> ';
                    else echo '<a href="' . $link . '">' . $i . '</a> ';
                }
                echo '</p>';
                ?>
            </div>
            <?php
        }
    }

    public function save_disposal() {
        $this->verify_admin();
        check_admin_referer( 'rm_save_disposal' );
        global $wpdb;
        $table = $this->tables->disposals;
        $items_table = $this->tables->disposal_items;

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $disposal_date = sanitize_text_field( $_POST['disposal_date'] );
        $company_id = intval( $_POST['company_id'] );
        $metal_composition_id = intval( $_POST['metal_composition_id'] );
        $items = isset( $_POST['items'] ) ? (array) $_POST['items'] : array();

        $now = RM_Helpers::now_datetime();
        $user = wp_get_current_user();

        if ( $id ) {
            $wpdb->update( $table, array(
                'disposal_date' => $disposal_date,
                'company_id' => $company_id,
                'metal_composition_id' => $metal_composition_id,
                'updated_at' => $now,
            ), array( 'id' => $id ), array( '%s','%d','%d','%s' ), array( '%d' ) );

            // update existing items and insert new ones
            foreach ( $items as $key => $it ) {
                $descr = sanitize_text_field( $it['description'] ?? '' );
                $qty = intval( $it['quantity'] ?? 0 );
                $weight = floatval( $it['weight'] ?? 0 );
                $remark = sanitize_text_field( $it['remark'] ?? '' );

                if ( is_numeric( $key ) ) {
                    // existing item (id)
                    $wpdb->update( $items_table, array(
                        'description' => $descr,
                        'quantity' => $qty,
                        'weight' => $weight,
                        'remark' => $remark,
                        'updated_at' => $now
                    ), array( 'id' => intval( $key ) ), array( '%s','%d','%f','%s','%s' ), array( '%d' ) );
                } else {
                    // new item (key will be non-numeric, we need a new insert)
                    if ( empty( $descr ) && $qty == 0 && $weight == 0 ) continue;
                    $slug = RM_Helpers::make_slug( 'di' . time() );
                    $wpdb->insert( $items_table, array(
                        'disposal_id' => $id,
                        'description' => $descr,
                        'quantity' => $qty,
                        'weight' => $weight,
                        'remark' => $remark,
                        'slug' => $slug,
                        'created_by' => $user->ID,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ) );
                }
            }
        } else {
            // create disposal and items
            $slug = RM_Helpers::make_slug( 'disposal' . time() );
            $wpdb->insert( $table, array(
                'disposal_date' => $disposal_date,
                'company_id' => $company_id,
                'metal_composition_id' => $metal_composition_id,
                'slug' => $slug,
                'created_by' => $user->ID,
                'created_at' => $now,
                'updated_at' => $now,
            ) );
            $disposal_id = $wpdb->insert_id;
            foreach ( $items as $key => $it ) {
                $descr = sanitize_text_field( $it['description'] ?? '' );
                $qty = intval( $it['quantity'] ?? 0 );
                $weight = floatval( $it['weight'] ?? 0 );
                $remark = sanitize_text_field( $it['remark'] ?? '' );

                if ( empty( $descr ) && $qty == 0 && $weight == 0 ) continue;
                $slug = RM_Helpers::make_slug( 'di' . $disposal_id . time() );
                $wpdb->insert( $items_table, array(
                    'disposal_id' => $disposal_id,
                    'description' => $descr,
                    'quantity' => $qty,
                    'weight' => $weight,
                    'remark' => $remark,
                    'slug' => $slug,
                    'created_by' => $user->ID,
                    'created_at' => $now,
                    'updated_at' => $now,
                ) );
            }
        }

        wp_redirect( admin_url( 'admin.php?page=rm_disposals' ) );
        exit;
    }

    public function delete_disposal() {
        $this->verify_admin();
        check_admin_referer( 'rm_delete_disposal' );
        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        if ( ! $id ) wp_die( 'Invalid ID' );
        global $wpdb;
        $wpdb->delete( $this->tables->disposal_items, array( 'disposal_id' => $id ), array( '%d' ) );
        $wpdb->delete( $this->tables->disposals, array( 'id' => $id ), array( '%d' ) );
        wp_redirect( admin_url( 'admin.php?page=rm_disposals' ) );
        exit;
    }

    /* --------------------
       AJAX handlers for Select2 (admin)
       -------------------- */
    public function ajax_select_companies() {
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'permission' );
        check_ajax_referer( 'rm_admin_nonce', 'nonce' );

        global $wpdb;
        $term = isset( $_GET['term'] ) ? sanitize_text_field( $_GET['term'] ) : '';
        $page = isset( $_GET['page'] ) ? intval( $_GET['page'] ) : 1;
        $per_page = 10;
        $offset = ( $page - 1 ) * $per_page;

        $where = '';
        $params = array();
        if ( $term ) {
            $where = "WHERE name LIKE %s OR uniqid LIKE %s";
            $params[] = '%' . $wpdb->esc_like( $term ) . '%';
            $params[] = '%' . $wpdb->esc_like( $term ) . '%';
        }

        if ( $where ) {
            $rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, name, uniqid FROM {$this->tables->companies} {$where} ORDER BY name LIMIT %d OFFSET %d", array_merge( $params, array( $per_page, $offset ) ) ) );
            $total = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$this->tables->companies} {$where}", $params ) );
        } else {
            $rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, name, uniqid FROM {$this->tables->companies} ORDER BY name LIMIT %d OFFSET %d", $per_page, $offset ) );
            $total = $wpdb->get_var( "SELECT COUNT(*) FROM {$this->tables->companies}" );
        }

        $more = ( $offset + $per_page ) < intval( $total );
        $results = array();
        foreach ( $rows as $r ) {
            $results[] = array( 'id' => $r->id, 'text' => $r->name . ' (' . $r->uniqid . ')' );
        }
        wp_send_json( array( 'results' => $results, 'pagination' => array( 'more' => $more ) ) );
    }

    public function ajax_select_metals() {
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'permission' );
        check_ajax_referer( 'rm_admin_nonce', 'nonce' );

        global $wpdb;
        $company_id = isset( $_GET['company_id'] ) ? intval( $_GET['company_id'] ) : 0;
        $term = isset( $_GET['term'] ) ? sanitize_text_field( $_GET['term'] ) : '';
        $page = isset( $_GET['page'] ) ? intval( $_GET['page'] ) : 1;
        $per_page = 10;
        $offset = ( $page - 1 ) * $per_page;

        if ( $company_id ) {
            if ( $term ) {
                $rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, name, lot_number FROM {$this->tables->metal_compositions} WHERE company_id = %d AND name LIKE %s ORDER BY name LIMIT %d OFFSET %d", $company_id, '%' . $wpdb->esc_like( $term ) . '%', $per_page, $offset ) );
                $total = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$this->tables->metal_compositions} WHERE company_id = %d AND name LIKE %s", $company_id, '%' . $wpdb->esc_like( $term ) . '%' ) );
            } else {
                $rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, name, lot_number FROM {$this->tables->metal_compositions} WHERE company_id = %d ORDER BY name LIMIT %d OFFSET %d", $company_id, $per_page, $offset ) );
                $total = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$this->tables->metal_compositions} WHERE company_id = %d", $company_id ) );
            }
        } else {
            $rows = array();
            $total = 0;
        }

        $more = ( $offset + $per_page ) < intval( $total );
        $results = array();
        foreach ( $rows as $r ) {
            $results[] = array( 'id' => $r->id, 'text' => $r->name . ' (' . $r->lot_number . ')' );
        }
        wp_send_json( array( 'results' => $results, 'pagination' => array( 'more' => $more ) ) );
    }
}
