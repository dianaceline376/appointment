<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = "services";

    protected $fillable = [
        'category_id',
        'name',
        'price',
    ];

    // Relation
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

     static public function getSingle($id){
      return self::find($id);
    }

    public function staff()
{
    return $this->belongsToMany(User::class, 'service_staff', 'service_id', 'staff_id');
}


}