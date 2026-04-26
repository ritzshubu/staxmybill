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
    <title>Quotation - {{$quote['Ref']}}</title>
    @php
        $priceFormat = $setting['price_format'] ?? null;
        function formatPrice($number, $decimals = 2, $priceFormat = null) {
            $number = (float) $number;
            $decimals = (int) $decimals;
            if (empty($priceFormat)) {
                return number_format($number, $decimals, '.', ',');
            }
            switch ($priceFormat) {
                case 'comma_dot': return number_format($number, $decimals, '.', ',');
                case 'dot_comma': return number_format($number, $decimals, ',', '.');
                case 'space_comma': return number_format($number, $decimals, ',', ' ');
                default: return number_format($number, $decimals, '.', ',');
            }
        }
        $quoPillKeys = ['sent', 'pending', 'draft'];
        $statusKey = strtolower($quote['statut']);
        $quoStatusPill = in_array($statusKey, $quoPillKeys, true) ? $statusKey : 'default';
    @endphp
    @php
        $pdfCssPath = public_path('css/pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
    @php
        $x = public_path('css/quotation_pdf.css');
    @endphp
    @if (is_file($x) && is_readable($x))
        <style>{!! file_get_contents($x) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="quo-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="quo-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="quo-logo">
                @endif
            </td>
            <td class="quo-cell-header">
                <div class="quo-title">{{ __('pdf.quotation') }}</div>
                <div class="quo-ref-badge">{{$quote['Ref']}}</div>
                <table class="quo-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="quo-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="quo-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($quote['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $hasTime = strpos($quote['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $quote['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    if (preg_match('/:\d{2}:\d{2}/', $quote['date'])) { $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s'); }
                                } else { $formattedDate = $dateTime->format($phpDateFormat); }
                            @endphp
                            {{$formattedDate}}
                        </td>
                    </tr>
                    <tr>
                        <td class="quo-meta-label">{{ __('pdf.quote_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="quo-meta-value">{{$quote['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="quo-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="quo-meta-value">
                            <span class="quo-pill quo-pill--{{ $quoStatusPill }}">{{$quote['statut']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="quo-divider"></div>

    <!-- Quote For / From: same as sale_pdf — RTL = value left, label right -->
    <table class="quo-parties-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="quo-party-col">
                <div class="quo-party-card">
                    <div class="quo-party-card-hdr">
                        <div class="quo-party-card-hdr-title">{{ __('pdf.quote_for') }}</div>
                    </div>
                    <div class="quo-party-card-body">
                        <div class="quo-party-name">{{$quote['client_name']}}</div>
                        <table class="quo-kv-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$quote['client_phone']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$quote['client_email']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$quote['client_adr']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @if($quote['client_tax'])
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$quote['client_tax']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.tax_no') }}</strong></td></tr>
                            @endif
                            @else
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.phone') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$quote['client_phone']}}</td></tr>
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.email') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$quote['client_email']}}</td></tr>
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.address') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$quote['client_adr']}}</td></tr>
                            @if($quote['client_tax'])
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.tax_no') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$quote['client_tax']}}</td></tr>
                            @endif
                            @endif
                        </table>
                    </div>
                </div>
            </td>
            <td class="quo-party-gap"></td>
            <td class="quo-party-col">
                <div class="quo-party-card">
                    <div class="quo-party-card-hdr">
                        <div class="quo-party-card-hdr-title">{{ __('pdf.from') }}</div>
                    </div>
                    <div class="quo-party-card-body">
                        <div class="quo-party-name">{{$setting['CompanyName']}}</div>
                        <table class="quo-kv-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$setting['CompanyPhone']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$setting['email']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="quo-kv-cell quo-kv-val-rtl-row">{{$setting['CompanyAdress']}}</td><td class="quo-kv-cell quo-kv-lbl-rtl-row"><strong class="quo-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.phone') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$setting['CompanyPhone']}}</td></tr>
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.email') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$setting['email']}}</td></tr>
                            <tr><td class="quo-kv-cell quo-kv-lbl-ltr"><strong class="quo-strong">{{ __('pdf.address') }}:</strong></td><td class="quo-kv-cell quo-kv-val-ltr">{{$setting['CompanyAdress']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="quo-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="quo-items-thead">
                <th class="quo-th-product">{{ __('pdf.product') }}</th>
                <th class="quo-th-num">{{ __('pdf.price') }}</th>
                <th class="quo-th-num">{{ __('pdf.qty') }}</th>
                <th class="quo-th-num">{{ __('pdf.disc') }}</th>
                <th class="quo-th-num">{{ __('pdf.tax') }}</th>
                <th class="quo-th-num-last">{{ __('pdf.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($details as $detail)
            <tr class="quo-item-row quo-item-row--{{ $rowIndex % 2 == 0 ? 'a' : 'b' }}">
                <td class="quo-item-cell">
                    <div class="quo-item-name">{{$detail['name']}}</div>
                    <div class="quo-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                    @if($detail['is_imei'] && $detail['imei_number'] !==null)
                        <div class="quo-item-sn">{{ __('pdf.sn') }} {{$detail['imei_number']}}</div>
                    @endif
                </td>
                <td class="quo-num-cell">{{formatPrice((float)$detail['price'], 2, $priceFormat)}}</td>
                <td class="quo-num-cell">{{$detail['quantity']}} {{$detail['unitSale']}}</td>
                <td class="quo-num-cell quo-num-cell--disc">{{formatPrice((float)$detail['DiscountNet'], 2, $priceFormat)}}</td>
                <td class="quo-num-cell">{{formatPrice((float)$detail['taxe'], 2, $priceFormat)}}</td>
                <td class="quo-num-cell quo-num-cell--total">{{formatPrice((float)$detail['total'], 2, $priceFormat)}}</td>
            </tr>
            @php $rowIndex++; @endphp
            @endforeach
        </tbody>
    </table>

    <table class="quo-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="quo-summary-spacer"></td>
            <td class="quo-summary-wrap">
                <table class="quo-sum-table" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    <tr class="quo-sum-row quo-sum-row--alt">
                        <td class="quo-sum-amt-rtl">{{$symbol}} {{formatPrice((float)($quote['GrandTotal'] - $quote['TaxNet'] + $quote['discount'] - $quote['shipping']), 2, $priceFormat)}}</td>
                        <td class="quo-sum-lbl-rtl">{{ __('pdf.subtotal') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--plain">
                        <td class="quo-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$quote['TaxNet'], 2, $priceFormat)}}</td>
                        <td class="quo-sum-lbl-rtl">{{ __('pdf.order_tax') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--alt">
                        <td class="quo-sum-amt-rtl quo-sum-amt-rtl--disc">- {{$symbol}} {{formatPrice((float)$quote['discount'], 2, $priceFormat)}}</td>
                        <td class="quo-sum-lbl-rtl">{{ __('pdf.discount') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--plain">
                        <td class="quo-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$quote['shipping'], 2, $priceFormat)}}</td>
                        <td class="quo-sum-lbl-rtl">{{ __('pdf.shipping') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--grand">
                        <td class="quo-sum-grand-amt">{{$symbol}} {{formatPrice((float)$quote['GrandTotal'], 2, $priceFormat)}}</td>
                        <td class="quo-sum-grand-lbl">{{ __('pdf.total_label') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @else
                    <tr class="quo-sum-row quo-sum-row--alt">
                        <td class="quo-sum-lbl-ltr">{{ __('pdf.subtotal') }}</td>
                        <td class="quo-sum-amt-ltr">{{$symbol}} {{formatPrice((float)($quote['GrandTotal'] - $quote['TaxNet'] + $quote['discount'] - $quote['shipping']), 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--plain">
                        <td class="quo-sum-lbl-ltr">{{ __('pdf.order_tax') }}</td>
                        <td class="quo-sum-amt-ltr">{{$symbol}} {{formatPrice((float)$quote['TaxNet'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--alt">
                        <td class="quo-sum-lbl-ltr">{{ __('pdf.discount') }}</td>
                        <td class="quo-sum-amt-ltr quo-sum-amt-ltr--disc">- {{$symbol}} {{formatPrice((float)$quote['discount'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--plain">
                        <td class="quo-sum-lbl-ltr">{{ __('pdf.shipping') }}</td>
                        <td class="quo-sum-amt-ltr">{{$symbol}} {{formatPrice((float)$quote['shipping'], 2, $priceFormat)}}</td>
                    </tr>
                    <tr class="quo-sum-row quo-sum-row--grand">
                        <td class="quo-sum-grand-lbl-ltr">{{ __('pdf.total_label') }}</td>
                        <td class="quo-sum-grand-amt-ltr">{{$symbol}} {{formatPrice((float)$quote['GrandTotal'], 2, $priceFormat)}}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <div class="quo-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="quo-footer-note {{ $isRtl ? 'quo-footer-note--rtl' : 'quo-footer-note--ltr' }}">
                <p class="quo-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="quo-footer-thanks">{{ __('pdf.thank_you') }}</p>
    </div>
</body>
</html>
