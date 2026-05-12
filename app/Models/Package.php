<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $table = 'packages';

    protected $primaryKey = 'Package_id';

    public $timestamps = false;

    protected $fillable = [
        'Package_name',
        'fee_charged',
    ];

    protected function casts(): array
    {
        return [
            'fee_charged' => 'integer',
        ];
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'package_id', 'Package_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'package_id', 'Package_id');
    }
}
