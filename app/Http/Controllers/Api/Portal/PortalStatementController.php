<?php

namespace App\Http\Controllers\Api\Portal;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PortalStatementController extends Controller
{
    /**
     * GET /api/portal/statement - Account statement (ledger) for the authenticated client.
     */
    public function index(Request $request)
    {
        $portalClient = Auth::guard('portal')->user();
        $this->assertPortalActive($portalClient);

        $clientId = $portalClient->client_id;
        $client = Client::findOrFail($clientId);

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $sales = Sale::whereNull('deleted_at')
            ->where('client_id', $clientId)
            ->where('statut', 'completed')
            ->when($fromDate, fn ($q) => $q->where('date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->where('date', '<=', $toDate))
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $payments = DB::table('payment_sales')
            ->whereNull('payment_sales.deleted_at')
            ->join('sales', 'payment_sales.sale_id', '=', 'sales.id')
            ->where('sales.client_id', $clientId)
            ->when($fromDate, fn ($q) => $q->where('payment_sales.date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->where('payment_sales.date', '<=', $toDate))
            ->select('payment_sales.date', 'payment_sales.Ref', 'payment_sales.montant', 'sales.Ref as sale_ref')
            ->orderBy('payment_sales.date')
            ->orderBy('payment_sales.id')
            ->get();

        $openingBalance = (float) ($client->opening_balance ?? 0);

        $entries = [];
        foreach ($sales as $sale) {
            $entries[] = [
                'date' => $sale->date,
                'type' => 'invoice',
                'ref' => $sale->Ref,
                'description' => 'Invoice',
                'debit' => (float) $sale->GrandTotal,
                'credit' => 0,
            ];
        }
        foreach ($payments as $pmt) {
            $entries[] = [
                'date' => $pmt->date,
                'type' => 'payment',
                'ref' => $pmt->Ref,
                'description' => 'Payment for ' . ($pmt->sale_ref ?? ''),
                'debit' => 0,
                'credit' => (float) $pmt->montant,
            ];
        }

        usort($entries, function ($a, $b) {
            $d = strcmp($a['date'], $b['date']);
            return $d !== 0 ? $d : (($a['type'] === 'invoice' ? 0 : 1) - ($b['type'] === 'invoice' ? 0 : 1));
        });

        $balance = $openingBalance;
        foreach ($entries as &$e) {
            if ($e['type'] === 'invoice') {
                $balance += $e['debit'];
            } else {
                $balance -= $e['credit'];
            }
            $e['balance'] = round($balance, 2);
        }

        return response()->json([
            'client' => [
                'name' => $client->name,
                'email' => $client->email,
                'opening_balance' => $openingBalance,
            ],
            'opening_balance' => $openingBalance,
            'entries' => $entries,
            'closing_balance' => $balance,
        ]);
    }

    private function assertPortalActive($portalClient): void
    {
        if ((int) $portalClient->status !== 1) {
            abort(403, 'Portal access is disabled');
        }
    }
}
