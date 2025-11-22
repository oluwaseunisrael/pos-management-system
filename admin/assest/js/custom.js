$(document).ready(function(){
    alertify.set('notifier', 'position', 'top-right');

    $(document).on('click','.increment', function(){
        var $quantityInput = $(this).closest('.qtyBox').find('.qty');
        var productid = $(this).closest('.qtyBox').find('.prodId').val();
        var currentValue = parseInt($quantityInput.val());
        if (!isNaN(currentValue)) {
            var qtyVal = currentValue + 1;
            $quantityInput.val(qtyVal);
            quantityIncdec(productid, qtyVal);
        }
    });

    $(document).on('click','.decrement', function(){
        var $quantityInput = $(this).closest('.qtyBox').find('.qty');
        var productid = $(this).closest('.qtyBox').find('.prodId').val();
        var currentValue = parseInt($quantityInput.val());
        if (!isNaN(currentValue) && currentValue > 1) {
            var qtyVal = currentValue - 1;
            $quantityInput.val(qtyVal);
            quantityIncdec(productid, qtyVal);
        }
    });

    function quantityIncdec(prodId, qty){
        $.ajax({
            type: "POST",
            url: "order-code.php",
            data: {
                'productIncDec': true,
                'product_id': prodId,
                'quantity': qty
            },
            success: function(response){
                var res = JSON.parse(response);
                if (res.status == 200) {
                    $('#productArea').load(' #productContent');
                    alertify.success(res.message);
                } else {
                    alertify.error(res.message);
                }
            }
        });
    }
});

function printBillingArea() {
    var divcontent = document.getElementById("myBillingArea").innerHTML;
    var a = window.open('', '');
    a.document.write('<html><title>Point of Sale</title>');
    a.document.write('<body style="font-family: fangsong;">');
    a.document.write(divcontent);
    a.document.write('</body></html>');
    a.document.close();
    a.print();
}

window.jsPDF = window.jspdf.jsPDF;

function downloadPDF(invoiceNo) {
    var elementHTML = document.querySelector("#myBillingArea");
    var docPDF = new jsPDF();
    
    docPDF.html(elementHTML, {
        callback: function (doc) {
            doc.save(invoiceNo + '.pdf');
        },
        x: 15,
        y: 15,
        width: 170,
        windowWidth: 650
    });
}
