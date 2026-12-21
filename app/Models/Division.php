<?php

namespace App\Models;

use Database\Factories\DivisionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\ModelStatus\HasStatuses;

#[Fillable(['name'])]
class Division extends Model
{
    /** @use HasFactory<DivisionFactory> */
    use HasFactory, HasStatuses, SoftDeletes;

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    public function sites(): HasMany
    {
        return $this->hasMany(Site::class);
    }
}
