jQuery(function($){
    $('#rm-add-item').on('click', function(){
        var html = '<div class="rm-item row g-2 align-items-end mb-2">\n' +
            '<div class="col-md-5"><label class="form-label">Description</label><textarea name="item_description[]" class="form-control"></textarea></div>\n' +
            '<div class="col-md-2"><label class="form-label">Quantity*</label><input name="item_quantity[]" type="number" class="form-control" value="1" required/></div>\n' +
            '<div class="col-md-2"><label class="form-label">Weight (Kg)*</label><input name="item_weight[]" type="number" step="0.001" min="0" class="form-control" value="0" required/></div>\n' +
            '<div class="col-md-2"><label class="form-label">Remark</label><input name="item_remark[]" type="text" class="form-control"/></div>\n' +
            '<div class="col-md-1"><button type="button" class="button rm-remove-item">-</button></div>\n' +
            '</div>';
        $('#rm-items').append(html);
    });

    $(document).on('click', '.rm-remove-item', function(){
        $(this).closest('.rm-item').remove();
    });
});
