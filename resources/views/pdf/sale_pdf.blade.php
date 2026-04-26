@php
    $pdfLocale = app()->getLocale();
    $isRtl = $pdfLocale === 'ar';
    // No colon in Arabic; English keeps colon after summary labels
    $rtlLabelSuffix = $isRtl ? '' : ':';
@endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Sale Invoice - {{$sale['Ref']}}</title>
    @php
        // Price formatting helper function (shared behavior with other PDFs)
        $priceFormat = $setting['price_format'] ?? null;
        function formatPrice($number, $decimals = 2, $priceFormat = null) {
            $number = (float) $number;
            $decimals = (int) $decimals;

            if (empty($priceFormat)) {
                return number_format($number, $decimals, '.', ',');
            }

            switch ($priceFormat) {
                case 'comma_dot':
                    return number_format($number, $decimals, '.', ',');
                case 'dot_comma':
                    return number_format($number, $decimals, ',', '.');
                case 'space_comma':
                    return number_format($number, $decimals, ',', ' ');
                default:
                    return number_format($number, $decimals, '.', ',');
            }
        }
        $sdpPillKeys = ['completed', 'paid', 'pending', 'unpaid', 'partial', 'received', 'ordered'];
        $statusKey = strtolower($sale['statut']);
        $sdpStatusPill = in_array($statusKey, $sdpPillKeys, true) ? $statusKey : 'default';
        $paymentKey = strtolower($sale['payment_status']);
        $sdpPaymentPill = in_array($paymentKey, $sdpPillKeys, true) ? $paymentKey : 'default';
    @endphp
    @php
        $pdfCssPath = public_path('css/pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
    @php
        $x = public_path('css/sale_pdf.css');
    @endphp
    @if (is_file($x) && is_readable($x))
        <style>{!! file_get_contents($x) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <!-- Header Section: in RTL, logo column appears on the right -->
    <table class="sdp-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sdp-cell-logo">
                @php
                    $logoSrc = null;
                    if (!empty($setting['logo'])) {
                        $logoPath = public_path(upload_path('settings').'/'.$setting['logo']);
                        if (file_exists($logoPath) && is_readable($logoPath)) {
                            $logoData = @file_get_contents($logoPath);
                            if ($logoData !== false) {
                                $logoB64 = base64_encode($logoData);
                                $logoExt = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
                                $logoMime = $logoExt === 'svg' ? 'image/svg+xml' : (in_array($logoExt, ['png','jpeg','jpg','gif','webp'], true) ? 'image/'.$logoExt : 'image/png');
                                if ($logoExt === 'jpg') { $logoMime = 'image/jpeg'; }
                                $logoSrc = 'data:'.$logoMime.';base64,'.$logoB64;
                            }
                        }
                    }
                @endphp
                @if($logoSrc)
                    <img src="{{ $logoSrc }}" alt="Logo" class="sdp-logo">
                @endif
            </td>
            <td class="sdp-cell-header">
                <div class="sdp-title">{{ __('pdf.sales_invoice') }}</div>
                <div class="sdp-ref-badge">{{$sale['Ref']}}</div>
                <table class="sdp-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="sdp-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sdp-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($sale['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                // Check if original date string contains time
                                $hasTime = strpos($sale['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $sale['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    // Preserve seconds if they exist
                                    if (preg_match('/:\d{2}:\d{2}/', $sale['date'])) {
                                        $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s');
                                    }
                                } else {
                                    $formattedDate = $dateTime->format($phpDateFormat);
                                }
                            @endphp
                            {{$formattedDate}}
                        </td>
                    </tr>
                    <tr>
                        <td class="sdp-meta-label">{{ __('pdf.invoice_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sdp-meta-value">{{$sale['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="sdp-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sdp-meta-value">
                            <span class="sdp-pill sdp-pill--{{ $sdpStatusPill }}">{{$sale['statut']}}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="sdp-meta-label">{{ __('pdf.payment') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sdp-meta-value">
                            <span class="sdp-pill sdp-pill--{{ $sdpPaymentPill }}">{{$sale['payment_status']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Divider -->
    <div class="sdp-divider"></div>

    <!-- Bill To / From Section: same as summary — RTL = value left, label right; LTR = label left, value right -->
    <table class="sdp-parties-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sdp-party-col">
                <div class="sdp-party-card">
                    <div class="sdp-party-card-hdr">
                        <div class="sdp-party-card-hdr-title">{{ __('pdf.bill_to') }}</div>
                    </div>
                    <div class="sdp-party-card-body">
                        <div class="sdp-party-name">{{$sale['client_name']}}</div>
                        <table class="sdp-kv-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            {{-- RTL: value LEFT, label RIGHT (like summary) --}}
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$sale['client_phone']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong></td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$sale['client_email']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong></td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$sale['client_adr']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong></td></tr>
                            @if($sale['client_tax'])
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$sale['client_tax']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.tax_no') }}{{ $isRtl ? '' : ':' }}</strong></td></tr>
                            @endif
                            @else
                            {{-- LTR: label left, value right --}}
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.phone') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$sale['client_phone']}}</td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.email') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$sale['client_email']}}</td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.address') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$sale['client_adr']}}</td></tr>
                            @if($sale['client_tax'])
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.tax_no') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$sale['client_tax']}}</td></tr>
                            @endif
                            @endif
                        </table>
                    </div>
                </div>
            </td>
            <td class="sdp-party-gap"></td>
            <td class="sdp-party-col">
                <div class="sdp-party-card">
                    <div class="sdp-party-card-hdr">
                        <div class="sdp-party-card-hdr-title">{{ __('pdf.from') }}</div>
                    </div>
                    <div class="sdp-party-card-body">
                        <div class="sdp-party-name">{{$setting['CompanyName']}}</div>
                        <table class="sdp-kv-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            {{-- RTL: value LEFT, label RIGHT (like summary) --}}
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$setting['CompanyPhone']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$setting['email']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-val-rtl-row">{{$setting['CompanyAdress']}}</td><td class="sdp-kv-cell sdp-kv-lbl-rtl-row"><strong class="sdp-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            {{-- LTR: label left, value right --}}
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.phone') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$setting['CompanyPhone']}}</td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.email') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$setting['email']}}</td></tr>
                            <tr><td class="sdp-kv-cell sdp-kv-lbl-ltr"><strong class="sdp-strong">{{ __('pdf.address') }}:</strong></td><td class="sdp-kv-cell sdp-kv-val-ltr">{{$setting['CompanyAdress']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Products Table: in RTL, columns order right-to-left -->
    <table class="sdp-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="sdp-items-thead">
                <th class="sdp-th-product">{{ __('pdf.product') }}</th>
                <th class="sdp-th-num">{{ __('pdf.price') }}</th>
                <th class="sdp-th-num">{{ __('pdf.qty') }}</th>
                <th class="sdp-th-num">{{ __('pdf.disc') }}</th>
                <th class="sdp-th-num">{{ __('pdf.tax') }}</th>
                <th class="sdp-th-num-last">{{ __('pdf.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($details as $detail)
            <tr class="sdp-item-row sdp-item-row--{{ $rowIndex % 2 == 0 ? 'a' : 'b' }}">
                <td class="sdp-item-cell">
                    <div class="sdp-item-name">{{$detail['name']}}</div>
                    <div class="sdp-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                    @if($detail['is_imei'] && $detail['imei_number'] !==null)
                        <div class="sdp-item-sn">{{ __('pdf.sn') }} {{$detail['imei_number']}}</div>
                    @endif
                </td>
                <td class="sdp-num-cell">{{formatPrice((float)$detail['price'], 2, $priceFormat)}}</td>
                <td class="sdp-num-cell">{{$detail['quantity']}} {{$detail['unitSale']}}</td>
                <td class="sdp-num-cell sdp-num-cell--disc">{{formatPrice((float)$detail['DiscountNet'], 2, $priceFormat)}}</td>
                <td class="sdp-num-cell">{{formatPrice((float)$detail['taxe'], 2, $priceFormat)}}</td>
                <td class="sdp-num-cell sdp-num-cell--total">{{formatPrice((float)$detail['total'], 2, $priceFormat)}}</td>
            </tr>
            @php $rowIndex++; @endphp
            @endforeach
        </tbody>
    </table>

    <!-- Summary Section: in RTL, summary box appears on the left (start) side -->
    <table class="sdp-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sdp-summary-spacer"></td>
            <td class="sdp-summary-wrap">
                @php
                    // Calculate subtotal from line items
                    $subtotal = 0;
                    foreach ($details as $detail) {
                        $subtotal += (float)$detail['total'];
                    }
                    $discountMethod = $sale['discount_Method'] ?? '2';
                    $discountValue = (float)$sale['discount'];
                    $manualDiscountAmount = $discountMethod === '1' ? $subtotal * ($discountValue / 100) : min($discountValue, $subtotal);
                @endphp
                <table class="sdp-sum-table" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    {{-- Arabic: amount LEFT, label RIGHT (no dir=rtl on table) --}}
                    <tr class="sdp-sum-row sdp-sum-row--alt">
                        <td class="sdp-sum-amt-rtl">{{$symbol}} {{formatPrice($subtotal, 2, $priceFormat)}}</td>
                        <td class="sdp-sum-lbl-rtl">{{ __('pdf.subtotal') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--plain">
                        <td class="sdp-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$sale['TaxNet'], 2, $priceFormat)}}</td>
                        <td class="sdp-sum-lbl-rtl">{{ __('pdf.order_tax') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--alt">
                        <td class="sdp-sum-amt-rtl sdp-sum-amt-rtl--disc">@if($discountMethod === '1')- {{number_format($discountValue, 2)}}% ({{$symbol}} {{formatPrice($manualDiscountAmount, 2, $priceFormat)}})@else - {{$symbol}} {{formatPrice($manualDiscountAmount, 2, $priceFormat)}}@endif</td>
                        <td class="sdp-sum-lbl-rtl">{{ __('pdf.discount') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @if(isset($sale['discount_from_points']) && (float)$sale['discount_from_points'] > 0)
                    <tr class="sdp-sum-row sdp-sum-row--alt">
                        <td class="sdp-sum-amt-rtl sdp-sum-amt-rtl--disc">- {{$symbol}} {{formatPrice((float)$sale['discount_from_points'], 2, $priceFormat)}}</td>
                        <td class="sdp-sum-lbl-rtl">{{ __('pdf.discount_from_points') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @endif
                    <tr class="sdp-sum-row sdp-sum-row--plain">
                        <td class="sdp-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$sale['shipping'], 2, $priceFormat)}}</td>
                        <td class="sdp-sum-lbl-rtl">{{ __('pdf.shipping') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--grand">
                        <td class="sdp-sum-grand-amt">{{$symbol}} {{formatPrice((float)$sale['GrandTotal'], 2, $priceFormat)}}</td>
                        <td class="sdp-sum-grand-lbl">{{ __('pdf.total_label') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--paid">
                        <td class="sdp-sum-paid-amt">{{$symbol}} {{formatPrice((float)$sale['paid_amount'], 2, $priceFormat)}}</td>
                        <td class="sdp-sum-paid-lbl">{{ __('pdf.paid_amount') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--due">
                        <td class="sdp-sum-due-amt">{{$symbol}} {{formatPrice((float)$sale['due'], 2, $priceFormat)}}</td>
                        <td class="sdp-sum-due-lbl">{{ __('pdf.amount_due') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @else
                    {{-- English: label left, amount right --}}
                    <tr class="sdp-sum-row sdp-sum-row--alt">
                        <td class="sdp-sum-lbl-ltr">{{ __('pdf.subtotal') }}</td>
                        <td class="sdp-sum-amt-ltr">{{$symbol}} {{formatPrice($subtotal, 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--plain">
                        <td class="sdp-sum-lbl-ltr">{{ __('pdf.order_tax') }}</td>
                        <td class="sdp-sum-amt-ltr">{{$symbol}} {{formatPrice((float)$sale['TaxNet'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--alt">
                        <td class="sdp-sum-lbl-ltr">{{ __('pdf.discount') }}</td>
                        <td class="sdp-sum-amt-ltr sdp-sum-amt-ltr--disc">@if($discountMethod === '1')- {{number_format($discountValue, 2)}}% ({{$symbol}} {{formatPrice($manualDiscountAmount, 2, $priceFormat)}})@else - {{$symbol}} {{formatPrice($manualDiscountAmount, 2, $priceFormat)}}@endif</td>
                    </tr>
                    @if(isset($sale['discount_from_points']) && (float)$sale['discount_from_points'] > 0)
                    <tr class="sdp-sum-row sdp-sum-row--alt">
                        <td class="sdp-sum-lbl-ltr">{{ __('pdf.discount_from_points') }}</td>
                        <td class="sdp-sum-amt-ltr sdp-sum-amt-ltr--disc">- {{$symbol}} {{formatPrice((float)$sale['discount_from_points'], 2, $priceFormat)}}</td>
                    </tr>
                    @endif
                    <tr class="sdp-sum-row sdp-sum-row--plain">
                        <td class="sdp-sum-lbl-ltr">{{ __('pdf.shipping') }}</td>
                        <td class="sdp-sum-amt-ltr">{{$symbol}} {{formatPrice((float)$sale['shipping'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--grand">
                        <td class="sdp-sum-grand-lbl-ltr">{{ __('pdf.total_label') }}</td>
                        <td class="sdp-sum-grand-amt-ltr">{{$symbol}} {{formatPrice((float)$sale['GrandTotal'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--paid">
                        <td class="sdp-sum-paid-lbl-ltr">{{ __('pdf.paid_amount') }}</td>
                        <td class="sdp-sum-paid-amt-rtl">{{$symbol}} {{formatPrice((float)$sale['paid_amount'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="sdp-sum-row sdp-sum-row--due">
                        <td class="sdp-sum-due-lbl-ltr">{{ __('pdf.amount_due') }}</td>
                        <td class="sdp-sum-due-amt-rtl">{{$symbol}} {{formatPrice((float)$sale['due'], 2, $priceFormat)}}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="sdp-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="sdp-footer-note {{ $isRtl ? 'sdp-footer-note--rtl' : 'sdp-footer-note--ltr' }}">
                <p class="sdp-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <div class="sdp-footer-thanks-wrap">
            <p class="sdp-footer-thanks">{{ __('pdf.thank_you') }}</p>
        </div>
    </div>
</body>
</html>
