<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class SubModule extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = ['module_id','name','slug','sort_order'];


    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }


    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }
}
