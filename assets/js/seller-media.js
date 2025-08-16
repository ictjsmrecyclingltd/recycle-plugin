jQuery(document).ready(function ($) {
    var mediaUploader;

    $('#seller_thumbnail_upload').click(function (e) {
        e.preventDefault();

        // If the uploader object has already been created, reopen it
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        // Create the media uploader
        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Seller Thumbnail',
            button: { text: 'Choose Image' },
            multiple: false,
        });

        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#seller_thumbnail').val(attachment.id);
            $('#seller_thumbnail_preview').html('<img src="' + attachment.url + '" style="max-width:150px;height:auto;">');
        });

        mediaUploader.open();
    });

    $('#seller_thumbnail_remove').click(function (e) {
        e.preventDefault();
        $('#seller_thumbnail').val('');
        $('#seller_thumbnail_preview').html('');
    });
});
