<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    //
    protected $fillable=['id','name'];
    public function doctors()
{
    return $this->hasMany(Doctor::class);
}
    public function images()
{
    return $this->hasMany(Image::class);
}
}
