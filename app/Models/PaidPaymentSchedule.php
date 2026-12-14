<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidPaymentSchedule extends Model
{

    public function payment() {
        return $this->belongsTo(Payment::class);
    }

    public function paymentSchedule() {
        return $this->belongsTo(PaymentSchedule::class);
    }

    // Balance left on the installment right after this payment was applied
    public function getBalanceAfterAttribute()
    {
        $paid = PaidPaymentSchedule::where('payment_schedule_id', $this->payment_schedule_id)
            ->where('id', '<=', $this->id)
            ->sum('amount');

        return $this->paymentSchedule->payable - $paid;
    }
}