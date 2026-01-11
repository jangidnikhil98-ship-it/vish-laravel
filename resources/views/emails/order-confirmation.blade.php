<h2>Thank you for your order!</h2>

<p><strong>Order ID:</strong> {{ $order->order_number }}</p>
<p><strong>Total:</strong> ₹{{ number_format($order->grand_total, 2) }}</p>

<p>Your order is confirmed and is being processed.</p>

<p>– Vishwakarma Gifts</p>
