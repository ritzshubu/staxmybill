@php
    $pdfLocale = app()->getLocale();
    $isRtl = $pdfLocale === 'ar';
    $statusKey = strtolower($booking['status'] ?? '');
    $statusBadgeClass = [
        'pending' => 'book-status--pending',
        'confirmed' => 'book-status--confirmed',
        'cancelled' => 'book-status--cancelled',
        'completed' => 'book-status--completed',
    ][$statusKey] ?? 'book-status--default';
@endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Booking - #{{$booking['id']}}</title>
    @php
        // Price formatting helper function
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

        $bookingPdfCssPath = public_path('css/booking_pdf.css');
    @endphp
    @if (is_file($bookingPdfCssPath) && is_readable($bookingPdfCssPath))
        <style>{!! file_get_contents($bookingPdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <!-- Header Section -->
    <table class="book-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="book-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="book-logo">
                @endif
            </td>
            <td class="book-cell-header">
                <div class="book-title">{{ __('pdf.booking') }}</div>
                <div class="book-ref-badge">{{$booking['Ref'] ?? '#'.$booking['id']}}</div>
                <table class="book-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="book-meta-label">Date:</td>
                        <td class="book-meta-value">
                            @php
                                $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                $dateTime = \Carbon\Carbon::parse($booking['booking_date']);
                                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                $formattedDate = $dateTime->format($phpDateFormat);
                            @endphp
                            {{$formattedDate}}
                        </td>
                    </tr>
                    <tr>
                        <td class="book-meta-label">{{ __('pdf.reference') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="book-meta-value">{{$booking['Ref'] ?? '#'.$booking['id']}}</td>
                    </tr>
                    <tr>
                        <td class="book-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="book-meta-value">
                            <span class="book-status-badge {{ $statusBadgeClass }}">{{$booking['status']}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Divider -->
    <div class="book-divider"></div>

    <!-- Customer & Company Info Section -->
    <table class="book-cards-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="book-card-cell">
                <div class="book-card">
                    <div class="book-card-hd">
                        <div class="book-card-hd-title">{{ __('pdf.customer') }}</div>
                    </div>
                    <div class="book-card-body">
                        <div class="book-card-name">{{$booking['customer_name']}}</div>
                        <div class="book-card-details">
                            @if($booking['customer_phone'] && $booking['customer_phone'] !== '-')
                                <div><strong class="book-card-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$booking['customer_phone']}}</div>
                            @endif
                            @if($booking['customer_email'] && $booking['customer_email'] !== '-')
                                <div><strong class="book-card-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$booking['customer_email']}}</div>
                            @endif
                            @if($booking['customer_adr'] && $booking['customer_adr'] !== '-')
                                <div><strong class="book-card-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$booking['customer_adr']}}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <td class="book-card-gap"></td>
            <td class="book-card-cell">
                <div class="book-card">
                    <div class="book-card-hd">
                        <div class="book-card-hd-title">{{ __('pdf.company_info') }}</div>
                    </div>
                    <div class="book-card-body">
                        <div class="book-card-name">{{$setting['CompanyName']}}</div>
                        <div class="book-card-details">
                            <div><strong class="book-card-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyPhone']}}</div>
                            <div><strong class="book-card-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['email']}}</div>
                            <div><strong class="book-card-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$setting['CompanyAdress']}}</div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Booking Details Table -->
    <table class="book-details-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="book-details-thead-row">
                <th class="book-details-th book-details-th--label">{{ __('pdf.service_details') }}</th>
                <th class="book-details-th--value">{{ __('pdf.value') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr class="book-data-row--a">
                <td class="book-data-label">{{ __('pdf.service') }}</td>
                <td class="book-data-value">{{$booking['product_name']}}</td>
            </tr>
            <tr class="book-data-row--b">
                <td class="book-data-label">{{ __('pdf.price') }}</td>
                <td class="book-data-value--price">
                    @if($booking['price'] && $booking['price'] > 0)
                        {{$symbol}} {{formatPrice((float)$booking['price'], 2, $priceFormat)}}
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr class="book-data-row--a">
                <td class="book-data-label">Booking Date</td>
                <td class="book-data-value">
                    @php
                        $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                        $dateTime = \Carbon\Carbon::parse($booking['booking_date']);
                        $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                        $formattedDate = $dateTime->format($phpDateFormat);
                    @endphp
                    {{$formattedDate}}
                </td>
            </tr>
            <tr class="book-data-row--b">
                <td class="book-data-label">{{ __('pdf.start_time') }}</td>
                <td class="book-data-value">{{$booking['booking_time']}}</td>
            </tr>
            @if($booking['booking_end_time'])
            <tr class="book-data-row--a">
                <td class="book-data-label">{{ __('pdf.end_time') }}</td>
                <td class="book-data-value">{{$booking['booking_end_time']}}</td>
            </tr>
            @endif
            <tr class="{{ $booking['booking_end_time'] ? 'book-data-row--b' : 'book-data-row--a' }}">
                <td class="book-data-label">{{ __('pdf.status') }}</td>
                <td class="book-data-value">
                    <span class="book-status-badge {{ $statusBadgeClass }}">{{$booking['status']}}</span>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Notes Section -->
    @if($booking['notes'])
    <div class="book-notes {{ $isRtl ? 'book-notes--rtl' : 'book-notes--ltr' }}">
        <div class="book-notes-title">{{ __('pdf.notes') }}</div>
        <div class="book-notes-body">{{$booking['notes']}}</div>
    </div>
    @endif

    <!-- Footer -->
    <div class="book-footer-wrap">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="book-footer-invoice {{ $isRtl ? 'book-footer-invoice--rtl' : 'book-footer-invoice--ltr' }}">
                <p class="book-footer-invoice-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <div class="book-footer-thanks-wrap">
            <p class="book-footer-thanks">{{ __('pdf.thank_you_booking') }}</p>
        </div>
    </div>
</body>
</html>
