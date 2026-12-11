<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class PaymentScheduleSetting extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'initial_pay_percent',
        'initial_pay_period',
        'initial_pay_period_unit',
        'initial_pay_grace_period',
        'initial_pay_grace_period_unit',
        'installment_period',
        'installment_period_unit',
        'installment_grace_period',
        'installment_grace_period_unit',
        'area_id',
        'created_by',
        'updated_by',
    ];
}
