<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Milestone;
use App\Models\Project;
use App\Services\InvoiceLedgerService;
use Illuminate\Http\Request;

class CrmInvoiceController extends Controller
{
    public function index(InvoiceLedgerService $invoiceService)
    {
        $clients = Client::with(['projects', 'leads', 'invoices'])->get();
        $leads = Lead::with('client')->orderBy('id', 'desc')->get();
        $invoices = Invoice::with(['client', 'milestone'])->orderBy('id', 'desc')->get();
        $arAging = $invoiceService->getARAgingSummary();

        return view('crm.index', compact('clients', 'leads', 'invoices', 'arAging'));
    }

    public function storeLead(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'deal_value' => 'required|numeric|min:0',
        ]);

        Lead::create([
            'client_id' => $request->client_id,
            'title' => $request->title,
            'source' => $request->source ?? 'Website Inquiry',
            'requirement_summary' => $request->requirement_summary,
            'deal_value' => $request->deal_value,
            'pipeline_stage' => $request->pipeline_stage ?? 'new',
        ]);

        return back()->with('success', 'Lead created successfully.');
    }

    public function updateLeadStage(Request $request, Lead $lead)
    {
        $request->validate([
            'pipeline_stage' => 'required|in:new,contacted,proposal,negotiation,won,lost',
        ]);

        $lead->update(['pipeline_stage' => $request->pipeline_stage]);

        // Auto convert 'won' deal into Project
        if ($request->pipeline_stage === 'won' && !$lead->project) {
            $code = 'PRJ-' . strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $lead->title), 0, 4)) . '-' . rand(10, 99);
            Project::create([
                'name' => $lead->title,
                'code' => $code,
                'client_id' => $lead->client_id,
                'status' => 'active',
                'budget' => $lead->deal_value,
                'start_date' => now()->toDateString(),
            ]);
        }

        return back()->with('success', 'Lead stage updated.');
    }

    public function createMilestoneInvoice(Milestone $milestone, InvoiceLedgerService $invoiceService)
    {
        $invoice = $invoiceService->generateMilestoneInvoice($milestone);
        return back()->with('success', "Milestone invoice {$invoice->invoice_number} generated and sent.");
    }

    public function recordPayment(Request $request, Invoice $invoice, InvoiceLedgerService $invoiceService)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
        ]);

        $invoiceService->recordPayment(
            $invoice,
            (float)$request->amount,
            $request->payment_method,
            $request->reference_no,
            $request->notes
        );

        return back()->with('success', 'Payment recorded in client ledger.');
    }

    public function showInvoice(Invoice $invoice)
    {
        $invoice->load(['client', 'milestone.project', 'payments']);
        return view('crm.invoice_pdf', compact('invoice'));
    }
}
