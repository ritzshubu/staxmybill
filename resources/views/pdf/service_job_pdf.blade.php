@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Service Job - #{{$job['id']}}</title>
    @php
        $sjpBadgeMap = [
            'pending' => 'sjp-badge sjp-badge--pending',
            'in_progress' => 'sjp-badge sjp-badge--in_progress',
            'completed' => 'sjp-badge sjp-badge--completed',
            'cancelled' => 'sjp-badge sjp-badge--cancelled',
        ];
        $pdfCssPath = public_path('css/service_job_pdf.css');
    @endphp
    @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
        <style>{!! file_get_contents($pdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <table class="sjp-header-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sjp-cell-logo">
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
                    <img src="{{ $logoSrc }}" alt="Logo" class="sjp-logo">
                @endif
            </td>
            <td class="sjp-cell-title">
                <div class="sjp-title">{{ __('pdf.service_job') }}</div>
                <div class="sjp-ref-badge">{{$job['Ref'] ?? '#'.$job['id']}}</div>
                <table class="sjp-meta-table" cellpadding="3" cellspacing="0">
                    <tr>
                        <td class="sjp-meta-label">{{ __('pdf.date') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sjp-meta-value">
                            @if($job['scheduled_date'])
                                @php
                                    $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                                    $dateTime = \Carbon\Carbon::parse($job['scheduled_date']);
                                    $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                                    $formattedDate = $dateTime->format($phpDateFormat);
                                @endphp
                                {{$formattedDate}}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="sjp-meta-label">Reference:</td>
                        <td class="sjp-meta-value">{{$job['Ref'] ?? '#'.$job['id']}}</td>
                    </tr>
                    <tr>
                        <td class="sjp-meta-label">{{ __('pdf.status') }}{{ $isRtl ? '' : ':' }}</td>
                        <td class="sjp-meta-value--badge">
                            @php
                                $sjpStatusKey = strtolower($job['status']);
                                $sjpHdrBadgeClass = $sjpBadgeMap[$sjpStatusKey] ?? 'sjp-badge sjp-badge--default';
                                $sjpStatusLabel = ucfirst(str_replace('_', ' ', $job['status']));
                            @endphp
                            <span class="{{ $sjpHdrBadgeClass }}">{{$sjpStatusLabel}}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="sjp-divider"></div>

    <table class="sjp-panels-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <tr>
            <td class="sjp-col-48">
                <div class="sjp-card">
                    <div class="sjp-card-hdr">
                        <div class="sjp-card-hdr-title">{{ __('pdf.customer') }}</div>
                    </div>
                    <div class="sjp-card-body">
                        <div class="sjp-party-name">{{$job['client_name']}}</div>
                        <div class="sjp-party-lines">
                            @if($job['client_phone'] && $job['client_phone'] !== '-')
                                <div class="sjp-party-line"><strong class="sjp-strong">{{ __('pdf.phone') }}{{ $isRtl ? '' : ':' }}</strong> {{$job['client_phone']}}</div>
                            @endif
                            @if($job['client_email'] && $job['client_email'] !== '-')
                                <div class="sjp-party-line"><strong class="sjp-strong">{{ __('pdf.email') }}{{ $isRtl ? '' : ':' }}</strong> {{$job['client_email']}}</div>
                            @endif
                            @if($job['client_adr'] && $job['client_adr'] !== '-')
                                <div class="sjp-party-line"><strong class="sjp-strong">{{ __('pdf.address') }}{{ $isRtl ? '' : ':' }}</strong> {{$job['client_adr']}}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <td class="sjp-col-gap"></td>
            <td class="sjp-col-48">
                <div class="sjp-card">
                    <div class="sjp-card-hdr">
                        <div class="sjp-card-hdr-title">COMPANY</div>
                    </div>
                    <div class="sjp-card-body">
                        <div class="sjp-party-name">{{$setting['CompanyName']}}</div>
                        <div class="sjp-party-lines">
                            <div class="sjp-party-line"><strong class="sjp-strong">Phone:</strong> {{$setting['CompanyPhone']}}</div>
                            <div class="sjp-party-line"><strong class="sjp-strong">Email:</strong> {{$setting['email']}}</div>
                            <div class="sjp-party-line"><strong class="sjp-strong">Address:</strong> {{$setting['CompanyAdress']}}</div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="sjp-details-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="sjp-details-thead">
                <th class="sjp-th">{{ __('pdf.job_details') }}</th>
                <th class="sjp-th sjp-th--right">{{ __('pdf.value') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr class="sjp-detail-row sjp-detail-row--white">
                <td class="sjp-detail-label">{{ __('pdf.service_item') }}</td>
                <td class="sjp-detail-value">{{$job['service_item']}}</td>
            </tr>
            @if($job['job_type'])
            <tr class="sjp-detail-row sjp-detail-row--gray">
                <td class="sjp-detail-label">Job Type</td>
                <td class="sjp-detail-value">{{$job['job_type']}}</td>
            </tr>
            @endif
            <tr class="sjp-detail-row {{ $job['job_type'] ? 'sjp-detail-row--white' : 'sjp-detail-row--gray' }}">
                <td class="sjp-detail-label">{{ __('pdf.technician') }}</td>
                <td class="sjp-detail-value">{{$job['technician_name']}}</td>
            </tr>
            @if($job['scheduled_date'])
            <tr class="sjp-detail-row sjp-detail-row--gray">
                <td class="sjp-detail-label">Scheduled Date</td>
                <td class="sjp-detail-value">
                    @php
                        $dateFormat = $setting['date_format'] ?? 'YYYY-MM-DD';
                        $dateTime = \Carbon\Carbon::parse($job['scheduled_date']);
                        $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                        $formattedDate = $dateTime->format($phpDateFormat);
                    @endphp
                    {{$formattedDate}}
                </td>
            </tr>
            @endif
            @if($job['started_at'])
            <tr class="sjp-detail-row sjp-detail-row--white">
                <td class="sjp-detail-label">{{ __('pdf.started_at') }}</td>
                <td class="sjp-detail-value">
                    @php
                        $startedDate = \Carbon\Carbon::parse($job['started_at']);
                        $formattedStarted = $startedDate->format('Y-m-d H:i');
                    @endphp
                    {{$formattedStarted}}
                </td>
            </tr>
            @endif
            @if($job['completed_at'])
            <tr class="sjp-detail-row sjp-detail-row--gray">
                <td class="sjp-detail-label">{{ __('pdf.completed_at') }}</td>
                <td class="sjp-detail-value">
                    @php
                        $completedDate = \Carbon\Carbon::parse($job['completed_at']);
                        $formattedCompleted = $completedDate->format('Y-m-d H:i');
                    @endphp
                    {{$formattedCompleted}}
                </td>
            </tr>
            @endif
            <tr class="sjp-detail-row {{ $job['completed_at'] ? 'sjp-detail-row--white' : 'sjp-detail-row--gray' }}">
                <td class="sjp-detail-label">{{ __('pdf.status') }}</td>
                <td class="sjp-detail-value">
                    @php
                        $sjpStatusKey2 = strtolower($job['status']);
                        $sjpBodyBadgeClass = $sjpBadgeMap[$sjpStatusKey2] ?? 'sjp-badge sjp-badge--default';
                        $sjpStatusLabel2 = ucfirst(str_replace('_', ' ', $job['status']));
                    @endphp
                    <span class="{{ $sjpBodyBadgeClass }}">{{$sjpStatusLabel2}}</span>
                </td>
            </tr>
        </tbody>
    </table>

    @if(!empty($job['checklist']) && count($job['checklist']) > 0)
    <table class="sjp-checklist-table" cellpadding="0" cellspacing="0" {{ $isRtl ? 'dir="rtl"' : '' }}>
        <thead>
            <tr class="sjp-checklist-thead">
                <th class="sjp-checklist-th sjp-checklist-th--narrow">✓</th>
                <th class="sjp-checklist-th sjp-checklist-th--cat">Category</th>
                <th class="sjp-checklist-th">Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach($job['checklist'] as $index => $item)
            <tr class="sjp-checklist-row {{ $index % 2 == 0 ? 'sjp-checklist-row--even' : 'sjp-checklist-row--odd' }}">
                <td class="sjp-check-cell {{ $item['is_completed'] ? 'sjp-check-cell--done' : 'sjp-check-cell--open' }}">
                    {{$item['is_completed'] ? '✓' : '○'}}
                </td>
                <td class="sjp-check-cat">{{$item['category_name'] ?? '-'}}</td>
                <td class="sjp-check-item {{ $item['is_completed'] ? 'sjp-check-item--struck' : '' }}">{{$item['item_name']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if($job['notes'])
    <div class="sjp-notes">
        <div class="sjp-notes-title">NOTES</div>
        <div class="sjp-notes-body">{{$job['notes']}}</div>
    </div>
    @endif

    <div class="sjp-footer">
        @if($setting['is_invoice_footer'] && $setting['invoice_footer'] !==null)
            <div class="sjp-footer-note {{ $isRtl ? 'sjp-footer-note--rtl' : 'sjp-footer-note--ltr' }}">
                <p class="sjp-footer-note-text">{{$setting['invoice_footer']}}</p>
            </div>
        @endif
        <div class="sjp-footer-msg">
            <p class="sjp-footer-thanks">Thank you for your business!</p>
        </div>
    </div>
</body>
</html>
