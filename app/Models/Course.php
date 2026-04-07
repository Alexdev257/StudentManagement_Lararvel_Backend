<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
    protected $fillable = ['name', 'code', 'credits'];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}
