<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
     
    use HasFactory;

protected $fillable = [
    'user_id',
    'service_id',
    'category_id',
    'date',
    'time_slot_id',
    'status',
];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function timeslot()
    {
        return $this->belongsTo(Timeslot::class, 'time_slot_id');
    }

    // if you plan to use Laravel's User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Optional helper
    public static function getAppointments()
    {
        return self::with(['category', 'service', 'timeSlot'])->latest()->get();
    }

    public function staff()
{
    return $this->belongsTo(User::class, 'staff_id');
}

public function client()
{
    return $this->belongsTo(Client::class);
}

}

