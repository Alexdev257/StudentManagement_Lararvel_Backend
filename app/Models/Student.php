<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
    protected $fillable = ['first_name', 'last_name', 'email', 'date_of_birth'];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}
