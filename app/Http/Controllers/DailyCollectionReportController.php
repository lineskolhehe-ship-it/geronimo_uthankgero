<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class DailyCollectionReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date');
        $payments = null;

        if ($date) {
            $payments = Payment::whereDate('paid_at', $date)
                ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
                ->orderBy('paid_at')
                ->get();
        }

        return view('reports.daily-collection', [
            'date' => $date,
            'payments' => $payments,
        ]);
    }
}