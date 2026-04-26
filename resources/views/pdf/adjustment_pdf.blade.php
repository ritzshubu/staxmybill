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
    <title>Inventory Adjustment - {{$adjustment['Ref']}}</title>
    @php
        $pdfCssPath = public_path('css/pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="adj-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="adj-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="adj-logo">
                @endif
            </td>
            <td class="adj-cell-header">
                <div class="adj-title">{{ __('pdf.inventory_adjustment') }}</div>
                <div class="adj-ref-badge">{{$adjustment['Ref']}}</div>
                <table class="adj-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="adj-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="adj-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($adjustment['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                // Check if original date string contains time
                                $hasTime = strpos($adjustment['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $adjustment['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    // Preserve seconds if they exist
                                    if (preg_match('/:\d{2}:\d{2}/', $adjustment['date'])) {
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
                        <td class="adj-meta-label">{{ __('pdf.adjustment_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="adj-meta-value">{{$adjustment['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="adj-meta-label">{{ __('pdf.warehouse') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="adj-meta-value">{{$adjustment['warehouse_name']}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Divider -->
    <div class="adj-divider"></div>

    <table class="adj-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="adj-items-thead-row">
                <th class="adj-th-product">{{ __('pdf.product') }}</th>
                <th class="adj-th-qty">{{ __('pdf.quantity') }}</th>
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
                <td class="adj-item-name-cell">
                    <div class="adj-item-name">{{$detail['name']}}</div>
                    <div class="adj-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                </td>
                <td class="adj-item-qty">{{$detail['quantity']}} {{$detail['unit']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="adj-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="adj-summary-spacer"></td>
            <td class="adj-summary-wrap">
                <table class="adj-summary-box" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    <tr class="adj-summary-row">
                        <td class="adj-summary-val-ltr">{{$rowIndex}}</td>
                        <td class="adj-summary-label-rtl">{{ __('pdf.total_items') }}{!! $rtlLabelSuffix !!}</td>
                    </tr>
                    @else
                    <tr class="adj-summary-row">
                        <td class="adj-summary-label-ltr">{{ __('pdf.total_items') }}</td>
                        <td class="adj-summary-val-rtl">{{$rowIndex}}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <div class="adj-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="adj-footer-note {{ $isRtl ? 'adj-footer-note--rtl' : 'adj-footer-note--ltr' }}">
                <p class="adj-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="adj-footer-done">{{ __('pdf.adjustment_completed') }}</p>
    </div>
</body>
</html>
