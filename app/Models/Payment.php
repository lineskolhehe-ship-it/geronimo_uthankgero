<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function paidPaymentSchedules(): HasMany
    {
        return $this->hasMany(PaidPaymentSchedule::class);
    }

    public function scopeForLoan(Builder $query, Loan $loan): void
    {
        $query->whereHas(
            'paidPaymentSchedules.paymentSchedule',
            fn (Builder $schedules) => $schedules->where('loan_id', $loan->id),
        );
    }
}
