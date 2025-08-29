<?php

namespace App\Models;

//use Carbon\Carbon;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    //
    protected $fillable = ['doctor_id',
        'patient_id',
        'date',
        'time'
        
];
protected $casts = [
        'appointment_time' => 'datetime',
    ];


            public function doctor()
{
    return $this->belongsTo(Doctor::class);
}
        public function patient()
{
    return $this->belongsTo(Patient::class);
}
protected static function booted()
{
    static::creating(function ($appointment) {
            if ($appointment->date && $appointment->time) {
                $appointment->appointment_time = $appointment->date . ' ' . $appointment->time;
        }
    });
}
        public function treatment(){
            return $this->hasone(Treatment::class);
        }

}
