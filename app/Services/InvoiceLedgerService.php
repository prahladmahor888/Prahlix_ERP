<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Milestone;
use App\Models\PaymentLedger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InvoiceLedgerService
{
    public function getARAgingSummary(): array
    {
        $invoices = Invoice::whereIn('status', ['sent', 'partially_paid', 'overdue'])->get();

        $aging = [
            '0_30' => 0,
            '31_60' => 0,
            '61_90' => 0,
            '90_plus' => 0,
            'total_pending' => 0,
        ];

        foreach ($invoices as $inv) {
            $pending = $inv->pending_amount;
            if ($pending <= 0) continue;

            $daysOverdue = Carbon::now()->diffInDays(Carbon::parse($inv->due_date), false);
            // If due_date is in past, diff is positive
            $age = $daysOverdue < 0 ? abs($daysOverdue) : 0;

            if ($age <= 30) {
                $aging['0_30'] += $pending;
            } elseif ($age <= 60) {
                $aging['31_60'] += $pending;
            } elseif ($age <= 90) {
                $aging['61_90'] += $pending;
            } else {
                $aging['90_plus'] += $pending;
            }

            $aging['total_pending'] += $pending;
        }

        return $aging;
    }

    public function generateMilestoneInvoice(Milestone $milestone): Invoice
    {
        return DB::transaction(function () use ($milestone) {
            $project = $milestone->project;
            $client = $project->client;

            $invCount = Invoice::count() + 1;
            $invNumber = 'PRX-INV-' . date('Y') . '-' . str_pad($invCount, 4, '0', STR_PAD_LEFT);

            $invoice = Invoice::create([
                'invoice_number' => $invNumber,
                'client_id' => $client->id,
                'milestone_id' => $milestone->id,
                'issue_date' => now()->toDateString(),
                'due_date' => now()->addDays(15)->toDateString(),
                'total_amount' => $milestone->amount,
                'paid_amount' => 0,
                'status' => 'sent',
            ]);

            $milestone->update(['status' => 'invoiced']);

            return $invoice;
        });
    }

    public function recordPayment(Invoice $invoice, float $amount, string $method, ?string $ref, ?string $notes): PaymentLedger
    {
        return DB::transaction(function () use ($invoice, $amount, $method, $ref, $notes) {
            $payment = PaymentLedger::create([
                'invoice_id' => $invoice->id,
                'client_id' => $invoice->client_id,
                'payment_date' => now()->toDateString(),
                'amount' => $amount,
                'payment_method' => $method,
                'reference_no' => $ref,
                'notes' => $notes,
            ]);

            $newPaid = $invoice->paid_amount + $amount;
            $status = $newPaid >= $invoice->total_amount ? 'paid' : 'partially_paid';

            $invoice->update([
                'paid_amount' => $newPaid,
                'status' => $status,
            ]);

            return $payment;
        });
    }
}
