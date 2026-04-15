<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{

    protected $fillable = ['name', 'age', 'id_courses'];

    public function course()
    {
        return $this->belongsTo(Course::class, 'id_courses');
    }
}
