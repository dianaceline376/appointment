<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function services()
    {
        return $this->hasMany(Service::class);
    }

     static public function getSingle($id){
      return self::find($id);
    }

}
