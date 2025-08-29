<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Patient extends Model
{
    //
protected $fillable=['user_id','birth_date','important medicine',
                    'allergy','Previously exposed to operations','iron deficiency',
                'important medicine','name','image','location','gender',
                'chronic diseases','Tuned','pressure','diabtes','anemia','wallet_balance'];


        public function appointments()
{
    return $this->hasMany(Appointment::class);
}
    public function prescriptions()
{
    return $this->hasMany(Prescription::class);
}
public function user()
{
    return $this->belongsTo(User::class);
}
public function doctors()
{
    return $this->belongsToMany(Doctor::class,'supervising_doctors');
}
public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
    public function favoriteDoctors()
{
    return $this->belongsToMany(Doctor::class, 'favorites')->withTimestamps();
}
public function comments()
{
    return $this->hasMany(Comment::class);
}
    
}
