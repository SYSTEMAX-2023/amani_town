<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use InvalidArgumentException;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = ['module_id','sub_module_id','name','action','slug'];


    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }


    public function subModule(): BelongsTo
    {
        return $this->belongsTo(SubModule::class);
    }


    protected static function booted(): void
    {
        static::saving(static function (Permission $p) {
            $hasModule = !is_null($p->module_id);
            $hasSub = !is_null($p->sub_module_id);
            if ($hasModule === $hasSub) {
                throw new InvalidArgumentException('Permission must belong to either a module OR a submodule (exclusively).');
            }
        });
    }
}
