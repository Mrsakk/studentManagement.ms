<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'head_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function head(): BelongsTo
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(User::class, 'department_id');
    }

    public function majors(): HasMany
    {
        return $this->hasMany(Major::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(Clazz::class);
    }
}
