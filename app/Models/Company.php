<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Company extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'company_name',
        'phone_one',
        'phone_two',
        'email',
        'address',
        'logo',
        'ward',
        'district',
        'region',
    ];
}
