<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerCredit extends Model
{
    protected $fillable = ['booking_id','user_id','balance'];

    public function add(float $amount): void
    {
        $this->balance = round($this->balance + $amount, 2); $this->save();
    }

    public function consume(float $amount): float
    {
        $use = min($amount, $this->balance);
        if ($use > 0){
            $this->balance = round($this->balance - $use,2);
            $this->save();
        }
        return $use;
    }
}
