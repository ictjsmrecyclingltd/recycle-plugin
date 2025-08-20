<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RM_Shortcode {

    public function __construct() {
        add_shortcode( 'recycle_search', array( $this, 'shortcode_search' ) );
        add_filter( 'query_vars', array( $this, 'add_query_vars' ) );
        add_action( 'template_redirect', array( $this, 'handle_front_routes' ) );
    }

    public function add_query_vars( $qvars ) {
        $qvars[] = 'rm_company_slug';
        $qvars[] = 'rm_disposal_slug';
        return $qvars;
    }

    public function shortcode_search( $atts ) {
        // Output a search box where user enters company uniqid. The page that uses this shortcode should be named "Recycle Search" per your spec.
        ob_start();
        ?>
        <div id="rm-search">
            <h3>Recycle Search</h3>
            <p>Enter company UniqId to find disposals.</p>
            <input type="text" id="rm-company-uniqid" placeholder="Enter company uniqid or start typing to select via Select2">
            <button id="rm-search-btn" class="button">Search</button>

            <div id="rm-results"></div>
            <div id="rm-pagination"></div>
        </div>

        <script type="text/javascript">
        (function($){
            // Initialize Select2 to search companies via AJAX
            if ( $.fn.select2 ) {
                $('#rm-company-uniqid').select2({
                    ajax: {
                        url: '<?php echo admin_url( 'admin-ajax.php' ); ?>',
                        dataType: 'json',
                        delay: 250,
                        method: 'GET',
                        data: function(params){
                            return {
                                action: 'rm_public_select_companies',
                                nonce: '<?php echo wp_create_nonce( 'rm_public_nonce' ); ?>',
                                term: params.term,
                                page: params.page || 1
                            };
                        },
                        processResults: function(data, params){
                            params.page = params.page || 1;
                            return {
                                results: data.results,
                                pagination: { more: data.pagination.more }
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1,
                    templateResult: function(item){ return item.text; },
                    templateSelection: function(item){ return item.text || item.id; }
                });
            }

            $('#rm-search-btn').on('click', function(e){
                e.preventDefault();
                var uniqid = $('#rm-company-uniqid').val();
                if ( ! uniqid ) {
                    alert('Enter company uniqid or select a company');
                    return;
                }
                loadDisposals(uniqid, 1);
            });

            function loadDisposals(uniqid, page) {
                $('#rm-results').html('Loading...');
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'rm_public_get_disposals',
                        nonce: '<?php echo wp_create_nonce( 'rm_public_nonce' ); ?>',
                        company_uniqid: uniqid,
                        paged: page
                    },
                    success: function(res){
                        if ( ! res || res.error ) {
                            $('#rm-results').html('<p>No disposals found.</p>');
                            return;
                        }
                        var html = '<h4>Disposals for ' + res.company.name + '</h4><ul>';
                        for ( var i=0;i<res.results.length;i++ ){
                            var d = res.results[i];
                            html += '<li>' + d.disposal_date + ' — Metal Lot: ' + d.metal_lot + ' — <a href="' + d.url + '">View</a></li>';
                        }
                        html += '</ul>';
                        $('#rm-results').html(html);

                        // pagination
                        var pagination = '';
                        if ( res.pagination && res.pagination.more ) {
                            pagination = '<button id="rm-load-more" data-uniqid="'+uniqid+'" data-page="'+(page+1)+'" class="button">Load More</button>';
                        }
                        $('#rm-pagination').html(pagination);
                    },
                    error: function(){
                        $('#rm-results').html('<p>An error occurred.</p>');
                    }
                });
            }

            $(document).on('click', '#rm-load-more', function(){
                var uniqid = $(this).data('uniqid');
                var page = parseInt( $(this).data('page') );
                loadDisposals(uniqid, page);
            });

        })(jQuery);
        </script>
        <?php
        return ob_get_clean();
    }

    public function handle_front_routes() {
        $company_slug = get_query_var( 'rm_company_slug' );
        $disposal_slug = get_query_var( 'rm_disposal_slug' );

        if ( $company_slug && ! $disposal_slug ) {
            // show all disposals for this company (render a simple page)
            global $wpdb;
            $tables = RM_Install::get_tables();
            $company = $wpdb->get_row( $wpdb->prepare( "SELECT id, name FROM {$tables->companies} WHERE slug = %s LIMIT 1", $company_slug ) );
            if ( ! $company ) return;

            // We'll render a simple template directly
            status_header(200);
            nocache_headers();
            echo '<div class="rm-frontend">';
            echo '<h1>Disposals for ' . esc_html( $company->name ) . '</h1>';
            $rows = $wpdb->get_results( $wpdb->prepare( "SELECT d.*, m.lot_number FROM {$tables->disposals} d LEFT JOIN {$tables->metal_compositions} m ON d.metal_composition_id = m.id WHERE d.company_id = %d ORDER BY d.disposal_date DESC", $company->id ) );

            if ( $rows ) {
                echo '<ul>';
                foreach ( $rows as $r ) {
                    echo '<li>' . esc_html( $r->disposal_date ) . ' — ' . esc_html( $r->lot_number ) . ' — <a href="' . esc_url( home_url( "/recycles/{$company_slug}/{$r->slug}" ) ) . '">View</a></li>';
                }
                echo '</ul>';
            } else {
                echo '<p>No disposals found.</p>';
            }
            echo '</div>';
            exit;
        }

        if ( $company_slug && $disposal_slug ) {
            // show disposal detail
            global $wpdb;
            $tables = RM_Install::get_tables();
            $company = $wpdb->get_row( $wpdb->prepare( "SELECT id, name FROM {$tables->companies} WHERE slug = %s LIMIT 1", $company_slug ) );
            if ( ! $company ) return;

            $disposal = $wpdb->get_row( $wpdb->prepare( "SELECT d.*, m.lot_number, m.name as metal_name FROM {$tables->disposals} d LEFT JOIN {$tables->metal_compositions} m ON d.metal_composition_id = m.id WHERE d.company_id = %d AND d.slug = %s LIMIT 1", $company->id, $disposal_slug ) );
            if ( ! $disposal ) return;

            $items = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$tables->disposal_items} WHERE disposal_id = %d ORDER BY id ASC LIMIT 10", $disposal->id ) );

            status_header(200);
            nocache_headers();
            echo '<div class="rm-frontend">';
            echo '<h1>Disposal Detail</h1>';

            echo '<h2>Company Info</h2>';
            $comp = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$tables->companies} WHERE id = %d", $company->id ) );
            echo '<p><strong>Name:</strong> '.esc_html($comp->name).'</p>';
            echo '<p><strong>UniqId:</strong> '.esc_html($comp->uniqid).'</p>';
            echo '<p><strong>Contact:</strong> '.esc_html($comp->contact_person).' - '.esc_html($comp->contact_person_designation).', '.esc_html($comp->contact_person_email).', '.esc_html($comp->contact_person_phone).'</p>';

            echo '<h2>Disposal Info</h2>';
            echo '<p><strong>Date:</strong> '.esc_html($disposal->disposal_date).'</p>';
            echo '<p><strong>Metal:</strong> '.esc_html($disposal->metal_name).' ('.esc_html($disposal->lot_number).')</p>';

            echo '<h3>Items (first 10)</h3>';
            if ( $items ) {
                echo '<table class="widefat"><thead><tr><th>Description</th><th>Quantity</th><th>Weight</th><th>Remark</th></tr></thead><tbody>';
                foreach ( $items as $it ) {
                    echo '<tr><td>'.esc_html($it->description).'</td><td>'.esc_html($it->quantity).'</td><td>'.esc_html($it->weight).'</td><td>'.esc_html($it->remark).'</td></tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<p>No items.</p>';
            }

            echo '<p><a href="' . esc_url( home_url( "/recycles/{$company_slug}" ) ) . '">Back to disposals</a></p>';

            echo '</div>';
            exit;
        }
    }
}
