<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding:20px;">
    <tr>
        <td align="center">

            <!-- Email container -->
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:6px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td align="center" style="padding:20px; background:#1e1e1e;">
                        <img src="{{ asset('img/frontend/logo.png') }}"
                             alt="Vishwakarma Gifts"
                             style="max-width:160px; margin-bottom:10px;">
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:30px; color:#333333;">

                        <h2 style="margin-top:0; color:#1e1e1e;">
                            Thank you for your order!
                        </h2>

                        <p style="font-size:15px; line-height:1.6;">
                            Hi <strong>{{ $order->shipping->first_name }}</strong>,
                        </p>

                        <p style="font-size:15px; line-height:1.6;">
                            Your order has been successfully placed and is now being processed.
                        </p>

                        <!-- Order summary -->
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="border:1px solid #e0e0e0; margin:20px 0;">

                            <tr style="background:#f8f8f8;">
                                <td style="padding:10px; font-weight:bold;">Order ID</td>
                                <td style="padding:10px;">{{ $order->order_number }}</td>
                            </tr>

                            <tr>
                                <td style="padding:10px; font-weight:bold;">Order Total</td>
                                <td style="padding:10px;">₹{{ number_format($order->grand_total, 2) }}</td>
                            </tr>

                            <tr style="background:#f8f8f8;">
                                <td style="padding:10px; font-weight:bold;">Payment Status</td>
                                <td style="padding:10px; text-transform:capitalize;">
                                    {{ $order->payment_status }}
                                </td>
                            </tr>
                        </table>

                        <p style="font-size:14px; color:#666666;">
                            We’ll notify you once your order is shipped.
                        </p>

                        <p style="font-size:14px;">
                            If you have any questions, reply to this email or contact us at  
                            <a href="mailto:giftsvishwakarma@gmail.com"
                               style="color:#e63946; text-decoration:none;">
                               giftsvishwakarma@gmail.com
                            </a>
                        </p>

                        <p style="margin-top:30px;">
                            Regards,<br>
                            <strong>Vishwakarma Gifts</strong>
                        </p>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center"
                        style="padding:15px; background:#f0f0f0; font-size:12px; color:#777;">
                        © {{ date('Y') }} Vishwakarma Gifts. All rights reserved.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
