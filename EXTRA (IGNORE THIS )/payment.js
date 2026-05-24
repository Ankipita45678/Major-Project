document.getElementById('pay-button').onclick = function(e){
    var options = {
        "key": "rzp_test_IzBKT6beSQGqNg", // Replace with your Razorpay key ID
        "amount": "50000", // Amount is in currency subunits. 50000 = ₹500.00
        "currency": "INR",
        "name": "Medispheree",
        "description": "Test Transaction",
        "image": "https://your-logo-url.png", // Optional
        "handler": function (response){
            alert("Payment successful! Payment ID: " + response.razorpay_payment_id);
        },

        "theme": {
            "color": "#3399cc"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
    e.preventDefault();
}
