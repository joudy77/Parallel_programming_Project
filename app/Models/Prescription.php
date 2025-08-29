<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    //
    protected $fillable = ['patient_id','doctor_id','date'];

    public function patient()
{
    return $this->belongsTo(Patient::class);
}
public function medicines()
{
    return $this->belongsToMany(Medicine::class)
                ->withPivot(['dose', 'instructions','finish_date'])
                ->withTimestamps();
}
}
