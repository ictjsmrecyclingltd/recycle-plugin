jQuery(function($){
    $('.rm-select2').each(function(){
        if ($.fn.select2) {
            $(this).select2({ width: '100%' });
        }
    });
});
