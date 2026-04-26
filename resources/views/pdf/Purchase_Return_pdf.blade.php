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
    <title>Purchase Return - {{$return_purchase['Ref']}}</title>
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
        $pdfCssPath = public_path('css/purchase_return_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="pret-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pret-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="pret-logo">
                @endif
            </td>
            <td class="pret-cell-title">
                <div class="pret-title">{{ __('pdf.purchase_return') }}</div>
                <div class="pret-ref-badge">{{$return_purchase['Ref']}}</div>
                <table class="pret-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="pret-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pret-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($return_purchase['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $hasTime = strpos($return_purchase['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $return_purchase['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    if (preg_match('/:\d{2}:\d{2}/', $return_purchase['date'])) {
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
                        <td class="pret-meta-label">{{ __('pdf.return_no') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pret-meta-value">{{$return_purchase['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="pret-meta-label">{{ __('pdf.purchase_ref') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pret-meta-value">{{$return_purchase['purchase_ref']}}</td>
                    </tr>
                    <tr>
                        <td class="pret-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pret-meta-value--badge">
                            @php
                                $pretStatusMap = [
                                    'completed' => 'pret-badge pret-badge--ok',
                                    'returned' => 'pret-badge pret-badge--ok',
                                    'pending' => 'pret-badge pret-badge--pending',
                                ];
                                $pretStatusKey = strtolower($return_purchase['statut']);
                                $pretStatusClass = $pretStatusMap[$pretStatusKey] ?? 'pret-badge pret-badge--default';
                            @endphp
                            <span class="{{ $pretStatusClass }}">{{$return_purchase['statut']}}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="pret-meta-label">{{ __('pdf.payment') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="pret-meta-value--badge">
                            @php
                                $pretPayMap = [
                                    'completed' => 'pret-badge pret-badge--ok',
                                    'returned' => 'pret-badge pret-badge--ok',
                                    'pending' => 'pret-badge pret-badge--pending',
                                ];
                                $pretPayKey = strtolower($return_purchase['payment_status']);
                                $pretPayClass = $pretPayMap[$pretPayKey] ?? 'pret-badge pret-badge--default';
                            @endphp
                            <span class="{{ $pretPayClass }}">{{$return_purchase['payment_status']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="pret-divider"></div>

    <table class="pret-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pret-col-48">
                <div class="pret-card">
                    <div class="pret-card-hdr">
                        <div class="pret-card-hdr-title">{{ __('pdf.supplier_info') }}</div>
                    </div>
                    <div class="pret-card-body">
                        <div class="pret-party-name">{{$return_purchase['supplier_name']}}</div>
                        <table class="pret-info-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="pret-info-cell-val">{{$return_purchase['supplier_phone']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="pret-info-cell-val">{{$return_purchase['supplier_email']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="pret-info-cell-val">{{$return_purchase['supplier_adr']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @if($return_purchase['supplier_tax'])
                            <tr><td class="pret-info-cell-val">{{$return_purchase['supplier_tax']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.tax_no') }}</strong></td></tr>
                            @endif
                            @else
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.phone') }}:</strong></td><td class="pret-info-val-ltr">{{$return_purchase['supplier_phone']}}</td></tr>
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.email') }}:</strong></td><td class="pret-info-val-ltr">{{$return_purchase['supplier_email']}}</td></tr>
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.address') }}:</strong></td><td class="pret-info-val-ltr">{{$return_purchase['supplier_adr']}}</td></tr>
                            @if($return_purchase['supplier_tax'])
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.tax_no') }}:</strong></td><td class="pret-info-val-ltr">{{$return_purchase['supplier_tax']}}</td></tr>
                            @endif
                            @endif
                        </table>
                    </div>
                </div>
            </td>
            <td class="pret-col-gap"></td>
            <td class="pret-col-48">
                <div class="pret-card">
                    <div class="pret-card-hdr">
                        <div class="pret-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="pret-card-body">
                        <div class="pret-party-name">{{$setting['CompanyName']}}</div>
                        <table class="pret-info-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="pret-info-cell-val">{{$setting['CompanyPhone']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="pret-info-cell-val">{{$setting['email']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="pret-info-cell-val">{{$setting['CompanyAdress']}}</td><td class="pret-info-cell-lbl-rtl"><strong class="pret-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.phone') }}:</strong></td><td class="pret-info-val-ltr">{{$setting['CompanyPhone']}}</td></tr>
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.email') }}:</strong></td><td class="pret-info-val-ltr">{{$setting['email']}}</td></tr>
                            <tr><td class="pret-info-cell-lbl-ltr"><strong class="pret-strong">{{ __('pdf.address') }}:</strong></td><td class="pret-info-val-ltr">{{$setting['CompanyAdress']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="pret-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="pret-items-thead">
                <th class="pret-th">{{ __('pdf.product') }}</th>
                <th class="pret-th pret-th--right">{{ __('pdf.cost') }}</th>
                <th class="pret-th pret-th--right">{{ __('pdf.qty') }}</th>
                <th class="pret-th pret-th--right">{{ __('pdf.disc') }}</th>
                <th class="pret-th pret-th--right">{{ __('pdf.tax') }}</th>
                <th class="pret-th pret-th--right">{{ __('pdf.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($details as $detail)
            @php
                $pretRowClass = ($rowIndex % 2 == 0) ? 'pret-item-row pret-item-row--even' : 'pret-item-row pret-item-row--odd';
                $rowIndex++;
            @endphp
            <tr class="{{ $pretRowClass }}">
                <td class="pret-item-main">
                    <div class="pret-item-name">{{$detail['name']}}</div>
                    <div class="pret-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                    @if($detail['is_imei'] && $detail['imei_number'] !==null)
                        <div class="pret-item-imei">{{ __('pdf.sn') }} {{$detail['imei_number']}}</div>
                    @endif
                </td>
                <td class="pret-cell-num">{{formatPrice((float)$detail['cost'], 2, $priceFormat)}}</td>
                <td class="pret-cell-num">{{$detail['quantity']}} {{$detail['unit_purchase']}}</td>
                <td class="pret-cell-num pret-cell-disc">{{formatPrice((float)$detail['DiscountNet'], 2, $priceFormat)}}</td>
                <td class="pret-cell-num">{{formatPrice((float)$detail['taxe'], 2, $priceFormat)}}</td>
                <td class="pret-cell-num pret-cell-total">{{formatPrice((float)$detail['total'], 2, $priceFormat)}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="pret-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="pret-summary-spacer"></td>
            <td class="pret-summary-cell">
                <table class="pret-summary-table" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    <tr class="pret-sum-row pret-sum-row--pink"><td class="pret-sum-amt-rtl">{{$symbol}} {{formatPrice((float)($return_purchase['GrandTotal'] - $return_purchase['TaxNet'] + $return_purchase['discount'] - $return_purchase['shipping']), 2, $priceFormat)}}</td><td class="pret-sum-lbl-rtl">{{ __('pdf.subtotal') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--white"><td class="pret-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$return_purchase['TaxNet'], 2, $priceFormat)}}</td><td class="pret-sum-lbl-rtl">{{ __('pdf.order_tax') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--pink"><td class="pret-sum-amt-rtl pret-sum-amt-rtl--disc">- {{$symbol}} {{formatPrice((float)$return_purchase['discount'], 2, $priceFormat)}}</td><td class="pret-sum-lbl-rtl">{{ __('pdf.discount') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--white"><td class="pret-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$return_purchase['shipping'], 2, $priceFormat)}}</td><td class="pret-sum-lbl-rtl">{{ __('pdf.shipping') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--total"><td class="pret-sum-amt-total-rtl">{{$symbol}} {{formatPrice((float)$return_purchase['GrandTotal'], 2, $priceFormat)}}</td><td class="pret-sum-lbl-total-rtl">{{ __('pdf.total_return') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--paid"><td class="pret-sum-amt-paid-rtl">{{$symbol}} {{formatPrice((float)$return_purchase['paid_amount'], 2, $priceFormat)}}</td><td class="pret-sum-lbl-paid-rtl">{{ __('pdf.refunded') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--due"><td class="pret-sum-amt-due-rtl">{{$symbol}} {{formatPrice((float)$return_purchase['due'], 2, $priceFormat)}}</td><td class="pret-sum-lbl-due-rtl">{{ __('pdf.amount_due') }}{!! $rtlLabelSuffix !!}</td></tr>
                    @else
                    <tr class="pret-sum-row pret-sum-row--pink"><td class="pret-sum-label-ltr">{{ __('pdf.subtotal') }}</td><td class="pret-sum-val-ltr">{{$symbol}} {{formatPrice((float)($return_purchase['GrandTotal'] - $return_purchase['TaxNet'] + $return_purchase['discount'] - $return_purchase['shipping']), 2, $priceFormat)}}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--white"><td class="pret-sum-label-ltr">{{ __('pdf.order_tax') }}</td><td class="pret-sum-val-ltr">{{$symbol}} {{formatPrice((float)$return_purchase['TaxNet'], 2, $priceFormat)}}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--pink"><td class="pret-sum-label-ltr">{{ __('pdf.discount') }}</td><td class="pret-sum-val-ltr pret-sum-val-ltr--disc">- {{$symbol}} {{formatPrice((float)$return_purchase['discount'], 2, $priceFormat)}}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--white"><td class="pret-sum-label-ltr">{{ __('pdf.shipping') }}</td><td class="pret-sum-val-ltr">{{$symbol}} {{formatPrice((float)$return_purchase['shipping'], 2, $priceFormat)}}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--total"><td class="pret-sum-label-total-ltr">{{ __('pdf.total_return') }}</td><td class="pret-sum-val-total-ltr">{{$symbol}} {{formatPrice((float)$return_purchase['GrandTotal'], 2, $priceFormat)}}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--paid"><td class="pret-sum-label-paid-ltr">{{ __('pdf.refunded') }}</td><td class="pret-sum-val-paid-ltr">{{$symbol}} {{formatPrice((float)$return_purchase['paid_amount'], 2, $priceFormat)}}</td></tr>
                    <tr class="pret-sum-row pret-sum-row--due"><td class="pret-sum-label-due-ltr">{{ __('pdf.amount_due') }}</td><td class="pret-sum-val-due-ltr">{{$symbol}} {{formatPrice((float)$return_purchase['due'], 2, $priceFormat)}}</td></tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <div class="pret-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="pret-footer-note {{ $isRtl ? 'pret-footer-note--rtl' : 'pret-footer-note--ltr' }}">
                <p class="pret-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="pret-footer-thanks">{{ __('pdf.thank_you') }}</p>
    </div>
</body>
</html>
