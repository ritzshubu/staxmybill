@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Payment Receipt - {{$payment['Ref']}}</title>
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
        $pdfCssPath = public_path('css/payment_sale_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="pays-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pays-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="pays-logo">
                @endif
            </td>
            <td class="pays-cell-title">
                <div class="pays-title">{{ __('pdf.payment_receipt') }}</div>
                <div class="pays-ref-badge">{{$payment['Ref']}}</div>
                <table class="pays-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="pays-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pays-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($payment['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $hasTime = strpos($payment['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $payment['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    if (preg_match('/:\d{2}:\d{2}/', $payment['date'])) {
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
                        <td class="pays-meta-label">{{ __('pdf.receipt_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pays-meta-value">{{$payment['Ref']}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="pays-divider"></div>

    <table class="pays-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pays-col-48">
                <div class="pays-card">
                    <div class="pays-card-hdr">
                        <div class="pays-card-hdr-title">{{ __('pdf.paid_to') }}</div>
                    </div>
                    <div class="pays-card-body">
                        <div class="pays-party-name">{{$payment['supplier_name']}}</div>
                        <table class="pays-info-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="pays-info-cell-val">{{$payment['supplier_phone']}}</td><td class="pays-info-cell-lbl-rtl"><strong class="pays-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="pays-info-cell-val">{{$payment['supplier_email']}}</td><td class="pays-info-cell-lbl-rtl"><strong class="pays-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="pays-info-cell-val">{{$payment['supplier_adr']}}</td><td class="pays-info-cell-lbl-rtl"><strong class="pays-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            <tr><td class="pays-info-cell-lbl-ltr"><strong class="pays-strong">{{ __('pdf.phone') }}:</strong></td><td class="pays-info-val-ltr">{{$payment['supplier_phone']}}</td></tr>
                            <tr><td class="pays-info-cell-lbl-ltr"><strong class="pays-strong">{{ __('pdf.email') }}:</strong></td><td class="pays-info-val-ltr">{{$payment['supplier_email']}}</td></tr>
                            <tr><td class="pays-info-cell-lbl-ltr"><strong class="pays-strong">{{ __('pdf.address') }}:</strong></td><td class="pays-info-val-ltr">{{$payment['supplier_adr']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
            <td class="pays-col-gap"></td>
            <td class="pays-col-48">
                <div class="pays-card">
                    <div class="pays-card-hdr">
                        <div class="pays-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="pays-card-body">
                        <div class="pays-party-name">{{$setting['CompanyName']}}</div>
                        <table class="pays-info-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="pays-info-cell-val">{{$setting['CompanyPhone']}}</td><td class="pays-info-cell-lbl-rtl"><strong class="pays-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="pays-info-cell-val">{{$setting['email']}}</td><td class="pays-info-cell-lbl-rtl"><strong class="pays-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="pays-info-cell-val">{{$setting['CompanyAdress']}}</td><td class="pays-info-cell-lbl-rtl"><strong class="pays-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            <tr><td class="pays-info-cell-lbl-ltr"><strong class="pays-strong">{{ __('pdf.phone') }}:</strong></td><td class="pays-info-val-ltr">{{$setting['CompanyPhone']}}</td></tr>
                            <tr><td class="pays-info-cell-lbl-ltr"><strong class="pays-strong">{{ __('pdf.email') }}:</strong></td><td class="pays-info-val-ltr">{{$setting['email']}}</td></tr>
                            <tr><td class="pays-info-cell-lbl-ltr"><strong class="pays-strong">{{ __('pdf.address') }}:</strong></td><td class="pays-info-val-ltr">{{$setting['CompanyAdress']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="pays-lines-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="pays-lines-thead">
                <th class="pays-th pays-th--start">{{ __('pdf.purchase_reference') }}</th>
                <th class="pays-th pays-th--start">{{ __('pdf.payment_method') }}</th>
                <th class="pays-th pays-th--amount">{{ __('pdf.amount_paid') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr class="pays-line-row">
                <td class="pays-line-ref">{{$payment['purchase_Ref']}}</td>
                <td class="pays-line-method">{{$payment['payment_method']}}</td>
                <td class="pays-line-amount">{{$symbol}} {{formatPrice((float)$payment['montant'], 2, $priceFormat)}}</td>
            </tr>
        </tbody>
    </table>

    <div class="pays-grand-wrap">
        <div class="pays-grand-box">
            <div class="pays-grand-label">{{ __('pdf.total_amount_paid') }}</div>
            <div class="pays-grand-value">{{$symbol}} {{formatPrice((float)$payment['montant'], 2, $priceFormat)}}</div>
        </div>
    </div>

    <div class="pays-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="pays-footer-note {{ $isRtl ? 'pays-footer-note--rtl' : 'pays-footer-note--ltr' }}">
                <p class="pays-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="pays-footer-thanks">{{ __('pdf.payment_processed') }}</p>
    </div>
</body>
</html>
