$(document).ready(function(){
    $(document).on('click', '.saveCustomer', function(){
        var customer_name = $('#customer_name').val();
        var customer_phone = $('#customer_phone').val();
        var customer_email = $('#customer_email').val();

        if (customer_name !== '' && customer_phone !== '') {
            if ($.isNumeric(customer_phone)) {
                var data = {
                    'saveCustomer': true,
                    'name': customer_name,
                    'phone': customer_phone,
                    'email': customer_email
                };

                $.ajax({
                    type: "post",
                    url: "order-code.php",
                    data: data,
                    success: function(response){
                        var res = JSON.parse(response);
                        if (res.status == 200) {
                            Swal.fire(res.message, res.message, res.status_type);
                            $('#addCustomerModal').modal('hide');
                        } else if (res.status == 422) {
                            Swal.fire(res.message, res.message, res.status_type);
                        } else {
                            Swal.fire(res.message, res.message, res.status_type);
                        }
                    }
                });
            } else {
                Swal.fire("Number is invalid", "", "warning");
            }
        } else {
            Swal.fire("Please fill required fields", "", "warning");
        }
    });
});
