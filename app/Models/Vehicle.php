<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Vehicle extends Model
{
    protected $fillable = [
        'brand_id','category_id','body_type_id','name','slug',
        'year_start','year_end','price_min','price_max',
        'engine_cc','engine_cylinders','horsepower','torque_nm',
        'transmission','drivetrain','fuel_type','seats',
        'dimensions_mm','weight_kg','extra_specs','thumbnail_path','is_active'
    ];

    protected $casts = [
        'dimensions_mm' => 'array', // JSON -> array
        'extra_specs'   => 'array',
        'is_active'     => 'boolean',
    ];

    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function category(): BelongsTo { return $this->belongsTo(VehicleCategory::class, 'category_id'); }
    public function bodyType(): BelongsTo { return $this->belongsTo(BodyType::class, 'body_type_id'); }

    // Checklist fitur kendaraan (many-to-many)
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'feature_vehicle');
    }
}
