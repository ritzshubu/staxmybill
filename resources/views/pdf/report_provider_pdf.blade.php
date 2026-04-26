@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Supplier Report - {{$provider['provider_name']}}</title>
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
        $pdfCssPath = public_path('css/report_provider_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="rptp-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="rptp-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="rptp-logo">
                @endif
            </td>
            <td class="rptp-cell-title">
                <div class="rptp-title">{{ __('pdf.supplier_report') }}</div>
                <div class="rptp-ref-badge">{{$provider['provider_name']}}</div>
            </td>
        </tr>
    </table>

    <div class="rptp-divider"></div>

    <table class="rptp-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="rptp-col-48">
                <div class="rptp-card">
                    <div class="rptp-card-hdr">
                        <div class="rptp-card-hdr-title">{{ __('pdf.supplier_details') }}</div>
                    </div>
                    <div class="rptp-card-body">
                        <div class="rptp-party-name">{{$provider['provider_name']}}</div>
                        <div class="rptp-details">
                            <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$provider['phone']}}</div>
                            <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.total_purchases') }}{{ $isRtl ? '' : ':' }}</strong> {{$provider['total_purchase']}}</div>
                            <div class="rptp-totals-block">
                                <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.total_amount') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$provider['total_amount'], 2, $priceFormat)}}</div>
                                <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.total_paid') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$provider['total_paid'], 2, $priceFormat)}}</div>
                                <div class="rptp-detail-line"><strong class="rptp-strong rptp-strong--due">{{ __('pdf.purchase_due') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$provider['due'], 2, $priceFormat)}}</div>
                                <div class="rptp-detail-line"><strong class="rptp-strong rptp-strong--ret">{{ __('pdf.return_due') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$provider['return_Due'], 2, $priceFormat)}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
            <td class="rptp-col-gap"></td>
            <td class="rptp-col-48">
                <div class="rptp-card">
                    <div class="rptp-card-hdr">
                        <div class="rptp-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="rptp-card-body">
                        <div class="rptp-party-name">{{$setting['CompanyName']}}</div>
                        <div class="rptp-details">
                            <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyPhone']}}</div>
                            <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['email']}}</div>
                            <div class="rptp-detail-line"><strong class="rptp-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyAdress']}}</div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <div class="rptp-section-bar">
        <h3 class="rptp-section-title">{{ __('pdf.all_purchases') }}</h3>
    </div>

    <table class="rptp-purchases-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="rptp-purchases-thead">
                <th class="rptp-th">{{ __('pdf.date') }}</th>
                <th class="rptp-th">{{ __('pdf.ref') }}</th>
                <th class="rptp-th rptp-th--right">{{ __('pdf.paid') }}</th>
                <th class="rptp-th rptp-th--right">{{ __('pdf.due') }}</th>
                <th class="rptp-th">{{ __('pdf.payment_status') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($purchases as $purchase)
            @php
                $rptpPillMap = [
                    'paid' => 'rptp-pill rptp-pill--paid',
                    'partial' => 'rptp-pill rptp-pill--partial',
                    'unpaid' => 'rptp-pill rptp-pill--unpaid',
                ];
                $rptpPillKey = strtolower($purchase['payment_status']);
                $rptpPillClass = $rptpPillMap[$rptpPillKey] ?? 'rptp-pill rptp-pill--default';
                $rptpRowClass = ($rowIndex % 2 == 0) ? 'rptp-row rptp-row--even' : 'rptp-row rptp-row--odd';
            @endphp
            <tr class="{{ $rptpRowClass }}">
                <td class="rptp-cell">
                    @php
                        $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                        $dateTime = \Carbon\Carbon::parse($purchase['date']);
                        $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                        $hasTime = strpos($purchase['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $purchase['date']);
                        if ($hasTime) {
                            $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                            if (preg_match('/:\d{2}:\d{2}/', $purchase['date'])) {
                                $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s');
                            }
                        } else {
                            $formattedDate = $dateTime->format($phpDateFormat);
                        }
                    @endphp
                    {{$formattedDate}}
                </td>
                <td class="rptp-cell rptp-cell--ref">{{$purchase['Ref']}}</td>
                <td class="rptp-cell rptp-cell--right rptp-cell--paid">{{$symbol}} {{formatPrice((float)$purchase['paid_amount'], 2, $priceFormat)}}</td>
                <td class="rptp-cell rptp-cell--right rptp-cell--due">{{$symbol}} {{formatPrice((float)$purchase['due'], 2, $priceFormat)}}</td>
                <td class="rptp-cell rptp-cell--status">
                    <span class="{{ $rptpPillClass }}">{{$purchase['payment_status']}}</span>
                </td>
            </tr>
            @php $rowIndex++; @endphp
            @endforeach
        </tbody>
    </table>

    <div class="rptp-footer">
        <p class="rptp-footer-text">{{ __('pdf.supplier_report') }}</p>
    </div>
</body>
</html>
