<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Notification</title>
    <!--[if mso]>
    <noscript>
        <xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml>
    </noscript>
    <![endif]-->
    <style>
        body,table,td,a{-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;}
        table,td{mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse!important;}
        img{-ms-interpolation-mode:bicubic;border:0;height:auto;line-height:100%;outline:none;text-decoration:none;}
        @media only screen and (max-width:620px){
            .email-body{padding:20px 0!important;}
            .email-container{width:100%!important;border-radius:0!important;}
            .pad-sides{padding-left:20px!important;padding-right:20px!important;}
            .stack-col{display:block!important;width:100%!important;}
            .hide-mobile{display:none!important;}
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#f0ece4;font-family:'Georgia',serif;">

<table border="0" cellpadding="0" cellspacing="0" width="100%" class="email-body" style="background-color:#f0ece4;padding:48px 20px;">
    <tr>
        <td align="center">

            <!-- ═══════════════════════════════════
                 MAIN CONTAINER
            ═══════════════════════════════════ -->
            <table border="0" cellpadding="0" cellspacing="0" width="600" class="email-container"
                   style="max-width:600px;width:100%;background-color:#ffffff;border-radius:4px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,.10);">

                <!-- ── TOP GOLD LINE ── -->
                <tr>
                    <td style="height:3px;background:linear-gradient(to right,#8B6914,#d4a843,#f0d080,#d4a843,#8B6914);font-size:0;line-height:0;">&nbsp;</td>
                </tr>

                <!-- ── HEADER ── -->
                <tr>
                    @if ($mailData['userType'] == 'customer')
                        <td align="center"
                            style="background-color:#0f0d0a;padding:48px 40px 40px;text-align:center;position:relative;">

                            <!-- small eyebrow -->
                            <p style="margin:0 0 12px 0;color:#c9a96e;font-family:'Georgia',serif;font-size:11px;font-weight:normal;letter-spacing:3px;text-transform:uppercase;">
                                ✦ &nbsp; Order Confirmed &nbsp; ✦
                            </p>

                            <h1 style="margin:0 0 10px 0;color:#ffffff;font-family:'Georgia',serif;font-size:32px;font-weight:normal;font-style:italic;letter-spacing:-0.5px;line-height:1.15;">
                                Thank You for<br>Your Order
                            </h1>

                            <p style="margin:0;color:rgba(255,255,255,.4);font-family:Helvetica,Arial,sans-serif;font-size:13px;font-weight:normal;line-height:1.6;">
                                We've received your request and are processing it now.
                            </p>

                            <!-- decorative line -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-top:24px;">
                                <tr>
                                    <td style="height:1px;background:rgba(201,169,110,.2);font-size:0;line-height:0;">&nbsp;</td>
                                </tr>
                            </table>

                        </td>
                    @else
                        <td align="center"
                            style="background-color:#0f0d0a;padding:48px 40px 40px;text-align:center;">

                            <p style="margin:0 0 12px 0;color:#c9a96e;font-family:Helvetica,Arial,sans-serif;font-size:11px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;">
                                ✦ &nbsp; New Order &nbsp; ✦
                            </p>

                            <h1 style="margin:0 0 10px 0;color:#ffffff;font-family:'Georgia',serif;font-size:32px;font-weight:normal;font-style:italic;line-height:1.15;">
                                New Order Received
                            </h1>

                            <p style="margin:0;color:rgba(255,255,255,.4);font-family:Helvetica,Arial,sans-serif;font-size:13px;font-weight:normal;line-height:1.6;">
                                An order has just been placed on your store.
                            </p>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-top:24px;">
                                <tr>
                                    <td style="height:1px;background:rgba(201,169,110,.2);font-size:0;line-height:0;">&nbsp;</td>
                                </tr>
                            </table>
                        </td>
                    @endif
                </tr>

                <!-- ── ORDER META ROW ── -->
                <tr>
                    <td style="padding:24px 40px 0;" class="pad-sides">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td style="color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:13px;font-weight:bold;letter-spacing:.5px;">
                                    ORDER
                                    <span style="color:#c9a96e;font-family:'Georgia',serif;font-style:italic;font-size:15px;font-weight:normal;">
                                        #{{ $mailData['order']->id }}
                                    </span>
                                </td>
                                <td align="right" style="color:#9a8e7a;font-family:Helvetica,Arial,sans-serif;font-size:12px;">
                                    {{ $mailData['order']->created_at ? $mailData['order']->created_at->format('F d, Y') : date('F d, Y') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- gold thin line after meta -->
                <tr>
                    <td style="padding:16px 40px 0;" class="pad-sides">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr><td style="height:1px;background:#e8dece;font-size:0;line-height:0;">&nbsp;</td></tr>
                        </table>
                    </td>
                </tr>

                <!-- ── ADDRESS BLOCK ── -->
                <tr>
                    <td style="padding:24px 40px;" class="pad-sides">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%"
                               style="background-color:#f9f5ef;border-left:3px solid #c9a96e;">
                            <tr>
                                <td style="padding:16px 20px;">
                                    <!-- label -->
                                    <p style="margin:0 0 10px 0;color:#c9a96e;font-family:Helvetica,Arial,sans-serif;font-size:10px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;">
                                        {{ $mailData['userType'] == 'customer' ? 'Shipping Address' : 'Customer & Delivery Info' }}
                                    </p>
                                    <!-- name -->
                                    <p style="margin:0 0 6px 0;color:#0f0d0a;font-family:'Georgia',serif;font-size:15px;font-style:italic;">
                                        {{ $mailData['order']->first_name }} {{ $mailData['order']->last_name }}
                                    </p>
                                    <!-- address lines -->
                                    <p style="margin:0;color:#5a4e3c;font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:20px;">
                                        {{ $mailData['order']->address }}
                                        @if(!empty($mailData['order']->apartment))
                                            , {{ $mailData['order']->apartment }}
                                        @endif
                                        <br>
                                        {{ $mailData['order']->city }}, {{ $mailData['order']->state }} {{ $mailData['order']->zip }}
                                    </p>
                                    @if ($mailData['userType'] != 'customer')
                                        <p style="margin:8px 0 0;color:#5a4e3c;font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:22px;">
                                            <span style="color:#9a8e7a;">Email:</span> {{ $mailData['order']->email }}<br>
                                            <span style="color:#9a8e7a;">Phone:</span> {{ $mailData['order']->mobile }}
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- ── ITEMS TABLE ── -->
                <tr>
                    <td style="padding:0 40px 8px;" class="pad-sides">

                        <!-- Section label -->
                        <p style="margin:0 0 14px 0;color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:10px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;">
                            Order Items
                        </p>

                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <!-- thead -->
                            <tr style="border-bottom:2px solid #0f0d0a;">
                                <td style="padding:0 0 10px;color:#9a8e7a;font-family:Helvetica,Arial,sans-serif;font-size:10px;font-weight:bold;text-transform:uppercase;letter-spacing:1.5px;">
                                    Product
                                </td>
                                <td align="right" width="80" style="padding:0 0 10px;color:#9a8e7a;font-family:Helvetica,Arial,sans-serif;font-size:10px;font-weight:bold;text-transform:uppercase;letter-spacing:1.5px;">
                                    Price
                                </td>
                                <td align="center" width="50" style="padding:0 0 10px;color:#9a8e7a;font-family:Helvetica,Arial,sans-serif;font-size:10px;font-weight:bold;text-transform:uppercase;letter-spacing:1.5px;">
                                    Qty
                                </td>
                                <td align="right" width="90" style="padding:0 0 10px;color:#9a8e7a;font-family:Helvetica,Arial,sans-serif;font-size:10px;font-weight:bold;text-transform:uppercase;letter-spacing:1.5px;">
                                    Total
                                </td>
                            </tr>

                            @foreach ($mailData['order']->items as $item)
                            <tr style="border-bottom:1px solid #f0ece4;">
                                <td style="padding:14px 0;color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:14px;font-weight:500;line-height:1.4;">
                                    {{ $item->name }}
                                </td>
                                <td align="right" style="padding:14px 0;color:#5a4e3c;font-family:Helvetica,Arial,sans-serif;font-size:13px;white-space:nowrap;">
                                    Rs.&nbsp;{{ number_format($item->price, 2) }}
                                </td>
                                <td align="center" style="padding:14px 0;color:#5a4e3c;font-family:Helvetica,Arial,sans-serif;font-size:13px;">
                                    {{ $item->quantity }}
                                </td>
                                <td align="right" style="padding:14px 0;color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:14px;font-weight:600;white-space:nowrap;">
                                    Rs.&nbsp;{{ number_format($item->total, 2) }}
                                </td>
                            </tr>
                            @endforeach

                            <!-- subtotal -->
                            <tr>
                                <td colspan="2" style="padding:18px 0 6px;">&nbsp;</td>
                                <td align="right" colspan="1" style="padding:18px 8px 6px 0;color:#5a4e3c;font-family:Helvetica,Arial,sans-serif;font-size:13px;">
                                    Subtotal:
                                </td>
                                <td align="right" style="padding:18px 0 6px;color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:13px;font-weight:600;white-space:nowrap;">
                                    Rs.&nbsp;{{ number_format($mailData['order']->subtotal, 2) }}
                                </td>
                            </tr>

                            @if (!empty($mailData['order']->discount) && $mailData['order']->discount > 0)
                            <tr>
                                <td colspan="2" style="padding:0;">&nbsp;</td>
                                <td align="right" style="padding:4px 8px 4px 0;color:#1a6644;font-family:Helvetica,Arial,sans-serif;font-size:13px;">
                                    Discount
                                    @if(!empty($mailData['order']->coupon_code))
                                        <span style="font-size:11px;color:#9a8e7a;">({{ $mailData['order']->coupon_code }})</span>
                                    @endif:
                                </td>
                                <td align="right" style="padding:4px 0;color:#1a6644;font-family:Helvetica,Arial,sans-serif;font-size:13px;font-weight:600;white-space:nowrap;">
                                    -Rs.&nbsp;{{ number_format($mailData['order']->discount, 2) }}
                                </td>
                            </tr>
                            @endif

                            <!-- shipping -->
                            <tr>
                                <td colspan="2" style="padding:0;">&nbsp;</td>
                                <td align="right" style="padding:4px 8px 4px 0;color:#5a4e3c;font-family:Helvetica,Arial,sans-serif;font-size:13px;">
                                    Shipping:
                                </td>
                                <td align="right" style="padding:4px 0;color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:13px;font-weight:600;white-space:nowrap;">
                                    Rs.&nbsp;{{ number_format($mailData['order']->shipping, 2) }}
                                </td>
                            </tr>

                            <!-- grand total row -->
                            <tr>
                                <td colspan="4" style="padding:16px 0 0;font-size:0;line-height:0;">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr><td style="height:1px;background:#0f0d0a;font-size:0;line-height:0;">&nbsp;</td></tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="padding:16px 0 0;">&nbsp;</td>
                                <td align="right" style="padding:16px 8px 0 0;color:#0f0d0a;font-family:Helvetica,Arial,sans-serif;font-size:14px;font-weight:bold;letter-spacing:.5px;text-transform:uppercase;">
                                    Grand Total:
                                </td>
                                <td align="right" style="padding:16px 0 0;color:#c9a96e;font-family:'Georgia',serif;font-size:22px;font-style:italic;font-weight:normal;white-space:nowrap;">
                                    Rs.&nbsp;{{ number_format($mailData['order']->grand_total, 2) }}
                                </td>
                            </tr>

                        </table>
                    </td>
                </tr>

                <!-- ── SPACER ── -->
                <tr><td style="height:32px;font-size:0;line-height:0;">&nbsp;</td></tr>

                <!-- ── FOOTER MESSAGE ── -->
                <tr>
                    <td style="background-color:#0f0d0a;padding:28px 40px;" class="pad-sides">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td align="center">
                                    <!-- gold ornament -->
                                    <p style="margin:0 0 12px;color:#c9a96e;font-family:Helvetica,Arial,sans-serif;font-size:16px;letter-spacing:6px;">
                                        · · ·
                                    </p>
                                    <p style="margin:0;color:rgba(255,255,255,.45);font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:22px;max-width:420px;">
                                        @if ($mailData['userType'] == 'customer')
                                            If you have any questions about your order, feel free to reply to this email or reach out to our support team. We're here to help.
                                        @else
                                            Log in to your admin dashboard to fulfil this order and update the shipment status for your customer.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- ── BOTTOM GOLD LINE ── -->
                <tr>
                    <td style="height:3px;background:linear-gradient(to right,#8B6914,#d4a843,#f0d080,#d4a843,#8B6914);font-size:0;line-height:0;">&nbsp;</td>
                </tr>

            </table>
            <!-- /MAIN CONTAINER -->

            <!-- ── COPYRIGHT ── -->
            <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width:600px;margin-top:20px;text-align:center;">
                <tr>
                    <td style="color:#9a8e7a;font-family:Helvetica,Arial,sans-serif;font-size:11px;letter-spacing:.5px;">
                        &copy; {{ date('Y') }} Your Company Name &nbsp;·&nbsp; All rights reserved.
                    </td>
                </tr>
            </table>

        </td>
    </tr>
</table>

</body>
</html>
