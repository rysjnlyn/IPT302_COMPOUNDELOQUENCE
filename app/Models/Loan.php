<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    public function debtor(): BelongsTo
    {
        return $this->belongsTo(Debtor::class);
    }

    public function paymentSchedules(): HasMany
    {
        return $this->hasMany(PaymentSchedule::class);
    }

    // All receipts that paid any schedule of this loan
    public function payments()
    {
        return Payment::whereHas('paidPaymentSchedules.paymentSchedule',
            fn ($query) => $query->where('loan_id', $this->id));
    }

    public function getBalanceAttribute() { //balance
        return $this->paymentSchedules->sum('balance');
    }

    public function getTermLabelAttribute(): string
    {
        $unit = match ($this->type) {
            'daily' => 'days',
            'weekly' => 'weeks',
            'monthly' => 'months',
            default => 'terms',
        };

        return $this->terms.' '.$unit;
    }
}
