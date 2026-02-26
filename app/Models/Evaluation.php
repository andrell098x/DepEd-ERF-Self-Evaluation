<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_position',
        'responses',
        'category_results',
        'overall_passed',
    ];

    protected $casts = [
        'responses' => 'array',
        'category_results' => 'array',
        'overall_passed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
