@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Return Payment Receipt - {{$payment['Ref']}}</title>
    @php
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
        $pdfCssPath = public_path('css/payment_return_receipt_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="payret-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="payret-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="payret-logo">
                @endif
            </td>
            <td class="payret-cell-title">
                <div class="payret-title">{{ __('pdf.return_payment') }}</div>
                <div class="payret-ref-badge">{{$payment['Ref']}}</div>
                <table class="payret-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="payret-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="payret-meta-value">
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
                        <td class="payret-meta-label">{{ __('pdf.receipt_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="payret-meta-value">{{$payment['Ref']}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="payret-divider"></div>

    <table class="payret-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="payret-col-48">
                <div class="payret-card">
                    <div class="payret-card-hdr">
                        <div class="payret-card-hdr-title">{{ __('pdf.received_from') }}</div>
                    </div>
                    <div class="payret-card-body">
                        <div class="payret-party-name">{{$payment['supplier_name']}}</div>
                        <div class="payret-party-lines">
                            <div class="payret-party-line"><strong class="payret-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$payment['supplier_phone']}}</div>
                            <div class="payret-party-line"><strong class="payret-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$payment['supplier_email']}}</div>
                            <div class="payret-party-line"><strong class="payret-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$payment['supplier_adr']}}</div>
                        </div>
                    </div>
                </div>
            </td>
            <td class="payret-col-gap"></td>
            <td class="payret-col-48">
                <div class="payret-card">
                    <div class="payret-card-hdr">
                        <div class="payret-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="payret-card-body">
                        <div class="payret-party-name">{{$setting['CompanyName']}}</div>
                        <div class="payret-party-lines">
                            <div class="payret-party-line"><strong class="payret-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyPhone']}}</div>
                            <div class="payret-party-line"><strong class="payret-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['email']}}</div>
                            <div class="payret-party-line"><strong class="payret-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyAdress']}}</div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="payret-lines-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="payret-lines-thead">
                <th class="payret-th">{{ __('pdf.return_reference') }}</th>
                <th class="payret-th">{{ __('pdf.payment_method') }}</th>
                <th class="payret-th payret-th--amount">{{ __('pdf.amount_received') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr class="payret-line-row">
                <td class="payret-line-ref">{{$payment['return_Ref']}}</td>
                <td class="payret-line-method">{{$payment['payment_method']}}</td>
                <td class="payret-line-amount">{{$symbol}} {{formatPrice((float)$payment['montant'], 2, $priceFormat)}}</td>
            </tr>
        </tbody>
    </table>

    <div class="payret-grand-wrap">
        <div class="payret-grand-box">
            <div class="payret-grand-label">{{ __('pdf.total_amount_received') }}</div>
            <div class="payret-grand-value">{{$symbol}} {{formatPrice((float)$payment['montant'], 2, $priceFormat)}}</div>
        </div>
    </div>

    <div class="payret-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="payret-footer-note {{ $isRtl ? 'payret-footer-note--rtl' : 'payret-footer-note--ltr' }}">
                <p class="payret-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <div class="payret-footer-msg">
            <p class="payret-footer-thanks">{{ __('pdf.payment_received_successfully') }}</p>
        </div>
    </div>
</body>
</html>
