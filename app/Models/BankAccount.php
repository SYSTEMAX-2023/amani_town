<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class BankAccount extends Model
{
    use HasFactory,SoftDeletes,Notifiable;

    protected $fillable = [
        'account_name',
        'account_number',
        'swift_code',
        'bank_name',
        'created_by',
        'updated_by',
    ];
}
