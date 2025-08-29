<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    protected $fillable=['id','appointment_id','bill','description',
                            'x_ray','diagnosed_disease','recovered_disease'];
                            
    public function appointment(){
        return $this->belongsTo(Appointment::class);
    }
    //
}
