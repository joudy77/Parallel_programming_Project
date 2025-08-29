<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Secretary extends Model
{
    protected $fillable = ['birth_date','salary','shift','name','image','user_id','vaccation_number'];

    //
    public function user()
{
    return $this->belongsTo(User::class);
}
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
}
