<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    //
    protected $fillable=['name','doctor_id','secretary_id'];
    public function doctor()
{
    return $this->belongsTo(Doctor::class);
}
}
