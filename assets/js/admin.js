jQuery(document).ready(function ($) {
    // Init select2 for seller and brand select in Recycle CPT meta box
    $('#recycle_seller, #recycle_brand').select2({
        ajax: {
            url: ajaxurl,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    action: 'rm_search_terms',
                    q: params.term,
                    taxonomy: this[0].id === 'recycle_seller' ? 'seller' : 'brand',
                    nonce: rm_admin.nonce,
                };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true,
        },
        minimumInputLength: 1,
        placeholder: 'Search...',
        allowClear: true,
    });
});
