<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'treatment_type_id',
        'treatment_name',

        'shape_id',
        'color_id',
        'finish_id',
        'accessories_ids',

        'ai_generated_image',
        'total_price',

        'payment_status',
        'reservation_date',
    ];

    protected $casts = [
        'accessories_ids' => 'array',
        'reservation_date' => 'date',
    ];

    // ============================
    // RELATIONSHIPS
    // ============================

    public function shape()
    {
        return $this->belongsTo(Category::class, 'shape_id');
    }

    public function color()
    {
        return $this->belongsTo(Category::class, 'color_id');
    }

    public function finish()
    {
        return $this->belongsTo(Category::class, 'finish_id');
    }

    public function accessories()
    {
        return $this->belongsToMany(Category::class, 'accessories_ids');
    }

    public function treatmentType()
    {
        return $this->belongsTo(TreatmentType::class, 'treatment_type_id');
    }
}
