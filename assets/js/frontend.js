jQuery(document).ready(function ($) {
    // Init select2 (if any in frontend - optional)

    // Handle search form submit
    $('#rm-search-form').on('submit', function (e) {
        e.preventDefault();

        var trackingCode = $('#tracking_code').val().trim();
        if (!trackingCode) return;

        $('#rm-search-results').html('<p>Loading...</p>');

        $.ajax({
            url: RM_Ajax.ajax_url,
            method: 'GET',
            data: {
                action: 'rm_search_seller',
                nonce: RM_Ajax.nonce,
                tracking_code: trackingCode,
                paged: 1,
            },
            success: function (res) {
                if (res.success) {
                    renderSellerResults(res.data);
                } else {
                    $('#rm-search-results').html('<div class="alert alert-danger">' + res.data + '</div>');
                }
            },
            error: function () {
                $('#rm-search-results').html('<div class="alert alert-danger">Error occurred, try again.</div>');
            },
        });
    });

    // Render seller info and recycles with pagination
    function renderSellerResults(data) {
        var html = '<div class="card mb-3"><div class="card-body">';
        html += '<h4>' + escapeHtml(data.seller.name) + '</h4>';
        if (data.seller.thumbnail_url) {
            html += '<img src="' + data.seller.thumbnail_url + '" style="max-width:150px;height:auto;" class="mb-2">';
        }
        html += '<p>' + escapeHtml(data.seller.description) + '</p>';
        html += '<p><strong>Tracking Code:</strong> ' + escapeHtml(data.seller.tracking_code) + '</p>';
        if (data.seller.website) html += '<p><strong>Website:</strong> <a href="' + escapeHtml(data.seller.website) + '" target="_blank">' + escapeHtml(data.seller.website) + '</a></p>';
        if (data.seller.email) html += '<p><strong>Email:</strong> ' + escapeHtml(data.seller.email) + '</p>';
        if (data.seller.phone) html += '<p><strong>Phone:</strong> ' + escapeHtml(data.seller.phone) + '</p>';

        html += '</div></div>';

        if (data.recycles.length) {
            html += '<h5>Recycle List</h5><ul class="list-group mb-3" id="rm-recycle-list">';
            data.recycles.forEach(function (recycle) {
                html += '<li class="list-group-item"><a href="#" class="rm-recycle-detail-link" data-id="' + recycle.ID + '">' + escapeHtml(recycle.title) + '</a></li>';
            });
            html += '</ul>';

            if (data.max_num_pages > 1) {
                html += '<nav><ul class="pagination" id="rm-pagination">';
                for (var i = 1; i <= data.max_num_pages; i++) {
                    html += '<li class="page-item ' + (i === data.current_page ? 'active' : '') + '"><a href="#" class="page-link" data-page="' + i + '">' + i + '</a></li>';
                }
                html += '</ul></nav>';
            }
        } else {
            html += '<p>No Recycles found for this seller.</p>';
        }

        $('#rm-search-results').html(html);
    }

    // Pagination click
    $(document).on('click', '#rm-pagination .page-link', function (e) {
        e.preventDefault();
        var page = parseInt($(this).data('page'));
        var trackingCode = $('#tracking_code').val().trim();
        if (!trackingCode) return;

        $('#rm-search-results').html('<p>Loading...</p>');

        $.ajax({
            url: RM_Ajax.ajax_url,
            method: 'GET',
            data: {
                action: 'rm_search_seller',
                nonce: RM_Ajax.nonce,
                tracking_code: trackingCode,
                paged: page,
            },
            success: function (res) {
                if (res.success) {
                    renderSellerResults(res.data);
                } else {
                    $('#rm-search-results').html('<div class="alert alert-danger">' + res.data + '</div>');
                }
            },
            error: function () {
                $('#rm-search-results').html('<div class="alert alert-danger">Error occurred, try again.</div>');
            },
        });
    });

    // Click recycle detail link to show modal with ajax content
    $(document).on('click', '.rm-recycle-detail-link', function (e) {
        e.preventDefault();
        var recycleId = $(this).data('id');

        $('#rm-recycle-details-content').html('<p>Loading...</p>');
        $('#rm-recycle-details-modal').modal('show');

        $.ajax({
            url: RM_Ajax.ajax_url,
            method: 'GET',
            data: {
                action: 'rm_get_recycle_detail',
                nonce: RM_Ajax.nonce,
                recycle_id: recycleId,
            },
            success: function (res) {
                if (res.success) {
                    $('#rm-recycle-details-content').html(res.data.content);
                } else {
                    $('#rm-recycle-details-content').html('<div class="alert alert-danger">' + res.data + '</div>');
                }
            },
            error: function () {
                $('#rm-recycle-details-content').html('<div class="alert alert-danger">Error occurred, try again.</div>');
            },
        });
    });

    // Utility function to escape HTML (simple)
    function escapeHtml(text) {
        return $('<div>').text(text).html();
    }
});
