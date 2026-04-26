@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Customer Report - {{$client['client_name']}}</title>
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
        $pdfCssPath = public_path('css/report_client_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="rptc-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="rptc-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="rptc-logo">
                @endif
            </td>
            <td class="rptc-cell-title">
                <div class="rptc-title">{{ __('pdf.customer_report') }}</div>
                <div class="rptc-ref-badge">{{$client['client_name']}}</div>
            </td>
        </tr>
    </table>

    <div class="rptc-divider"></div>

    <table class="rptc-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="rptc-col-48">
                <div class="rptc-card">
                    <div class="rptc-card-hdr">
                        <div class="rptc-card-hdr-title">{{ __('pdf.customer_details') }}</div>
                    </div>
                    <div class="rptc-card-body">
                        <div class="rptc-party-name">{{$client['client_name']}}</div>
                        <div class="rptc-details">
                            <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$client['phone']}}</div>
                            <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.total_sales') }}{{ $isRtl ? '' : ':' }}</strong> {{$client['total_sales']}}</div>
                            <div class="rptc-totals-block">
                                <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.total_amount') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$client['total_amount'], 2, $priceFormat)}}</div>
                                <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.total_paid') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$client['total_paid'], 2, $priceFormat)}}</div>
                                <div class="rptc-detail-line"><strong class="rptc-strong rptc-strong--due">{{ __('pdf.sales_due') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$client['due'], 2, $priceFormat)}}</div>
                                <div class="rptc-detail-line"><strong class="rptc-strong rptc-strong--ret">{{ __('pdf.return_due') }}{{ $isRtl ? '' : ':' }}</strong> {{$symbol}} {{formatPrice((float)$client['return_Due'], 2, $priceFormat)}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
            <td class="rptc-col-gap"></td>
            <td class="rptc-col-48">
                <div class="rptc-card">
                    <div class="rptc-card-hdr">
                        <div class="rptc-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="rptc-card-body">
                        <div class="rptc-party-name">{{$setting['CompanyName']}}</div>
                        <div class="rptc-details">
                            <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyPhone']}}</div>
                            <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['email']}}</div>
                            <div class="rptc-detail-line"><strong class="rptc-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyAdress']}}</div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <div class="rptc-section-bar">
        <h3 class="rptc-section-title">{{ __('pdf.all_sales') }}</h3>
    </div>

    <table class="rptc-sales-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="rptc-sales-thead">
                <th class="rptc-th">{{ __('pdf.date') }}</th>
                <th class="rptc-th">{{ __('pdf.ref') }}</th>
                <th class="rptc-th rptc-th--right">{{ __('pdf.paid') }}</th>
                <th class="rptc-th rptc-th--right">{{ __('pdf.due') }}</th>
                <th class="rptc-th">{{ __('pdf.payment_status') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($sales as $sale)
            @php
                $rptcPillMap = [
                    'paid' => 'rptc-pill rptc-pill--paid',
                    'partial' => 'rptc-pill rptc-pill--partial',
                    'unpaid' => 'rptc-pill rptc-pill--unpaid',
                ];
                $rptcPillKey = strtolower($sale['payment_status']);
                $rptcPillClass = $rptcPillMap[$rptcPillKey] ?? 'rptc-pill rptc-pill--default';
                $rptcRowClass = ($rowIndex % 2 == 0) ? 'rptc-row rptc-row--even' : 'rptc-row rptc-row--odd';
            @endphp
            <tr class="{{ $rptcRowClass }}">
                <td class="rptc-cell">
                    @php
                        $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                        $dateTime = \Carbon\Carbon::parse($sale['date']);
                        $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                        $hasTime = strpos($sale['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $sale['date']);
                        if ($hasTime) {
                            $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                            if (preg_match('/:\d{2}:\d{2}/', $sale['date'])) {
                                $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s');
                            }
                        } else {
                            $formattedDate = $dateTime->format($phpDateFormat);
                        }
                    @endphp
                    {{$formattedDate}}
                </td>
                <td class="rptc-cell rptc-cell--ref">{{$sale['Ref']}}</td>
                <td class="rptc-cell rptc-cell--right rptc-cell--paid">{{$symbol}} {{formatPrice((float)$sale['paid_amount'], 2, $priceFormat)}}</td>
                <td class="rptc-cell rptc-cell--right rptc-cell--due">{{$symbol}} {{formatPrice((float)$sale['due'], 2, $priceFormat)}}</td>
                <td class="rptc-cell rptc-cell--status">
                    <span class="{{ $rptcPillClass }}">{{$sale['payment_status']}}</span>
                </td>
            </tr>
            @php $rowIndex++; @endphp
            @endforeach
        </tbody>
    </table>

    <div class="rptc-footer">
        <p class="rptc-footer-text">Customer Sales Report</p>
    </div>
</body>
</html>
