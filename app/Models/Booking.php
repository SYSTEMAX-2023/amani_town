<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
     use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'plot_id',
        'user_id',
        'bk_reference',
        'status',
        'visit_date',
        'reject_reason',
        'sqm_price',
        'total_cost',
        'total_cost_words',
        'amount',
        'reason',
        'approved_by',
        'approved_at',
        'settled',
        'settled_at',
        'from_date',
        'to_date',
        'booking_id',
        'charge_type',
        'description',
        'added_by',
        'added_at',
        'created_by',
        'updated_by',
    ];

    public function bookingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookingPlot(): BelongsTo
    {
        return $this->belongsTo(Plot::class, 'plot_id');
    }

    public function appFeePayments(): HasMany
    {
        return $this->hasMany(ApplicationFeePayment::class, 'booking_id');
    }

    public function bookingPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'booking_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(PaymentSchedule::class);
    }

    public function bookingContract(): HasOne
    {
        return $this->hasOne(Contract::class, 'booking_id');
    }

    public function discounts(): HasMany
    {
        return $this->hasMany(PaymentDiscount::class);
    }

    public function charges(): HasMany
    {
        return $this->hasMany(BookingCharge::class, 'booking_id');
    }

    public function totalScheduled(): float
    {
        return (float) $this->schedules()->sum('amount');
    }

    public function totalPaid(): float
    {
        return (float) $this->schedules()->sum('amount_paid');
    }

    public function remainingScheduled(): float
    {
        return max(0, $this->totalScheduled() - $this->totalPaid());
    }

    public function totalDiscount(): float
    {
        return (float) $this->discounts()->sum('amount');
    }

    public function totalCharges(): float
    {
        return (float) $this->charges()->sum('amount');
    }

    public function hasActiveDiscount(): bool
    {
        return $this->discounts()->exists();
    }

    /**
     * FINAL amount customer must pay
     */
    public function finalPayable(): float
    {
        return max(
            0,
            $this->remainingScheduled()
            + $this->totalCharges()
            - $this->totalDiscount()
        );
    }

//    public function totalDiscount(): float
//    {
//        return (float) $this->discounts()->sum('amount');
//    }

//    public function hasActiveDiscount(): bool
//    {
//        return $this->discounts()->exists();
//    }

//    public function remainingScheduledAmount(): float
//    {
//        return (float) $this->schedules()
//            ->whereIn('status', ['pending','partial'])
//            ->sum(DB::raw('amount - amount_paid'));
//    }

//    public function discountedPayable(): float
//    {
//        return max(0, $this->remainingScheduledAmount() - $this->totalDiscount());
//    }

    public function dueExtension(): HasOne
    {
        return $this->hasOne(DueExtension::class);
    }

    public function hasDueExtension(): bool
    {
        return $this->dueExtension()->exists();
    }
}
