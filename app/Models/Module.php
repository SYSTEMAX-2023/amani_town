<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Module extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','slug','sort_order'];


    public function subModules(): HasMany
    {
        return $this->hasMany(SubModule::class);
    }


    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }
}
