    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>
    <body>
        <form role="form" method="POST" id="payment-form" action="{{ route('frontend.supplier.makepayment') }}">
            @csrf
            <button type="button" id="join-now-btn">Join Now for $45</button>
        </form>

        <script>
            document.getElementById('join-now-btn').addEventListener('click', function () {
                const form = document.getElementById('payment-form');
                const url = form.action;
        
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ planType: 'monthly' }) // Add plan type dynamically
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = data.redirect_url; // Redirect to Stripe Checkout
                    } else {
                        alert(data.message); // Display error message
                    }
                })
                .catch(error => {
                    console.error('Payment failed:', error);
                });
            });
        </script>
    </body>
    </html>