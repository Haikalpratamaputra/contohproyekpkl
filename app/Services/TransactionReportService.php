<?php
namespace App\Services;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionReportService
{
    public function generatePdf($transactions = null)
    {
        // If no specific transactions are provided, fetch all transactions
        if (is_null($transactions)) {
            $transactions = Transaction::orderBy('created_at', 'asc')->get();
        }
        // Set the title for the PDF
        $title = 'Laporan Transaksi';
        // Load the view and pass the customers data and title
        $pdf = Pdf::loadView('pdf.transactions', [
            'transactions' => $transactions,
            'title' => $title
        ]);
    return $pdf;
    }
}