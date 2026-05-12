<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $table = 'vehicles';

    protected $primaryKey = 'Vehicle_id';

    public $timestamps = false;

    protected $fillable = [
        'license_plate',
        'vehicle_type',
        'vehicle_size',
        'owner_name',
        'owner_phone',
        'package_id',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id', 'Package_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'vehicle_id', 'Vehicle_id');
    }
}
