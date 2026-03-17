jQuery(function ($) {


    function run(action, total) {

        let offset = 0;
        $("#progressbar").progressbar({
            value: 0
        });

        function step() {

            $.post(ItipCSVAjax.ajaxurl, {
                action: action,
                offset: offset,
                nonce: ItipCSVAjax.nonce
            }, function (response) {

                if (response.success) {

                    offset += response.data.processed;

                    let percent = Math.min(100, (offset / total) * 100);
                    $("#progressbar").progressbar("value", percent);

                    if (response.data.done) {
                        if (action === 'itip_csv_export') {
                            $("#download-area").html(
                                '<a class="button button-primary" href="' +
                                ItipCSVAjax.ajaxurl + '?action=itip_csv_download&nonce=' + ItipCSVAjax.nonce +
                                '">Download CSV</a>'
                            );
                        }
                    } else {
                        setTimeout(step, 2000);
                    }
                }
            });
        }

        step();
    }

    $("#start-export").click(function (e) {
        e.preventDefault();
        run('itip_csv_export', parseInt( $("#total-posts").val() ) );
    });

    $("#start-import").click(function(e){
        e.preventDefault();

        let file = $("#csv-file")[0].files[0];

        if ( ! file ) {
            alert("Please select CSV file");
            return;
        }

        let formData = new FormData();
        formData.append("action","itip_csv_import");
        formData.append("file", file);
        formData.append("nonce", ItipCSVAjax.nonce);
        $.ajax({
            url: ItipCSVAjax.ajaxurl,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){

                if (response.success) {
                    run("itip_csv_import", response.data.total);
                } else {
                    alert(response.data);
                }
            }
        });
    });

});


