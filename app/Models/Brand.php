<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = ['name','slug','country','logo_path','is_active'];

    // Brand punya banyak Vehicle
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }
}
