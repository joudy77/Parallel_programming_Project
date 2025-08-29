<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    //
protected $fillable = ['birth_date','salary','shift','name','image','user_id','department_id',
                        'study_place','years_of_experience','vaccation_number','graduation_date'];


    public function appointments()
{
    return $this->hasMany(Appointment::class);
}
public function user()
{
    return $this->belongsTo(User::class);
}
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
public function comments()
{
    return $this->hasMany(Comment::class);
}
public function department()
{
    return $this->belongsTo(Department::class);
}
public function patients()
{
    return $this->belongsToMany(Patient::class,'supervising_doctors');
}
public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute()
    {
        return round($this->ratings()->avg('stars') ?? 0, 1);
    }

    public function getRatingsCountAttribute()
    {
        return $this->ratings()->count();
    }
    public function favoritedByPatients()
    {
    return $this->belongsToMany(Patient::class, 'favorites')->withTimestamps();
    }
}
