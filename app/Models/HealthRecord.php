<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    protected $fillable = [
        'user_id',
        'record_date',
        'weight',
        'steps',
        'calories',
        'memo',
    ];

    protected $casts = [
        'record_date' => 'date',
        'weight' => 'decimal:1',
        'steps' => 'integer',
        'calories' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
