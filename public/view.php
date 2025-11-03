<?php
if (! defined('ABSPATH')) { exit; }
global $wpdb;

$ewastes                = RM_Helpers::table('ewastes');
$companies              = RM_Helpers::table('companies');
$metalCompositions      = RM_Helpers::table('metal_compositions');
$metalCompositionItems  = RM_Helpers::table('metal_composition_items');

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Metal Compositions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://jsmrecyclingltd.com/wp-content/uploads/2024/09/cropped-logo-3-32x32.png" sizes="32x32" />
    <link rel="icon" href="https://jsmrecyclingltd.com/wp-content/uploads/2024/09/cropped-logo-3-192x192.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="https://jsmrecyclingltd.com/wp-content/uploads/2024/09/cropped-logo-3-180x180.png" />
    <meta name="msapplication-TileImage" content="https://jsmrecyclingltd.com/wp-content/uploads/2024/09/cropped-logo-3-270x270.png" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php
// -------------------------------------------------------------
// LIST VIEW: /metal_compositions/{company}
// -------------------------------------------------------------
if ($companySlug && ! $metalCompositionSlug) {
    $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE slug=%s", $companySlug));
    if (! $company) {
        http_response_code(404);
        echo '<div class="container my-5"><h2 class="text-danger">Not Found</h2></div>';
        exit;
    }

    $metalCompositions = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $metalCompositions WHERE company_id=%d ORDER BY metal_composition_date DESC",
        $company->id
    ));
?>
<div class="container rm-public my-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="mb-4 text-primary">Metal Compositions for <?php echo esc_html($company->name) ?></h2>
            <?php if ($metalCompositions): ?>
                <div class="list-group shadow-sm">
                    <?php foreach ($metalCompositions as $metalComposition):
                        $url = home_url('/metal_compositions/' . $company->slug . '/' . $metalComposition->slug);
                    ?>
                    <a href="<?php echo esc_url($url) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span class="fw-semibold"><?php echo esc_html($metalComposition->name ?: '-') ?></span>
                        <small class="text-muted"><?php echo esc_html(rm_format_date($metalComposition->metal_composition_date)) ?></small>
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
    exit;
}

// -------------------------------------------------------------
// DETAIL VIEW: /metal_compositions/{company}/{metalComposition}
// -------------------------------------------------------------
if ($companySlug && $metalCompositionSlug) {
    $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE slug=%s", $companySlug));
    $metalComposition = $wpdb->get_row($wpdb->prepare("SELECT * FROM $metalCompositions WHERE slug=%s", $metalCompositionSlug));

    if (! $company || ! $metalComposition || $metalComposition->company_id != $company->id) {
        http_response_code(404);
        echo '<div class="container my-5"><h2 class="text-danger">Not Found</h2></div>';
        exit;
    }

    $ewaste  = $wpdb->get_row($wpdb->prepare("SELECT * FROM $ewastes WHERE id=%d", $metalComposition->ewaste_id));
    $metalCompositionItems = $wpdb->get_results($wpdb->prepare("SELECT * FROM $metalCompositionItems WHERE metal_composition_id=%d ORDER BY id DESC", $metalComposition->id));

    $totalWeight = 0;
    if ($metalCompositionItems) {
        foreach ($metalCompositionItems as $metalCompositionItem) {
            $totalWeight += floatval($metalCompositionItem->weight_kg);
        }
    }
?>
<style>
.ewaste-report img.logo{
    width: 50%;
}
</style>

<div class="container rm-public my-4 ewaste-report">
    <div class="card shadow-lg border-0">
        <div class="card-body">
            <div class="row g-4">

                <!-- Company Info -->
                <div class="col-md-12">
                    <div class="d-flex justify-content-center">
                        <img src="https://jsmrecyclingltd.com/wp-content/uploads/2025/10/c2ff4672-2896-4aff-87a2-3883d4597469.jpg" class="img-fluid logo" >
                    </div>
                    <h2 class="text-dark mb-3 text-dark mb-3 text-center">E-waste Completion Report</h2>
                    <div class="row">
                        
                        <div class="col-md-6">
                            <?php if (!empty($company->name)): ?>
                                <p class="mb-0"><strong>Name:</strong> <?php echo esc_html($company->name); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($company->uniqid)): ?>
                                <p class="mb-0"><strong>Uniq ID:</strong> <?php echo esc_html($company->uniqid); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($company->contact_person) || !empty($company->contact_designation)): ?>
                                <p class="mb-0">
                                    <strong>Contact:</strong>
                                    <?php if (!empty($company->contact_person)) echo esc_html($company->contact_person); ?>
                                    <?php if (!empty($company->contact_person) && !empty($company->contact_designation)) echo ' (' . esc_html($company->contact_designation) . ')'; ?>
                                    <?php if (empty($company->contact_person) && !empty($company->contact_designation)) echo esc_html($company->contact_designation); ?>
                                </p>
                            <?php endif; ?>
                            <?php if (!empty($company->contact_email)): ?>
                                <p class="mb-0"><strong>Email:</strong> <?php echo esc_html($company->contact_email); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($company->contact_phone)): ?>
                                <p class="mb-0"><strong>Phone:</strong> <?php echo esc_html($company->contact_phone); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- E-waste Info -->
                <div class="col-md-12">
                    <h4 class="text-secondary mb-3">E-waste Information</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <?php if (!empty($metalComposition->metal_composition_date) && $metalComposition->metal_composition_date !== '0000-00-00'): ?>
                                <p class="mb-0"><strong>Date:</strong> <?php echo esc_html(rm_format_date($metalComposition->metal_composition_date)); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-12">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <p class="mb-0"><strong>Name:</strong> <?php echo esc_html($ewaste ? ($ewaste->name ?: '-') : '-'); ?></p>
                                    <p class="mb-0"><strong>Description:</strong> <?php echo esc_html($ewaste ? ($ewaste->description ?: '-') : '-'); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-0"><strong>Lot number:</strong> <?php echo esc_html($ewaste ? ($ewaste->lot_number ?: '-') : '-'); ?></p>
                                    <p class="mb-0"><strong>Weight (Kg):</strong>
                                        <?php echo esc_html($ewaste ? ($ewaste->weight_kg ? number_format((float)$ewaste->weight_kg, 2) : 0) : 0); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Items -->
                <div class="col-md-12">
                    <h5 class="text-secondary mb-3">Metal Composition Items</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">SL</th>
                                    <th style="width: 45%">Description</th>
                                    <th style="width: 15%">Quantity</th>
                                    <th style="width: 20%">Weight (Kg)</th>
                                    <th style="width: 15%">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $loopIndex = 1;
                                    if ($metalCompositionItems):
                                        foreach ($metalCompositionItems as $metalCompositionItem):
                                ?>
                                    <tr>
                                        <td><?php echo esc_html($loopIndex); ?></td>
                                        <td><?php echo esc_html($metalCompositionItem->description); ?></td>
                                        <td><?php echo esc_html($metalCompositionItem->quantity); ?></td>
                                        <td><?php echo esc_html(number_format((float)$metalCompositionItem->weight_kg, 2)); ?></td>
                                        <td><?php echo esc_html($metalCompositionItem->remark); ?></td>
                                    </tr>
                                <?php
                                        $loopIndex++;
                                        endforeach;
                                    else:
                                ?>
                                    <tr><td colspan="5" class="text-center text-muted">No items found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if ($metalCompositionItems): ?>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">Total Weight:</th>
                                        <th colspan="2"><?php echo esc_html(number_format($totalWeight, 2)); ?></th>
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
    exit;
}

// Default 404
http_response_code(404);
?>
<div class="container my-5">
    <h2 class="text-danger">Not Found</h2>
</div>

</body>
</html>
