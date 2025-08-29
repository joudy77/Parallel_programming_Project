<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Http\Request;

class SecretaryController extends Controller
{
    //
    public function getAllPatients(Request $request)
    {
        $user=$request->user();
        $role=$user->role;
        if($role!='secretary'){
        return response()->json (['message'=>'you can not do that'],400);
        }
        $patients = Patient::with(['appointments'=>function($query) {
        $query->where('appointment_time','>=',now());
        }])->paginate(10);
        return response()->json([
        'patients' =>$patients->items(),
        'current_page' => $patients->currentPage(),
        'last_page' => $patients->lastPage(),
        'per_page' => $patients->perPage(),
        'total_records' => $patients->total(),
        'next_page_url' => $patients->nextPageUrl()
    ],200);
    }
    public function getPatientTreatments(Request $request){
    $user=$request->user();
    $role=$user->role;
    if($role!='secretary'){
        return response()->json(['message'=>' not authorize'],403);
    
}
    /*$patient_id=$request->patient_id;
    $patient=Patient::find($);
    $appointments=$patient->appointments;
    $treatments=collect();
    foreach($appointments as $appointment){
        $treatment=$appointment->treatment;
        $treatments->push($treatment);

    }

    $treatments->select(['id','appointment_id','description','x_ray','diagnosed_disease','recovered_disease','bill','paid'])->sortByDesc('created_at')->values();
    return response()->json([$treatments],200);

*/
}
public function cashPaid(Request $request){
    $user=$request->user();
        $role=$user->role;
        if($role!='secretary'){
        return response()->json (['message'=>'you can not do that'],400);
        }
        
    $treatment_id=$request->treatment_id;
    $treatment=Treatment::find($treatment_id);
    if ($treatment->paid) {
        return response()->json(['message' => 'This treatment is already paid'], 400);
    }
    $treatment->paid=true;
    $treatment->save();
    return response()->json (['message'=>'cash paid successfully'],200);    
}
    public function todaysAppointments(Request $request){
        $user=$request->user();
        $role=$user->role;
        if($role!='secretary'){
        return response()->json (['message'=>'you can not do that'],400);
        }
        $today_appointments = Appointment::whereDate('date', today())->paginate(10);
        return response()->json([
        'appointments' =>$today_appointments->items(),
        'current_page' => $today_appointments->currentPage(),
        'last_page' => $today_appointments->lastPage(),
        'per_page' => $today_appointments->perPage(),
        'total_records' => $today_appointments->total(),
        'next_page_url' => $today_appointments->nextPageUrl()
    ],200);

    }
    public function addMedicalInfo(Request $request){
        $user=$request->user();
        if($user->role!='secretary')
            return response()->json(['not authorize'],403);
        $patient_id=$request->patient_id;
        $patient = Patient::find($patient_id);
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
        $patient->Eyestrain=$request->Eyestrain;
        $patient->Astigmatism=$request->Astigmatism;
        $patient->pressure=$request->pressure;
        $patient->diabtes=$request->diabtes;
        $patient->Color_blindness=$request->Color_blindness;
        $patient->Strabismus=$request->Strabismus;
        $patient->Dry_eye=$request->Dry_eye;
        $patient->allergy=$request->allergy;
        $patient->Retinal_detachment=$request->Retinal_detachment;
        $patient->Conjunctivitis=$request->Conjunctivitis;
        $patient->Keratoconus=$request->Keratoconus;
        $patient->Glaucoma=$request->Glaucoma;
        $patient->Cataract=$request->Cataract;
        
        $patient->save();
        return response()->json(['message'=>'added successfully'], 200);
    }
    public function secretary_profile(Request $request){
    $user=$request->user();
if($user->role!='secretary')
        return response()->json(['message'=>'You dont have authority'],403);
    $secretary=$user->secretary()
                ->with('certificates') 
                    ->firstOrFail();
    return response()->json(['secretary_profile'=>$secretary],200);
    
} 

        public function secretary_search( SearchRequest $request){
            $user=$request->user;
        if($user->role!='secretary')
        return response()->json(['message'=>'You dont have authority'],403);
        $search=$request->search;
            if(strlen($search)>25){
                return response()->json(['message'=>'this is too long'],500);
            }
            
    $results=Patient::
        where('name','like',$search.'%')
        ->orderBy('name')
        ->with(['appointments'=>function($query) {
        $query->where('appointment_time','>=',now());
        }])
        ->get();
        
            if($results->isEmpty())
                return response()->json(['message'=>'there is not any result'],404);
            else
            return response()->json($results,200);                 
    }

        }


