<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'evaluation_category_id',
        'position',
        'position_id',
        'required',
    ];

    public function evaluationCategory()
    {
        return $this->belongsTo(EvaluationCategory::class, 'evaluation_category_id');
    }

    public function positionRelation()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }
}