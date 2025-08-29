<?php

namespace App\Http\Controllers;

use App\Http\Requests\Appointment1Request;
use App\Http\Requests\AppointmentRequest;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Notification as ModelsNotification;

class AppointmentsController extends Controller
{
    public function pastAppointments($patientId)
    {
        $appointments = Appointment::where('patient_id', $patientId)
            ->where('appointment_time', '<=', now())
            ->orderBy('appointment_time', 'desc')
            ->paginate(10);

        return response()->json
        ([
            'appointments' =>$appointments->items(),
        'current_page' => $appointments->currentPage(),
        'last_page' => $appointments->lastPage(),
        'per_page' => $appointments->perPage(),
        'total_records' => $appointments->total(),
        'next_page_url' => $appointments->nextPageUrl()
            ],200);
    }

    // المواعيد اللاحقة فقط
    public function upcomingAppointments($patientId)
    {
        
        $appointments = Appointment::where('patient_id', $patientId)
            ->where('appointment_time', '>', now())
            ->orderBy('appointment_time', 'asc')
            ->paginate(10);

        return response()->json
        ([
            'appointments' =>$appointments->items(),
        'current_page' => $appointments->currentPage(),
        'last_page' => $appointments->lastPage(),
        'per_page' => $appointments->perPage(),
        'total_records' => $appointments->total(),
        'next_page_url' => $appointments->nextPageUrl()
            ],200);
    }
    //
    public function getAvailableAppointments(AppointmentRequest $request){
        $user=$request->user();
    $role=$user->role;
    if($role=='doctor'){
    $doctor=$user->doctor;
    $doctor_id=$doctor->id;
    $patient_id=$request->patient_id;
}
    elseif($role=='patient'){
    $patient=$user->patient;
    $patient_id=$patient->id;
    $doctor_id=$request->doctor_id;    
    }
    elseif($role=='secretary'){
        $doctor_id=$request->doctor_id;
        $patient_id=$request->patient_id; 
    }

    /* $appointments=Appointment::where('doctor_id',$doctor_id)
        ->where('is_booked',false)
        ->where('appointment_time','>',Carbon::now())
        ->orderby('appointment_time')
        ->get();*/
        $appointments = Appointment::where('doctor_id', $doctor_id)
    ->where('is_booked', false)
    ->where('appointment_time', '>', Carbon::now())
    ->whereNotIn('appointment_time', function ($query) use ($patient_id) {
        $query->select('appointment_time')
            ->from('appointments')
            ->where('patient_id', $patient_id);
    })
    ->orderBy('appointment_time')
    ->get();

        return response()->json(['appointments'=>$appointments],200);

    }
    public function bookAppointment(Appointment1Request $request)
{
    $user=$request->user();
    $role=$user->role;
    $appointment = Appointment::find($request->appointment_id);

    if ($appointment->is_booked) {
        return response()->json(['message' => 'This appointment is booked'], 400);
    }
    


    if($role =="doctor"){ 
        $doctor=$user->doctor;
    $doctor_id=$doctor->id;
    if($appointment->doctor_id!=$doctor_id)
        return response()->json([
    'message' =>'you can not book an appointment for another doctor'
        ],403);
    $appointment->patient_id = $request->patient_id;
    //$appointment->doctor_id = $doctor_id;
    $appointment->is_booked = true;        
    }
    elseif($role =="patient"){
        $patient=$user->patient;
    $patient_id=$patient->id;
        $appointment->doctor_id = $request->doctor_id;
        $appointment->patient_id = $patient_id;
        $appointment->is_booked = true;
        
    }
    else{
        //$appointment->doctor_id = $request->doctor_id;
        $appointment->patient_id = $request->patient_id;
        $appointment->is_booked = true;
        
    }
    $appointment->save();

    return response()->json(['message' => 'Booked successfuly']);
} 
public function deleteAppointment(Appointment1Request $request){
    $user=$request->user();
    $role=$user->role;
    if($role=='secretary'||$role=='patient'||$role=='doctor')
    $appointment = Appointment::find($request->appointment_id);

if (now()->lessThan($appointment->appointment_time->subHours(24))) {
    $appointment->delete();
    if($role=='secretary'){
    $user_id=$appointment->patient_id;
    $notification=ModelsNotification::create([
            'user_id'=>$user_id,
            'title'=>'appointment is unbooked',
            'content'=>" your appointment at $appointment->appointment_time is unbooked by $role",
            'is_read'=>false, 
        ]);
        $user1_id=$appointment->doctor_id;
        $notification1=ModelsNotification::create([
            'user_id'=>$user1_id,
            'title'=>'appointment is unbooked',
            'content'=>" your appointment at $appointment->appointment_time is unbooked by $role",
            'is_read'=>false, 
        ]);
    }
    if($role=='doctor')
        $user_id=$appointment->patient_id;
    $notification=ModelsNotification::create([
            'user_id'=>$user_id,
            'title'=>'appointment is unbooked',
            'content'=>" your appointment at $appointment->appointment_time is unbooked by $role",
            'is_read'=>false, 
        ]);
        if($role=='patient')
            $user1_id=$appointment->doctor_id;
        $notification1=ModelsNotification::create([
            'user_id'=>$user1_id,
            'title'=>'appointment is unbooked',
            'content'=>" your appointment at $appointment->appointment_time is unbooked by $role",
            'is_read'=>false, 
        ]);

    return response()->json(['message'=> 'deleted successfully'],200);
} else {
    return response()->json(['message'=>'there is a very little time left for your appointment'],400);
}

}
}
