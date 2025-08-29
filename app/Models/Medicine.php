<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    //
    protected $fillable = ['price','scientific_name','trade_name','patient_id','image'];

public function prescriptions()
{
    return $this->belongsToMany(Prescription::class)
                ->withPivot(['dose', 'instructions','finish_date'])
                ->withTimestamps();
}

}
