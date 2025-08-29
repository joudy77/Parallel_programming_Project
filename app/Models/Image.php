<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    //
    protected $fillable=['id','path','department_id'];
    public function department()
{
    return $this->belongsTo(Department::class);
}
}
