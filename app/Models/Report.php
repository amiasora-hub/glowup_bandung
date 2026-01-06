<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'location_address',
        'latitude',
        'longitude',
        'waste_type',
        'description',
        'photo_path',
        'status',
        'viewed_at',
    ];

    public function warga()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function schedule()
    {
        return $this->hasOne(Schedule::class);
    }
}
