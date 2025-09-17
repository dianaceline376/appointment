<?php

namespace App\Models;
use Illuminate\Support\Facades\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Timeslot extends Model
{
    protected $fillable = ['start_time', 'end_time'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
     static public function getSingleTimeslot($id){
      return self::find($id);
    }
    static public function getTimeslot()
    {
        $query = self::select('timeslots.*');

        if (!empty(Request::get('start_time'))) {
            $query->where('start_time', '>=', Request::get('start_time'));
        }

        if (!empty(Request::get('end_time'))) {
            $query->where('end_time', '<=', Request::get('end_time'));
        }

        if (!empty(Request::get('date'))) {
            $query->whereDate('created_at', '=', Request::get('date'));
        }

        return $query->orderBy('start_time', 'asc')->paginate(5);
    }
}
