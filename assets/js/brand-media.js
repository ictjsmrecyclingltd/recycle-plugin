jQuery(document).ready(function ($) {
    var mediaUploader;

    $('#brand_thumbnail_upload').click(function (e) {
        e.preventDefault();

        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Brand Thumbnail',
            button: { text: 'Choose Image' },
            multiple: false,
        });

        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#brand_thumbnail').val(attachment.id);
            $('#brand_thumbnail_preview').html('<img src="' + attachment.url + '" style="max-width:150px;height:auto;">');
        });

        mediaUploader.open();
    });

    $('#brand_thumbnail_remove').click(function (e) {
        e.preventDefault();
        $('#brand_thumbnail').val('');
        $('#brand_thumbnail_preview').html('');
    });
});
