$(document).ready(function(){
    $(document).on('click', '.proceedToPlace', function(e){
        e.preventDefault(); // Prevent the default form submission

        var payment_mode = $('#payment_mode').val();
        var phones = $('#phone').val();

        if (payment_mode === '') {
            Swal.fire("Select payment mode", "Select your payment mode", "warning");
            return false;
        }

        if (phones === '' || !$.isNumeric(phones)) {
            Swal.fire("Invalid number", "Please enter a valid phone number", "warning");
            return false;
        }

        var datas = {
            'proceedToPlace': true,
            'phones': phones,
            'payment_mode': payment_mode,
        };

        $.ajax({
            type: "post",
            url: "order-code.php",
            data: datas,
            success: function(response) {
                var res = JSON.parse(response);

                if (res.status == 200) {
                    window.location.href = "summary-order.php";
                } else if (res.status == 404) {
                    Swal.fire({
                        title: res.message,
                        text: res.message,
                        icon: res.status_type,
                        showCancelButton: true,
                        confirmButtonText: 'Add Customer',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                        	$('#customer_phone').val(phones);
                            $('#addCustomerModal').modal('show');
                            console.log('Pop the customer add Model');
                        }
                    });
                } else {
                    Swal.fire(res.message, res.message, res.status_type);
                }
            }
        });
    });
});
