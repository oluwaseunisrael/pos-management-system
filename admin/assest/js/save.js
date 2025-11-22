$(document).ready(function(){
    $(document).on('click', '#saveorder', function() {
        var data = {
            'saveorder': true
        };
        $.ajax({
            type: "post",
            url: "order-code.php",
            data: data,
            success: function(response) {
                var res = JSON.parse(response);
                if (res.status == 200) {
                    Swal.fire(res.message, res.message, res.status_type);
                    $('#orderplacesuccessmessage').text(res.message);
                    $('#addSuccessModal').modal('show');
                } else {
                    Swal.fire(res.message, res.message, res.status_type);
                }
            }
        });
    });
});


