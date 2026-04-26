@php
    $pdfLocale = app()->getLocale();
    $isRtl = $pdfLocale === 'ar';
    $rtlLabelSuffix = $isRtl ? '' : ':';
    $statusKey = strtolower($transfer['statut'] ?? '');
    $transferStatusClass = [
        'completed' => 'trf-status--completed',
        'sent' => 'trf-status--sent',
        'pending' => 'trf-status--pending',
    ][$statusKey] ?? 'trf-status--default';
@endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Stock Transfer - {{$transfer['Ref']}}</title>
    @php $transferPdfCssPath = public_path('css/transfer_pdf.css'); @endphp
    @if (is_file($transferPdfCssPath) && is_readable($transferPdfCssPath))
        <style>{!! file_get_contents($transferPdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="trf-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="trf-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="trf-logo">
                @endif
            </td>
            <td class="trf-cell-header">
                <div class="trf-title">{{ __('pdf.stock_transfer') }}</div>
                <div class="trf-ref-badge">{{$transfer['Ref']}}</div>
                <table class="trf-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="trf-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="trf-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($transfer['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $hasTime = strpos($transfer['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $transfer['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    if (preg_match('/:\d{2}:\d{2}/', $transfer['date'])) {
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
                        <td class="trf-meta-label">{{ __('pdf.transfer_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="trf-meta-value">{{$transfer['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="trf-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="trf-meta-value">
                            <span class="trf-status-badge {{ $transferStatusClass }}">{{$transfer['statut']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="trf-divider"></div>

    <table class="trf-wh-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="trf-wh-cell">
                <div class="trf-wh-card">
                    <div class="trf-wh-hd">
                        <div class="trf-wh-hd-inner">
                            <div class="trf-wh-hd-title">{{ __('pdf.from_warehouse') }}</div>
                        </div>
                    </div>
                    <div class="trf-wh-body">
                        <div class="trf-wh-name">{{$transfer['from_warehouse']}}</div>
                    </div>
                </div>
            </td>
            <td class="trf-wh-gap"></td>
            <td class="trf-wh-cell">
                <div class="trf-wh-card">
                    <div class="trf-wh-hd">
                        <div class="trf-wh-hd-inner">
                            <div class="trf-wh-hd-title">{{ __('pdf.to_warehouse') }}</div>
                        </div>
                    </div>
                    <div class="trf-wh-body">
                        <div class="trf-wh-name">{{$transfer['to_warehouse']}}</div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="trf-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="trf-items-thead-row">
                <th class="trf-th-product">{{ __('pdf.product') }}</th>
                <th class="trf-th-qty">{{ __('pdf.quantity') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; $totalQty = 0; @endphp
            @foreach ($details as $detail)
            @php 
                $rowIndex++;
                $totalQty += (int)$detail['quantity'];
            @endphp
            <tr>
                <td class="trf-item-name-cell">
                    <div class="trf-item-name">{{$detail['name']}}</div>
                    <div class="trf-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                </td>
                <td class="trf-item-qty">{{$detail['quantity']}} {{$detail['unit_purchase']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="trf-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="trf-summary-spacer"></td>
            <td class="trf-summary-wrap">
                <table class="trf-summary-box" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    <tr class="trf-summary-row">
                        <td class="trf-summary-val-ltr">{{$rowIndex}}</td>
                        <td class="trf-summary-label-rtl">{{ __('pdf.total_items') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    <tr class="trf-summary-total-row">
                        <td class="trf-summary-total-val-ltr">{{$totalQty}}</td>
                        <td class="trf-summary-total-label-rtl">{{ __('pdf.total_quantity') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @else
                    <tr class="trf-summary-row">
                        <td class="trf-summary-label-ltr">{{ __('pdf.total_items') }}</td>
                        <td class="trf-summary-val-rtl">{{$rowIndex}}</td>
                    </tr>
                    <tr class="trf-summary-total-row">
                        <td class="trf-summary-total-label-ltr">{{ __('pdf.total_quantity') }}</td>
                        <td class="trf-summary-total-val-rtl">{{$totalQty}}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <div class="trf-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="trf-footer-note {{ $isRtl ? 'trf-footer-note--rtl' : 'trf-footer-note--ltr' }}">
                <p class="trf-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="trf-footer-done">{{ __('pdf.transfer_completed') }}</p>
    </div>
</body>
</html>
