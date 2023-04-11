jQuery(document).ready(function ($) {
    function media_upload(button_class) {
        $("body").on("click", button_class, function (e) {
            e.preventDefault();

            var button = $(this);
            var widget_id = button.data("widget_id");
            var custom_uploader = wp.media({
                title: "Select an Image",
                library: {
                    type: "image",
                },
                button: {
                    text: "Use this Image",
                },
                multiple: false,
            });

            custom_uploader.on("select", function () {
                var attachment = custom_uploader
                    .state()
                    .get("selection")
                    .first()
                    .toJSON();
                $("#icon-" + widget_id).val(attachment.id);
                $("#icon-preview-" + widget_id)
                    .attr("src", attachment.url)
                    .css("display", "block");
                $("#icon-" + widget_id)
                    .val(attachment.id)
                    .trigger("change");
            });

            custom_uploader.open();
        });
    }

    media_upload(".custom_media_button.button");
});
