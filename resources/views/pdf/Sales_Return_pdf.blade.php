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
    <title>Sales Return - {{$return_sale['Ref']}}</title>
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
        $pdfCssPath = public_path('css/sales_return_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="sret-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sret-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="sret-logo">
                @endif
            </td>
            <td class="sret-cell-title">
                <div class="sret-title">{{ __('pdf.sales_return') }}</div>
                <div class="sret-ref-badge">{{$return_sale['Ref']}}</div>
                <table class="sret-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="sret-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sret-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($return_sale['date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $hasTime = strpos($return_sale['date'], ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $return_sale['date']);
                                if ($hasTime) {
                                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                                    if (preg_match('/:\d{2}:\d{2}/', $return_sale['date'])) {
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
                        <td class="sret-meta-label">Return #:</td>
                        <td class="sret-meta-value">{{$return_sale['Ref']}}</td>
                    </tr>
                    <tr>
                        <td class="sret-meta-label">Sale Ref:</td>
                        <td class="sret-meta-value">{{$return_sale['sale_ref']}}</td>
                    </tr>
                    <tr>
                        <td class="sret-meta-label">Status:</td>
                        <td class="sret-meta-value--badge">
                            @php
                                $sretStatusMap = [
                                    'completed' => 'sret-badge sret-badge--ok',
                                    'received' => 'sret-badge sret-badge--ok',
                                    'pending' => 'sret-badge sret-badge--pending',
                                ];
                                $sretStatusKey = strtolower($return_sale['statut']);
                                $sretStatusClass = $sretStatusMap[$sretStatusKey] ?? 'sret-badge sret-badge--default';
                            @endphp
                            <span class="{{ $sretStatusClass }}">{{$return_sale['statut']}}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="sret-meta-label">{{ __('pdf.payment') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sret-meta-value--badge">
                            @php
                                $sretPayMap = [
                                    'completed' => 'sret-badge sret-badge--ok',
                                    'received' => 'sret-badge sret-badge--ok',
                                    'pending' => 'sret-badge sret-badge--pending',
                                ];
                                $sretPayKey = strtolower($return_sale['payment_status']);
                                $sretPayClass = $sretPayMap[$sretPayKey] ?? 'sret-badge sret-badge--default';
                            @endphp
                            <span class="{{ $sretPayClass }}">{{$return_sale['payment_status']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="sret-divider"></div>

    <table class="sret-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sret-col-48">
                <div class="sret-card">
                    <div class="sret-card-hdr">
                        <div class="sret-card-hdr-title">{{ __('pdf.customer_info') }}</div>
                    </div>
                    <div class="sret-card-body">
                        <div class="sret-party-name">{{$return_sale['client_name']}}</div>
                        <table class="sret-info-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="sret-info-cell-val">{{$return_sale['client_phone']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="sret-info-cell-val">{{$return_sale['client_email']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="sret-info-cell-val">{{$return_sale['client_adr']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @if($return_sale['client_tax'])
                            <tr><td class="sret-info-cell-val">{{$return_sale['client_tax']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.tax_no') }}</strong></td></tr>
                            @endif
                            @else
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.phone') }}:</strong></td><td class="sret-info-val-ltr">{{$return_sale['client_phone']}}</td></tr>
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.email') }}:</strong></td><td class="sret-info-val-ltr">{{$return_sale['client_email']}}</td></tr>
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.address') }}:</strong></td><td class="sret-info-val-ltr">{{$return_sale['client_adr']}}</td></tr>
                            @if($return_sale['client_tax'])
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.tax_no') }}:</strong></td><td class="sret-info-val-ltr">{{$return_sale['client_tax']}}</td></tr>
                            @endif
                            @endif
                        </table>
                    </div>
                </div>
            </td>
            <td class="sret-col-gap"></td>
            <td class="sret-col-48">
                <div class="sret-card">
                    <div class="sret-card-hdr">
                        <div class="sret-card-hdr-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="sret-card-body">
                        <div class="sret-party-name">{{$setting['CompanyName']}}</div>
                        <table class="sret-info-table" cellpadding="0" cellspacing="0">
                            @if($isRtl)
                            <tr><td class="sret-info-cell-val">{{$setting['CompanyPhone']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.phone') }}</strong></td></tr>
                            <tr><td class="sret-info-cell-val">{{$setting['email']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.email') }}</strong></td></tr>
                            <tr><td class="sret-info-cell-val">{{$setting['CompanyAdress']}}</td><td class="sret-info-cell-lbl-rtl"><strong class="sret-strong">{{ __('pdf.address') }}</strong></td></tr>
                            @else
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.phone') }}:</strong></td><td class="sret-info-val-ltr">{{$setting['CompanyPhone']}}</td></tr>
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.email') }}:</strong></td><td class="sret-info-val-ltr">{{$setting['email']}}</td></tr>
                            <tr><td class="sret-info-cell-lbl-ltr"><strong class="sret-strong">{{ __('pdf.address') }}:</strong></td><td class="sret-info-val-ltr">{{$setting['CompanyAdress']}}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="sret-items-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="sret-items-thead">
                <th class="sret-th">{{ __('pdf.product') }}</th>
                <th class="sret-th sret-th--right">{{ __('pdf.price') }}</th>
                <th class="sret-th sret-th--right">{{ __('pdf.qty') }}</th>
                <th class="sret-th sret-th--right">{{ __('pdf.disc') }}</th>
                <th class="sret-th sret-th--right">{{ __('pdf.tax') }}</th>
                <th class="sret-th sret-th--right">{{ __('pdf.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 0; @endphp
            @foreach ($details as $detail)
            @php
                $sretRowClass = ($rowIndex % 2 == 0) ? 'sret-item-row sret-item-row--even' : 'sret-item-row sret-item-row--odd';
                $rowIndex++;
            @endphp
            <tr class="{{ $sretRowClass }}">
                <td class="sret-item-main">
                    <div class="sret-item-name">{{$detail['name']}}</div>
                    <div class="sret-item-code">{{ __('pdf.code') }} {{$detail['code']}}</div>
                    @if($detail['is_imei'] && $detail['imei_number'] !==null)
                        <div class="sret-item-imei">{{ __('pdf.sn') }} {{$detail['imei_number']}}</div>
                    @endif
                </td>
                <td class="sret-cell-num">{{$detail['price']}}</td>
                <td class="sret-cell-num">{{$detail['quantity']}} {{$detail['unitSale']}}</td>
                <td class="sret-cell-num sret-cell-disc">{{$detail['DiscountNet']}}</td>
                <td class="sret-cell-num">{{$detail['taxe']}}</td>
                <td class="sret-cell-num sret-cell-total">{{$detail['total']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="sret-summary-outer" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sret-summary-spacer"></td>
            <td class="sret-summary-cell">
                <table class="sret-summary-table" cellpadding="0" cellspacing="0">
                    @if($isRtl)
                    <tr class="sret-sum-row sret-sum-row--pink"><td class="sret-sum-amt-rtl">{{$symbol}} {{formatPrice((float)($return_sale['GrandTotal'] - $return_sale['TaxNet'] + $return_sale['discount'] - $return_sale['shipping']), 2, $priceFormat)}}</td><td class="sret-sum-lbl-rtl">{{ __('pdf.subtotal') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--white"><td class="sret-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$return_sale['TaxNet'], 2, $priceFormat)}}</td><td class="sret-sum-lbl-rtl">{{ __('pdf.order_tax') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--pink"><td class="sret-sum-amt-rtl sret-sum-amt-rtl--disc">- {{$symbol}} {{formatPrice((float)$return_sale['discount'], 2, $priceFormat)}}</td><td class="sret-sum-lbl-rtl">{{ __('pdf.discount') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--white"><td class="sret-sum-amt-rtl">{{$symbol}} {{formatPrice((float)$return_sale['shipping'], 2, $priceFormat)}}</td><td class="sret-sum-lbl-rtl">{{ __('pdf.shipping') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--total"><td class="sret-sum-amt-total-rtl">{{$symbol}} {{formatPrice((float)$return_sale['GrandTotal'], 2, $priceFormat)}}</td><td class="sret-sum-lbl-total-rtl">{{ __('pdf.total_return') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--paid"><td class="sret-sum-amt-paid-rtl">{{$symbol}} {{formatPrice((float)$return_sale['paid_amount'], 2, $priceFormat)}}</td><td class="sret-sum-lbl-paid-rtl">{{ __('pdf.refunded') }}{!! $rtlLabelSuffix !!}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--due"><td class="sret-sum-amt-due-rtl">{{$symbol}} {{formatPrice((float)$return_sale['due'], 2, $priceFormat)}}</td><td class="sret-sum-lbl-due-rtl">{{ __('pdf.amount_due') }}{!! $rtlLabelSuffix !!}</td></tr>
                    @else
                    <tr class="sret-sum-row sret-sum-row--pink"><td class="sret-sum-label-ltr">{{ __('pdf.subtotal') }}</td><td class="sret-sum-val-ltr">{{$symbol}} {{formatPrice((float)($return_sale['GrandTotal'] - $return_sale['TaxNet'] + $return_sale['discount'] - $return_sale['shipping']), 2, $priceFormat)}}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--white"><td class="sret-sum-label-ltr">{{ __('pdf.order_tax') }}</td><td class="sret-sum-val-ltr">{{$symbol}} {{formatPrice((float)$return_sale['TaxNet'], 2, $priceFormat)}}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--pink"><td class="sret-sum-label-ltr">{{ __('pdf.discount') }}</td><td class="sret-sum-val-ltr sret-sum-val-ltr--disc">- {{$symbol}} {{formatPrice((float)$return_sale['discount'], 2, $priceFormat)}}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--white"><td class="sret-sum-label-ltr">{{ __('pdf.shipping') }}</td><td class="sret-sum-val-ltr">{{$symbol}} {{formatPrice((float)$return_sale['shipping'], 2, $priceFormat)}}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--total"><td class="sret-sum-label-total-ltr">{{ __('pdf.total_return') }}</td><td class="sret-sum-val-total-ltr">{{$symbol}} {{formatPrice((float)$return_sale['GrandTotal'], 2, $priceFormat)}}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--paid"><td class="sret-sum-label-paid-ltr">{{ __('pdf.refunded') }}</td><td class="sret-sum-val-paid-ltr">{{$symbol}} {{formatPrice((float)$return_sale['paid_amount'], 2, $priceFormat)}}</td></tr>
                    <tr class="sret-sum-row sret-sum-row--due"><td class="sret-sum-label-due-ltr">{{ __('pdf.amount_due') }}</td><td class="sret-sum-val-due-ltr">{{$symbol}} {{formatPrice((float)$return_sale['due'], 2, $priceFormat)}}</td></tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <div class="sret-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="sret-footer-note {{ $isRtl ? 'sret-footer-note--rtl' : 'sret-footer-note--ltr' }}">
                <p class="sret-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <p class="sret-footer-thanks">{{ __('pdf.thank_you') }}</p>
    </div>
</body>
</html>
