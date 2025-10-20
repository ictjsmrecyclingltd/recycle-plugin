<?php
if (! defined('ABSPATH')) { exit; }
global $wpdb;

$ewastes            = RM_Helpers::table('ewastes');
$companies          = RM_Helpers::table('companies');
$metalCompositions  = RM_Helpers::table('metal_compositions');
$items              = RM_Helpers::table('metal_composition_items');

$companySlug          = get_query_var('rm_company_slug');
$metalCompositionSlug = get_query_var('rm_metal_composition_slug');

function rm_format_date($dateStr)
{
    if (empty($dateStr) || $dateStr === '0000-00-00') {
        return '-';
    }
    $timestamp = strtotime($dateStr);
    return date('d-M-Y', $timestamp);
}

// -------------------------------------------------------------
// LIST VIEW: /metal_compositions/{company}
// -------------------------------------------------------------
if ($companySlug && ! $metalCompositionSlug) {
    $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE slug=%s", $companySlug));
    if (! $company) {
        status_header(404);
        echo 'Not found';
        return;
    }

    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $metalCompositions WHERE company_id=%d ORDER BY metal_composition_date DESC",
        $company->id
    ));
?>
<div class="container rm-public my-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="mb-4 text-primary">Metal Compositions for <?php echo esc_html($company->name) ?></h2>
            <?php if ($rows): ?>
                <div class="list-group shadow-sm">
                    <?php foreach ($rows as $r):
                        $url = home_url('/metal_compositions/' . $company->slug . '/' . $r->slug);
                    ?>
                    <a href="<?php echo esc_url($url) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span class="fw-semibold"><?php echo esc_html($r->name ?: '-') ?></span>
                        <small class="text-muted"><?php echo esc_html(rm_format_date($r->metal_composition_date)) ?></small>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mt-3">No metal compositions found for this company.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
    return;
}

// -------------------------------------------------------------
// DETAIL VIEW: /metal_compositions/{company}/{recycle}
// -------------------------------------------------------------
if ($companySlug && $metalCompositionSlug) {
    $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE slug=%s", $companySlug));
    $recycle = $wpdb->get_row($wpdb->prepare("SELECT * FROM $metalCompositions WHERE slug=%s", $metalCompositionSlug));
    if (! $company || ! $recycle || $recycle->company_id != $company->id) {
        status_header(404);
        echo 'Not found';
        return;
    }

    $ewaste  = $wpdb->get_row($wpdb->prepare("SELECT * FROM $ewastes WHERE id=%d", $recycle->ewaste_id));
    $creator = $recycle->create_id ? get_user_by('id', $recycle->create_id) : null;

    $rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM $items WHERE metal_composition_id=%d ORDER BY id DESC", $recycle->id));

    // Calculate total weight
    $totalWeight = 0;
    if ($rows) {
        foreach ($rows as $it) {
            $totalWeight += floatval($it->weight_kg);
        }
    }
?>
<div class="container rm-public my-4">
    <div class="card shadow-lg border-0">
        <div class="card-body">
            <div class="row g-4">

                <!-- Company Info -->
                <div class="col-md-12">
                    <h2 class="text-dark mb-3">E-waste Completion Report</h2>
                    <div class="row">
                        <div class="col-md-6">
                            <?php if (!empty($company->name)): ?>
                                <p><strong>Name:</strong> <?php echo esc_html($company->name); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($company->uniqid)): ?>
                                <p><strong>Uniq ID:</strong> <?php echo esc_html($company->uniqid); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($company->contact_person) || !empty($company->contact_designation)): ?>
                                <p>
                                    <strong>Contact:</strong>
                                    <?php if (!empty($company->contact_person)) echo esc_html($company->contact_person); ?>
                                    <?php if (!empty($company->contact_person) && !empty($company->contact_designation)) echo ' (' . esc_html($company->contact_designation) . ')'; ?>
                                    <?php if (empty($company->contact_person) && !empty($company->contact_designation)) echo esc_html($company->contact_designation); ?>
                                </p>
                            <?php endif; ?>
                            <?php if (!empty($company->contact_email)): ?>
                                <p><strong>Email:</strong> <?php echo esc_html($company->contact_email); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($company->contact_phone)): ?>
                                <p><strong>Phone:</strong> <?php echo esc_html($company->contact_phone); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- E-waste Info -->
                <div class="col-md-12">
                    <h4 class="text-primary mb-3">E-waste Information</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <?php if (!empty($recycle->metal_composition_date) && $recycle->metal_composition_date !== '0000-00-00'): ?>
                                <p><strong>Date:</strong> <?php echo esc_html(rm_format_date($recycle->metal_composition_date)); ?></p>
                            <?php endif; ?>
                            <p><strong>Name:</strong> <?php echo esc_html($recycle->name ?: '-'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Weight (Kg):</strong>
                                <?php echo esc_html($ewaste ? ($ewaste->weight_kg ? number_format((float)$ewaste->weight_kg, 2) : 0) : 0); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Items -->
                <div class="col-md-12">
                    <h5 class="text-secondary mb-3">Metal Composition Items</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50%">Description</th>
                                    <th style="width: 15%">Quantity</th>
                                    <th style="width: 20%">Weight (Kg)</th>
                                    <th style="width: 15%">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($rows): foreach ($rows as $it): ?>
                                    <tr>
                                        <td><?php echo esc_html($it->description); ?></td>
                                        <td><?php echo esc_html($it->quantity); ?></td>
                                        <td><?php echo esc_html(number_format((float)$it->weight_kg, 2)); ?></td>
                                        <td><?php echo esc_html($it->remark); ?></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="4" class="text-center text-muted">No items found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if ($rows): ?>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Total Weight:</th>
                                    <th><?php echo esc_html(number_format($totalWeight, 2)); ?></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php
    return;
}

status_header(404);
echo 'Not found';
