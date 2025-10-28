<!-- index.php  -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $(document).ready(function(){
        $(".checkout-btn").on("click", function(e){
            console.log("Checkout button clicked!"); // Debugging statement
            var amount = parseInt($(this).attr('data-amount'));
            var productid = $(this).attr('data-productid');
            var productname = $(this).attr('data-productname');

            console.log("Amount:", amount); // Debugging statement
            console.log("Product ID:", productid); // Debugging statement
            console.log("Product Name:", productname); // Debugging statement

            // Ensure that amount is in integer paise format
            amount = amount * 100;

            console.log("Amount in paise:", amount); // Debugging statement

            var options = {
                "key": "rzp_test_3i3o5utJPrMr8z",
                "amount": amount,
                "name": "Car-Mechanic",
                "description": productname,
                "image": "https://example.com/your_logo",
                "handler": function (response) {
                    var paymentid = response.razorpay_payment_id;

                    $.ajax({
                        url:"payment-process.php",
                        type:"POST",
                        data:{product_id:productid,payment_id:paymentid},
                        success:function(finalresponse){
                            if(finalresponse == 'done'){
                                window.location.href = "http://localhost/dashboard/car-mechanic/loginsystem/php/razorpay/index.php/success.php";
                            }
                            else{
                                alert("Payment processing failed. Please check console.log for errors.");
                                console.log(finalresponse);
                            }
                        }
                    });
                },
                "theme": {
                    "color": "#3399cc"
                }
            };

            var rzp1 = new Razorpay(options);
            rzp1.open();
            e.preventDefault();
        });
    });
</script>
