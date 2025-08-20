jQuery(document).ready(function($){
    // dynamic add/remove for disposal items
    $('#rm-add-item').on('click', function(){
        var id = 'new_' + Date.now();
        var row = '<tr>' +
            '<td><input type="text" name="items['+id+'][description]"></td>' +
            '<td><input type="number" name="items['+id+'][quantity]"></td>' +
            '<td><input type="number" step="0.001" name="items['+id+'][weight]"></td>' +
            '<td><input type="text" name="items['+id+'][remark]"></td>' +
            '<td><button type="button" class="button rm-remove-item">Remove</button></td>' +
            '</tr>';
        $('#rm_items_table tbody').append(row);
    });

    $(document).on('click', '.rm-remove-item', function(){
        $(this).closest('tr').remove();
    });

    // init select2 for admin selects if present
    if ( $.fn.select2 ) {
        $('#rm_company_select').select2();
        $('#rm_metal_select').select2({
            ajax: {
                url: ajaxurl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        action: 'rm_select_metals',
                        nonce: rm_admin_ajax.nonce,
                        term: params.term,
                        page: params.page || 1,
                        company_id: $('#rm_company_select').val()
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results,
                        pagination: { more: data.pagination.more }
                    };
                },
                cache: true
            },
            minimumInputLength: 0,
        });

        $('#rm_company_select').on('change', function(){
            // clear metal select and trigger load via select2
            $('#rm_metal_select').val(null).trigger('change');
        });
    }
});
