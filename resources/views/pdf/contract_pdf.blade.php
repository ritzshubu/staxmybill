@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Contract - {{ $contract['contract_number'] }}</title>
    @php $contractPdfCssPath = public_path('css/contract_pdf.css'); @endphp
    @if (is_file($contractPdfCssPath) && is_readable($contractPdfCssPath))
        <style>{!! file_get_contents($contractPdfCssPath) !!}</style>
    @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}">
    <table class="con-header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="con-cell-logo">
                @if(!empty($setting['logo']))
                    @php
                        $logoPath = public_path(upload_path('settings').'/'.$setting['logo']);
                        $logoSrc = null;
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
                    @endphp
                    @if($logoSrc)
                        <img src="{{ $logoSrc }}" alt="Logo" class="con-logo">
                    @endif
                @endif
            </td>
            <td class="con-cell-title">
                <div class="con-title">Contract</div>
                <div class="con-ref-badge">{{ $contract['contract_number'] }}</div>
            </td>
        </tr>
    </table>
    <div class="con-divider"></div>

    <table class="con-data-table" cellpadding="0" cellspacing="0">
        <tr class="con-data-thead">
            <th class="con-data-th con-data-th--narrow">Field</th>
            <th class="con-data-th">Value</th>
        </tr>
        <tr class="con-data-row"><td class="con-data-label">Subject</td><td class="con-data-value">{{ $contract['subject'] }}</td></tr>
        <tr class="con-data-row"><td class="con-data-label">Customer</td><td class="con-data-value">{{ $contract['customer_name'] }}</td></tr>
        @if(!empty($contract['project_name']))
        <tr class="con-data-row"><td class="con-data-label">Project</td><td class="con-data-value">{{ $contract['project_name'] }}</td></tr>
        @endif
        <tr class="con-data-row"><td class="con-data-label">Value (USD)</td><td class="con-data-value">{{ $contract['value_formatted'] }}</td></tr>
        <tr class="con-data-row"><td class="con-data-label">Type</td><td class="con-data-value">{{ $contract['type'] ?? '-' }}</td></tr>
        <tr class="con-data-row"><td class="con-data-label">Start Date</td><td class="con-data-value">{{ $contract['start_date'] }}</td></tr>
        <tr class="con-data-row"><td class="con-data-label">End Date</td><td class="con-data-value">{{ $contract['end_date'] }}</td></tr>
        <tr class="con-data-row"><td class="con-data-label">Status</td><td class="con-data-value">{{ ucfirst($contract['status']) }}</td></tr>
    </table>

    @if(!empty($contract['description']))
    <div class="con-desc-block">
        <div class="con-desc-title">Description</div>
        <div class="con-desc-body">{{ $contract['description'] }}</div>
    </div>
    @endif

    @if($contract['signer_name'] || $contract['signed_at'] || $contract['signed_ip'])
    <div class="con-signature-box">
        <div class="con-signature-title">Signature</div>
        <div class="con-signature-lines">
            @if($contract['signer_name'])<div>Signed by: {{ $contract['signer_name'] }}</div>@endif
            @if($contract['signed_at'])<div>Date: {{ $contract['signed_at'] }}</div>@endif
            @if($contract['signed_ip'])<div>IP: {{ $contract['signed_ip'] }}</div>@endif
        </div>
    </div>
    @endif

    <div class="con-footer">
        <p class="con-footer-text">{{ $setting['CompanyName'] ?? '' }} — Contract {{ $contract['contract_number'] }}</p>
    </div>
</body>
</html>
