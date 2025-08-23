jQuery(function($){
  $('.rm-select2').each(function(){ if ($.fn.select2) $(this).select2(); });
  $('#rm-add-row').on('click', function(){
    var idx = $('#rm-items .rm-item-row').length;
    var row = '<div class="rm-item-row">      <input type="text" name="items['+idx+'][description]" placeholder="Description" style="width:25%"/>       <input type="number" name="items['+idx+'][quantity]" placeholder="Quantity" style="width:15%"/>       <input type="number" step="0.001" min="0" name="items['+idx+'][weight_kg]" placeholder="Weight (Kg)" style="width:15%"/>       <input type="text" name="items['+idx+'][remark]" placeholder="Remark" style="width:25%"/>       <button class="button rm-remove-row" type="button">&times;</button></div>';
    $('#rm-items').append(row);
  });
  $(document).on('click', '.rm-remove-row', function(){ $(this).closest('.rm-item-row').remove(); });
});
