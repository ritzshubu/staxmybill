@php
    $pdfLocale = app()->getLocale();
    $isRtl = $pdfLocale === 'ar';
    $rtlLabelSuffix = $isRtl ? '' : ':';
@endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Purchase Invoice - {{$purchase['Ref']}}</title>
    @php
        $priceFormat = $setting['price_format'] ?? null;
        function formatPrice($number, $decimals = 2, $priceFormat = null) {
            $number = (float) $number;
            $decimals = (int) $decimals;
            if (empty($priceFormat)) { return number_format($number, $decimals, '.', ','); }
            switch ($priceFormat) {
                case 'comma_dot': return number_format($number, $decimals, '.', ',');
                case 'dot_comma': return number_format($number, $decimals, ',', '.');
                case 'space_comma': return number_format($number, $decimals, ',', ' ');
                default: return number_format($number, $decimals, '.', ',');
            }
        }
        $purPillKeys = ['completed', 'received', 'pending', 'ordered', 'paid', 'unpaid', 'partial'];
        $statusKey = strtolower($purchase['statut']);
        $purStatusPill = in_array($statusKey, $purPillKeys, true) ? $statusKey : 'default';
        $paymentKey = strtolower($purchase['payment_status']);
        $purPaymentPill = in_array($paymentKey, $purPillKeys, true) ? $paymentKey : 'default';
    @endphp
    @php
        $pdfCssPath = public_path('css/pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
    @php
        $x = public_path('css/purchase_pdf.css');
    @endphp
    @if (is_file($x) && is_readable($x))
        <style>{!! file_get_contents($x) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="pur-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pur-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="pur-logo">
                @endif
            </td>
            <td class="pur-cell-header">
                <div class="pur-title">{{ __('pdf.purchase_order') }}</div>
                <div class="pur-ref-badge">{{$purchase['Ref']}}</div>
                <table class="pur-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="pur-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pur-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($purchase['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $hasTime = strpos($purchase['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $purchase['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    if (preg_match('/:\d{2}:\d{2}/', $purchase['date'])) { $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s'); }
                                } else { $formattedDate = $dateTime->format($phpDateFormat); }
                            @endphp
                            {{$formattedDate}}
                        </td>
                    </tr>
                    <tr>
                        <td class="pur-meta-label">{{ __('pdf.order_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pur-meta-value">{{$purchase['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="pur-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pur-meta-value">
                            <span class="pur-pill pur-pill--{{ $purStatusPill }}">{{$purchase['statut']}}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="pur-meta-label">{{ __('pdf.payment') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pur-meta-value">
                            <span class="pur-pill pur-pill--{{ $purPaymentPill }}">{{$purchase['payment_status']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="pur-divider"></div>

    <!-- Supplier / Company: RTL = value left, label right -->
    <table class="pur-parties-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pur-party-col">
                <div class="pur-party-card">
                    <div class="pur-party-card-hdr">
                        <div class="pur-party-card-hdr-title">{{ __('pdf.supplier_info') }}</div>
                    </div>
                    <div class="pur-party-card-body">
                        <div class="pur-party-name">{{$purchase['supplier_name']}}</div>
                        <table class="pur-kv-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$purchase['supplier_phone']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$purchase['supplier_email']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$purchase['supplier_adr']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @if($purchase['supplier_tax'])
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$purchase['supplier_tax']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.tax_no') }}</strong></td></tr>
                            @endif
                            @else
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.phone') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$purchase['supplier_phone']}}</td></tr>
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.email') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$purchase['supplier_email']}}</td></tr>
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.address') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$purchase['supplier_adr']}}</td></tr>
                            @if($purchase['supplier_tax'])
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.tax_no') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$purchase['supplier_tax']}}</td></tr>
                            @endif
                            @endif
                        </table>
                    </div>
                </div>
            </td>
            <td class="pur-party-gap"></td>
            <td class="pur-party-col">
                <div class="pur-party-card">
                    <div class="pur-party-card-hdr">
                        <div class="pur-party-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="pur-party-card-body">
                        <div class="pur-party-name">{{$setting['CompanyName']}}</div>
                        <table class="pur-kv-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$setting['CompanyPhone']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$setting['email']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="pur-kv-cell pur-kv-val-rtl-row">{{$setting['CompanyAdress']}}</td><td class="pur-kv-cell pur-kv-lbl-rtl-row"><strong class="pur-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.phone') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$setting['CompanyPhone']}}</td></tr>
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.email') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$setting['email']}}</td></tr>
                            <tr><td class="pur-kv-cell pur-kv-lbl-ltr"><strong class="pur-strong">{{ __('pdf.address') }}:</strong></td><td class="pur-kv-cell pur-kv-val-ltr">{{$setting['CompanyAdress']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="pur-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="pur-items-thead">
                <th class="pur-th-product">{{ __('pdf.product') }}</th>
                <th class="pur-th-num">{{ __('pdf.cost') }}</th>
                <th class="pur-th-num">{{ __('pdf.qty') }}</th>
                <th class="pur-th-num">{{ __('pdf.disc') }}</th>
                <th class="pur-th-num">{{ __('pdf.tax') }}</th>
                <th class="pur-th-num-last">{{ __('pdf.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($details as $detail)
            <tr class="pur-item-row pur-item-row--{{ $rowIndex % 2 == 0 ? 'a' : 'b' }}">
                <td class="pur-item-cell">
                    <div class="pur-item-name">{{$detail['name']}}</div>
                    <div class="pur-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                    @if($detail['is_imei'] && $detail['imei_number'] !==null)
                        <div class="pur-item-sn">{{ __('pdf.sn') }} {{$detail['imei_number']}}</div>
                    @endif
                </td>
                <td class="pur-num-cell">{{$detail['cost']}}</td>
                <td class="pur-num-cell">{{$detail['quantity']}} {{$detail['unit_purchase']}}</td>
                <td class="pur-num-cell pur-num-cell--disc">{{$detail['DiscountNet']}}</td>
                <td class="pur-num-cell">{{$detail['taxe']}}</td>
                <td class="pur-num-cell pur-num-cell--total">{{$detail['total']}}</td>
            </tr>
            @php $rowIndex++; @endphp
            @endforeach
        </tbody>
    </table>

    <table class="pur-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pur-summary-spacer"></td>
            <td class="pur-summary-wrap">
                <table class="pur-sum-table" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    <tr class="pur-sum-row pur-sum-row--alt">
                        <td class="pur-sum-amt-rtl">{{$symbol}} {{formatPrice((float)($purchase['GrandTotal'] - $purchase['TaxNet'] + $purchase['discount'] - $purchase['shipping']), 2, $priceFormat)}}</td>
                        <td class="pur-sum-lbl-rtl">{{ __('pdf.subtotal') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--plain">
                        <td class="pur-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$purchase['TaxNet'], 2, $priceFormat)}}</td>
                        <td class="pur-sum-lbl-rtl">{{ __('pdf.order_tax') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--alt">
                        <td class="pur-sum-amt-rtl pur-sum-amt-rtl--disc">- {{$symbol}} {{formatPrice((float)$purchase['discount'], 2, $priceFormat)}}</td>
                        <td class="pur-sum-lbl-rtl">{{ __('pdf.discount') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--plain">
                        <td class="pur-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$purchase['shipping'], 2, $priceFormat)}}</td>
                        <td class="pur-sum-lbl-rtl">{{ __('pdf.shipping') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--grand">
                        <td class="pur-sum-grand-amt">{{$symbol}} {{formatPrice((float)$purchase['GrandTotal'], 2, $priceFormat)}}</td>
                        <td class="pur-sum-grand-lbl">{{ __('pdf.total_label') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--paid">
                        <td class="pur-sum-paid-amt">{{$symbol}} {{formatPrice((float)$purchase['paid_amount'], 2, $priceFormat)}}</td>
                        <td class="pur-sum-paid-lbl">{{ __('pdf.paid_amount') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--due">
                        <td class="pur-sum-due-amt">{{$symbol}} {{formatPrice((float)$purchase['due'], 2, $priceFormat)}}</td>
                        <td class="pur-sum-due-lbl">{{ __('pdf.amount_due') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @else
                    <tr class="pur-sum-row pur-sum-row--alt">
                        <td class="pur-sum-lbl-ltr">{{ __('pdf.subtotal') }}</td>
                        <td class="pur-sum-amt-ltr">{{$symbol}} {{formatPrice((float)($purchase['GrandTotal'] - $purchase['TaxNet'] + $purchase['discount'] - $purchase['shipping']), 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--plain">
                        <td class="pur-sum-lbl-ltr">{{ __('pdf.order_tax') }}</td>
                        <td class="pur-sum-amt-ltr">{{$symbol}} {{formatPrice((float)$purchase['TaxNet'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--alt">
                        <td class="pur-sum-lbl-ltr">{{ __('pdf.discount') }}</td>
                        <td class="pur-sum-amt-ltr pur-sum-amt-ltr--disc">- {{$symbol}} {{formatPrice((float)$purchase['discount'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--plain">
                        <td class="pur-sum-lbl-ltr">{{ __('pdf.shipping') }}</td>
                        <td class="pur-sum-amt-ltr">{{$symbol}} {{formatPrice((float)$purchase['shipping'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--grand">
                        <td class="pur-sum-grand-lbl-ltr">{{ __('pdf.total_label') }}</td>
                        <td class="pur-sum-grand-amt-ltr">{{$symbol}} {{formatPrice((float)$purchase['GrandTotal'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--paid">
                        <td class="pur-sum-paid-lbl-ltr">{{ __('pdf.paid_amount') }}</td>
                        <td class="pur-sum-paid-amt-rtl">{{$symbol}} {{formatPrice((float)$purchase['paid_amount'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="pur-sum-row pur-sum-row--due">
                        <td class="pur-sum-due-lbl-ltr">{{ __('pdf.amount_due') }}</td>
                        <td class="pur-sum-due-amt-rtl">{{$symbol}} {{formatPrice((float)$purchase['due'], 2, $priceFormat)}}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <div class="pur-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="pur-footer-note {{ $isRtl ? 'pur-footer-note--rtl' : 'pur-footer-note--ltr' }}">
                <p class="pur-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="pur-footer-thanks">{{ __('pdf.thank_you') }}</p>
    </div>
</body>
</html>
