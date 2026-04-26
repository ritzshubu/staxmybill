@php $pdfLocale = app()->getLocale(); $isRtl = $pdfLocale === 'ar'; @endphp
<!doctype html>
<html lang="{{ $pdfLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>{{ __('pdf.customer_ledger') }}</title>
  @php
    $priceFormat = $settings->price_format ?? null;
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
    $pdfCssPath = public_path('css/customer_ledger_pdf.css');
  @endphp
  @if (is_file($pdfCssPath) && is_readable($pdfCssPath))
    <style>{!! file_get_contents($pdfCssPath) !!}</style>
  @endif
</head>
<body class="{{ $isRtl ? 'rtl' : '' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

  @php
    function pillSale($status) {
      $s = strtolower(trim((string)$status));
      if (preg_match('/\b(completed|approved|fulfilled|closed)\b/', $s)) return 'ledg-pill ledg-pill--success';
      if (preg_match('/\b(pending|awaiting|on hold)\b/', $s))        return 'ledg-pill ledg-pill--warn';
      if (preg_match('/\b(sent|shipped|in transit)\b/', $s))         return 'ledg-pill ledg-pill--info';
      if (preg_match('/\b(canceled|cancelled|rejected|void)\b/', $s)) return 'ledg-pill ledg-pill--danger';
      return 'ledg-pill';
    }

    function pillPayment($status) {
      $s = strtolower(trim((string)$status));
      if (preg_match('/\b(unpaid|not\s*paid|overdue|failed|due)\b/', $s)) return 'ledg-pill ledg-pill--danger';
      if (preg_match('/\b(partial|partially\s*paid|part-?paid)\b/', $s))  return 'ledg-pill ledg-pill--warn';
      if (preg_match('/\b(paid|settled|paid\s*in\s*full)\b/', $s))        return 'ledg-pill ledg-pill--success';
      return 'ledg-pill';
    }

    $salesGrandSum = $sales->sum('GrandTotal');
    $salesPaidSum  = $sales->sum('paid_amount');
    $salesDueSum   = $sales->sum(function($s){ return (float)($s->GrandTotal ?? 0) - (float)($s->paid_amount ?? 0); });

    $paymentsSum   = $payments->sum('montant');

    $quotesGrand   = $quotations->sum('GrandTotal');

    $retGrandSum   = $returns->sum('GrandTotal');
    $retPaidSum    = $returns->sum('paid_amount');
    $retDueSum     = $returns->sum(function($r){ return (float)($r->GrandTotal ?? 0) - (float)($r->paid_amount ?? 0); });

    $qsOpeningBalance = (float)($client->opening_balance ?? 0);
    $qsSalesGrand   = (float)($client->salesGrand ?? $salesGrandSum);
    $qsSalesPaid    = (float)($client->salesPaid  ?? $salesPaidSum);
    $qsSaleDue      = (float)($client->sale_due   ?? ($qsSalesGrand - $qsSalesPaid));

    $qsReturnsDue   = (float)($client->return_due ?? $retDueSum);
    $qsPaymentsTot  = (float)($client->paymentsTotal ?? $paymentsSum);
    $qsQuotesGrand  = (float)($client->quotationsTotal ?? $quotesGrand);

    $qsNetBalance   = isset($client->netBalance)
                      ? (float)$client->netBalance
                      : ($qsOpeningBalance + $qsSaleDue - $qsReturnsDue);
  @endphp

  <div class="ledg-header ledg-wrap">
    <div class="ledg-h-top">
      <div class="ledg-h-left">
        <div class="ledg-title">{{ __('pdf.customer_ledger') }}</div>
        <div class="ledg-muted">Generated at: {{ now()->format('Y-m-d H:i') }}</div>
      </div>
      <div class="ledg-h-right">
        {{-- (Optional) Logo / Company Name --}}
      </div>
    </div>

    <div class="ledg-client-box">
      <div class="ledg-client-col">
        <div class="ledg-client-left">
          <strong>{{ $client->name }}</strong><br>
          Code: {{ $client->code ?? '-' }}<br>
          City: {{ $client->city ?? '-' }}, Country: {{ $client->country ?? '-' }}
        </div>
        <div class="ledg-client-right">
          Email: {{ $client->email ?? '-' }}<br>
          Phone: {{ $client->phone ?? '-' }}<br>
          Tax #: {{ $client->tax_number ?? '-' }}
        </div>
      </div>
    </div>
  </div>

  <div class="ledg-stats ledg-wrap">
    <div class="ledg-kpi-grid">
      <div class="ledg-kpi">
        <div class="ledg-kpi-label">{{ __('pdf.opening_balance') }}</div>
        <div class="ledg-kpi-value{{ $qsOpeningBalance > 0 ? ' ledg-text-danger' : '' }}">{{ formatPrice($qsOpeningBalance, 2, $priceFormat) }}</div>
      </div>
      <div class="ledg-kpi">
        <div class="ledg-kpi-label">Sales (Grand)</div>
        <div class="ledg-kpi-value">{{ formatPrice($qsSalesGrand, 2, $priceFormat) }}</div>
      </div>
      <div class="ledg-kpi">
        <div class="ledg-kpi-label">Sales (Paid)</div>
        <div class="ledg-kpi-value">{{ formatPrice($qsSalesPaid, 2, $priceFormat) }}</div>
      </div>
      <div class="ledg-kpi">
        <div class="ledg-kpi-label">Sales (Due)</div>
        <div class="ledg-kpi-value ledg-text-danger">{{ formatPrice($qsSaleDue, 2, $priceFormat) }}</div>
      </div>

      <div class="ledg-kpi">
        <div class="ledg-kpi-label">Returns (Due)</div>
        <div class="ledg-kpi-value ledg-text-warning">{{ formatPrice($qsReturnsDue, 2, $priceFormat) }}</div>
      </div>
      <div class="ledg-kpi">
        <div class="ledg-kpi-label">Payments (Total)</div>
        <div class="ledg-kpi-value">{{ formatPrice($qsPaymentsTot, 2, $priceFormat) }}</div>
      </div>
      <div class="ledg-kpi">
        <div class="ledg-kpi-label">Quotations (Grand)</div>
        <div class="ledg-kpi-value">{{ formatPrice($qsQuotesGrand, 2, $priceFormat) }}</div>
      </div>

      <div class="ledg-kpi">
        <div class="ledg-kpi-label">{{ __('pdf.net_balance') }}</div>
        <div class="ledg-kpi-value{{ $qsNetBalance >= 0 ? ' ledg-text-danger' : ' ledg-text-success' }}">
          {{ formatPrice($qsNetBalance, 2, $priceFormat) }}
        </div>
      </div>
    </div>
  </div>

  @if($qsOpeningBalance != 0)
  <h3 class="ledg-section-heading">Opening Balance (Previous Dues)</h3>
  <table class="ledg-table ledg-avoid-break">
    <thead>
      <tr>
        <th class="ledg-w-20">{{ __('pdf.type') }}</th>
        <th class="ledg-w-20">{{ __('pdf.description') }}</th>
        <th class="ledg-right ledg-w-20">{{ __('pdf.amount') }}</th>
        <th class="ledg-w-40">{{ __('pdf.notes') }}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>{{ __('pdf.opening_balance') }}</td>
        <td>Previous Dues (Before System Start)</td>
        <td class="ledg-right{{ $qsOpeningBalance > 0 ? ' ledg-text-danger' : '' }}">{{ formatPrice($qsOpeningBalance, 2, $priceFormat) }}</td>
        <td>{{ __('pdf.balance_carried_forward') }}</td>
      </tr>
    </tbody>
  </table>
  @endif

  <h3 class="ledg-section-heading">{{ __('pdf.sales') }}</h3>
  <table class="ledg-table ledg-avoid-break">
    <thead>
      <tr>
        <th class="ledg-w-12">{{ __('pdf.date') }}</th>
        <th class="ledg-w-14">{{ __('pdf.ref') }}</th>
        <th class="ledg-w-18">{{ __('pdf.warehouse') }}</th>
        <th class="ledg-w-12">{{ __('pdf.status') }}</th>
        <th class="ledg-right ledg-w-14">{{ __('pdf.grand_total') }}</th>
        <th class="ledg-right ledg-w-14">{{ __('pdf.paid') }}</th>
        <th class="ledg-right ledg-w-14">{{ __('pdf.due') }}</th>
        <th class="ledg-w-12">{{ __('pdf.payment_status') }}</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($sales as $s)
      <tr>
        <td>
            @php
                $dateFormat = $settings->date_format ?? 'YYYY-MM-DD';
                $dateTime = \Carbon\Carbon::parse($s->date);
                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                $hasTime = strpos($s->date, ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $s->date);
                if ($hasTime) {
                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                    if (preg_match('/:\d{2}:\d{2}/', $s->date)) {
                        $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s');
                    }
                } else {
                    $formattedDate = $dateTime->format($phpDateFormat);
                }
            @endphp
            {{$formattedDate}}
        </td>
        <td>{{ $s->Ref }}</td>
        <td>{{ optional($s->warehouse)->name }}</td>
        <td><span class="{{ pillSale($s->statut) }}">{{ $s->statut }}</span></td>
        <td class="ledg-right">{{ formatPrice($s->GrandTotal, 2, $priceFormat) }}</td>
        <td class="ledg-right">{{ formatPrice($s->paid_amount, 2, $priceFormat) }}</td>
        <td class="ledg-right">{{ formatPrice(($s->GrandTotal - $s->paid_amount), 2, $priceFormat) }}</td>
        <td><span class="{{ pillPayment($s->payment_statut) }}">{{ $s->payment_statut }}</span></td>
      </tr>
      @empty
      <tr><td colspan="8">No sales found.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" class="ledg-right">{{ __('pdf.totals') }}</td>
        <td class="ledg-right">{{ formatPrice($salesGrandSum, 2, $priceFormat) }}</td>
        <td class="ledg-right">{{ formatPrice($salesPaidSum, 2, $priceFormat) }}</td>
        <td class="ledg-right">{{ formatPrice($salesDueSum, 2, $priceFormat) }}</td>
        <td></td>
      </tr>
    </tfoot>
  </table>

  <h3 class="ledg-section-heading">{{ __('pdf.payments') }}</h3>
  <table class="ledg-table ledg-avoid-break">
    <thead>
      <tr>
        <th class="ledg-w-14">{{ __('pdf.date') }}</th>
        <th class="ledg-w-16">{{ __('pdf.payment_ref') }}</th>
        <th class="ledg-w-12">{{ __('pdf.type') }}</th>
        <th class="ledg-w-16">{{ __('pdf.sale_ref') }}</th>
        <th class="ledg-w-18">{{ __('pdf.method') }}</th>
        <th class="ledg-right ledg-w-18">{{ __('pdf.amount') }}</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($payments as $p)
      <tr>
        <td>
            @php
                $dateFormat = $settings->date_format ?? 'YYYY-MM-DD';
                $dateTime = \Carbon\Carbon::parse($p->date);
                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                $hasTime = strpos($p->date, ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $p->date);
                if ($hasTime) {
                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                    if (preg_match('/:\d{2}:\d{2}/', $p->date)) {
                        $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s');
                    }
                } else {
                    $formattedDate = $dateTime->format($phpDateFormat);
                }
            @endphp
            {{$formattedDate}}
        </td>
        <td>{{ $p->Ref }}</td>
        <td>
          @if(isset($p->payment_type) && $p->payment_type === 'opening_balance')
            <span class="ledg-pill ledg-pill--info">{{ __('pdf.opening_balance') }}</span>
          @else
            <span class="ledg-pill ledg-pill--success">{{ __('pdf.sale') }}</span>
          @endif
        </td>
        <td>{{ $p->Sale_Ref ?? '-' }}</td>
        <td>{{ $p->payment_method }}</td>
        <td class="ledg-right">{{ formatPrice($p->montant, 2, $priceFormat) }}</td>
      </tr>
      @empty
      <tr><td colspan="6">No payments found.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="5" class="ledg-right">Total Payments</td>
        <td class="ledg-right">{{ formatPrice($paymentsSum, 2, $priceFormat) }}</td>
      </tr>
    </tfoot>
  </table>

  <h3 class="ledg-section-heading">{{ __('pdf.quotations') }}</h3>
  <table class="ledg-table ledg-avoid-break">
    <thead>
      <tr>
        <th class="ledg-w-16">{{ __('pdf.date') }}</th>
        <th class="ledg-w-20">{{ __('pdf.ref') }}</th>
        <th class="ledg-w-18">{{ __('pdf.status') }}</th>
        <th class="ledg-w-28">{{ __('pdf.warehouse') }}</th>
        <th class="ledg-right ledg-w-18">{{ __('pdf.grand_total') }}</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($quotations as $q)
      <tr>
        <td>
            @php
                $dateFormat = $settings->date_format ?? 'YYYY-MM-DD';
                $dateTime = \Carbon\Carbon::parse($q->date);
                $phpDateFormat = str_replace(['YYYY', 'MM', 'DD'], ['Y', 'm', 'd'], $dateFormat);
                $hasTime = strpos($q->date, ' ') !== false && preg_match('/\d{1,2}:\d{2}/', $q->date);
                if ($hasTime) {
                    $formattedDate = $dateTime->format($phpDateFormat . ' H:i');
                    if (preg_match('/:\d{2}:\d{2}/', $q->date)) {
                        $formattedDate = $dateTime->format($phpDateFormat . ' H:i:s');
                    }
                } else {
                    $formattedDate = $dateTime->format($phpDateFormat);
                }
            @endphp
            {{$formattedDate}}
        </td>
        <td>{{ $q->Ref }}</td>
        <td><span class="{{ pillSale($q->statut) }}">{{ $q->statut }}</span></td>
        <td>{{ optional($q->warehouse)->name }}</td>
        <td class="ledg-right">{{ formatPrice($q->GrandTotal, 2, $priceFormat) }}</td>
      </tr>
      @empty
      <tr><td colspan="5">No quotations found.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" class="ledg-right">{{ __('pdf.total_quotations') }}</td>
        <td class="ledg-right">{{ formatPrice($quotesGrand, 2, $priceFormat) }}</td>
      </tr>
    </tfoot>
  </table>

  <h3 class="ledg-section-heading">{{ __('pdf.returns') }}</h3>
  <table class="ledg-table ledg-avoid-break">
    <thead>
      <tr>
        <th class="ledg-w-16">{{ __('pdf.ref') }}</th>
        <th class="ledg-w-14">{{ __('pdf.status') }}</th>
        <th class="ledg-w-18">{{ __('pdf.sale_ref') }}</th>
        <th class="ledg-w-24">{{ __('pdf.warehouse') }}</th>
        <th class="ledg-right ledg-w-12">{{ __('pdf.grand_total') }}</th>
        <th class="ledg-right ledg-w-8">{{ __('pdf.paid') }}</th>
        <th class="ledg-right ledg-w-8">{{ __('pdf.due') }}</th>
        <th class="ledg-w-12">{{ __('pdf.payment_status') }}</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($returns as $r)
      <tr>
        <td>{{ $r->Ref }}</td>
        <td><span class="{{ pillSale($r->statut) }}">{{ $r->statut }}</span></td>
        <td>{{ optional($r->sale)->Ref ?? '---' }}</td>
        <td>{{ optional($r->warehouse)->name }}</td>
        <td class="ledg-right">{{ number_format($r->GrandTotal, 2) }}</td>
        <td class="ledg-right">{{ number_format($r->paid_amount, 2) }}</td>
        <td class="ledg-right">{{ number_format(($r->GrandTotal - $r->paid_amount), 2) }}</td>
        <td><span class="{{ pillPayment($r->payment_statut) }}">{{ $r->payment_statut }}</span></td>
      </tr>
      @empty
      <tr><td colspan="8">No returns found.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" class="ledg-right">{{ __('pdf.totals') }}</td>
        <td class="ledg-right">{{ formatPrice($retGrandSum, 2, $priceFormat) }}</td>
        <td class="ledg-right">{{ formatPrice($retPaidSum, 2, $priceFormat) }}</td>
        <td class="ledg-right">{{ formatPrice($retDueSum, 2, $priceFormat) }}</td>
        <td></td>
      </tr>
    </tfoot>
  </table>

</body>
</html>
