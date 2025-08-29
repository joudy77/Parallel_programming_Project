<?php

namespace App\Http\Controllers;

use App\Http\Requests\addToPrescriptionRequest;
use App\Http\Requests\prescriptionDeleteRequest;
use App\Http\Requests\prescriptionRequest;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\TreatmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Treatment;
use Carbon\Carbon;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

use function Pest\Laravel\get;

class DoctorController extends Controller
{
    //
    public function doctorAppointments(Request $request){
        $user = $request->user(); 
        if ($user->role === 'doctor') 
    $doctor = $user->doctor;
        $appointments=$doctor->appointments()
        ->where('appointment_time', '>=', now())
    ->orderBy('appointment_time', 'asc')
    ->with(['patient:id,name']) 
    ->paginate(10);

    return response()->json([
        'appointments' =>$appointments->items(),
        'current_page' => $appointments->currentPage(),
        'last_page' => $appointments->lastPage(),
        'per_page' => $appointments->perPage(),
        'total_records' => $appointments->total(),
        'next_page_url' => $appointments->nextPageUrl()
    ],200);
    }
    public function getPatientById(Request $request){
        $user = $request->user(); 
        $id = $request->id; 
        if ($user->role === 'doctor') {
        $patient=Patient::where('id',$id)->first();
    return response()->json([
        'patient' => $patient
    ],200);
}
    return response()->json([
        'message' => 'You dont have authority'
    ],403);

    }
    public function requestPrescription(Request $request){
        $user=$request->user();
        $doctor_id=$user->id;
        if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
    $prescription = Prescription::create([
        'patient_id' => $request->patient_id,
        'doctor_id' => $doctor_id,
        'date' => Carbon::today()->toDateString()
    ]);
    return response()->json([
        'message' => 'prescription is requested successfuly',
    ], 201);

    }
    public function addtoPrescription(addToPrescriptionRequest $request){
    $user=$request->user();
    $doctor_id=$user->id;
    if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
        
    $medicine_id=$request->medicine_id;
    $prescription_id=$request->prescription_id;
    $medicine=Medicine::where('id',$medicine_id)->first();
    $prescription=Prescription::where('id',$prescription_id)->first();
        $prescription->medicines()->attach($medicine['id'], [
            'dose' => $request->dose,
            'instructions' => $request->instructions,
            'finish_date'=> $request->finish_date
        ]);
    return response()->json([
        'message' => 'medicine is added successfuly',
    ], 200);
    }
  /*  public function get_list(prescriptionDeleteRequest $request){
        $user=$request->user();
    $doctor_id=$user->id;
    if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
        $prescription_id=$request->prescription_id;
        $medicines = Medicine::whereHas(['prescriptions' =>function ($q) use ($prescription_id){
            $q->where('prescriptions.id', $prescription_id)
            ->where('medicine_prescription.dose', '>', 0); 
        }])->with(['prescriptions' => function ($q) use ($prescription_id) {
        $q->where('prescriptions.id', $prescription_id);
    }])
    ->paginate(10)
    ->through(function ($medicine) use ($prescription_id) {

        $prescribed = $medicine->prescriptions->first();     
        return [
            'id' => $medicine->id,
            'name' => $medicine->trade_name,
            'image'=>$medicine->image,
            'dose' => $medicines?->pivot?->dose??0, 
        ];
    });
        //$prescription=Prescription::where('id',$prescription_id)->first();
        //$medicines=$prescription->medicines()->withPivot(['dose', 'instructions','finish_date']);
        
    }*/
        public function get_list(prescriptionDeleteRequest $request)
{
    $user = $request->user();
    //$doctor_id = $user->id;

    if ($user->role !== 'doctor') {
        return response()->json(['message' => 'You don’t have authority'], 403);
    }

    $prescription_id = $request->prescription_id;

    $medicines = Medicine::whereHas('prescriptions', function ($q) use ($prescription_id) {
            $q->where('prescriptions.id', $prescription_id)
            ->where('medicine_prescription.dose', '>', 0);
        })
        ->with(['prescriptions' => function ($q) use ($prescription_id) {
            $q->where('prescriptions.id', $prescription_id);
        }])
        ->get()
        ->map(function ($medicine) {
            $prescribed = $medicine->prescriptions->first(); // جلب الوصفة الحالية

            return [
                'id' => $medicine->id,
                'name' => $medicine->trade_name,
                'image' => $medicine->image,
                'dose' => $prescribed?->pivot?->dose ?? 0,
            ];
        });

    return response()->json(['medicines'=>$medicines],200);
}

public function delete_prescription(Request $request,$id){
        $user=$request->user();
    $doctor_id=$user->id;
    if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
        $prescription_id=$request->$id;
        $prescription=Prescription::where('id',$prescription_id)->delete();
        return response()->json(['medicines' =>'prescription is deleted successfully'],200);
    }
    public function doctorSearch(SearchRequest $request){
        $user=$request->user();
    $doctor=$user->doctor;
    $doctor_id=$doctor->id;
    if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
        $search=$request->search;
            if(strlen($search)>25){
                return response()->json(['message'=>'this is too long'],500);
            }
    $results=$doctor->patients()
        ->where('name','like',$search.'%')
        ->orderBy('name')
        ->with(['appointments'=>function($query) use ($doctor_id){
        $query->where('doctor_id',$doctor_id);
        }])
        ->get();
        
            if($results->isEmpty())
                return response()->json(['message'=>'there is not any result'],404);
            return response()->json($results,200);                     
    }
    

/*  public function storePrescription(prescriptionRequest $request)
{ 
    $user=$request->user();
    $doctor_id=$user->id;
        if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
    $prescription_id=$request->prescription_id;
$prescription=Prescription::where('id',$prescription_id)->first();
    foreach ($request->medicines as $medicine) {
        $prescription->medicines()->attach($medicine['id'], [
            'dose' => $medicine['dose'],
            'instructions' => $medicine['instructions'], 
            'finish_date'=> $medicine['finish_date']
        ]);
    }
    return response()->json([
        'message' => 'prescription is added successfuly',
    ], 201);
}
*/
public function doctor_profile(Request $request){
    $user=$request->user();
if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
    $doctor=$user->doctor()
                ->with('certificates') 
                    ->firstOrFail();
    return response()->json(['doctor_profile'=>$doctor],200);
    
}
public function addTreatment(TreatmentRequest $request){
    $user=$request->user();
    $doctor=$user->doctor;
    $appointment_id=$request->appointment_id;
    $appointment=Appointment::find($appointment_id);
    if($user->role!='doctor')
        return response()->json(['message'=>'not authorized'],403);
    if($doctor->id!=$appointment->doctor_id)
        return response()->json(['message'=>'You can not add treatment for another doctor'],403);
    
    $diagnosed_disease=$request->diagnosed_disease;
    $recovered_disease=$request->recovered_disease;

        $f_bill=25000;
        if($request->x_ray==false)
            $bill=$f_bill;
        else 
            $bill=$f_bill+10000;
    Treatment::create([
        'appointment_id'=>$appointment_id,
        'description'=>$request->description,
        'x_ray'=>$request->x_ray,
        'diagnosed_disease'=>$diagnosed_disease,
        'recovered_disease'=>$recovered_disease,
        'bill'=>$bill
    ]);
    
    $patient_id=$appointment->patient_id;
    $patient=Patient::find($patient_id);
    if ($recovered_disease && Schema::hasColumn('patients', $recovered_disease)) {
        $patient->$recovered_disease = false;
    }
    if ($diagnosed_disease && Schema::hasColumn('patients', $diagnosed_disease)) {
        $patient->$diagnosed_disease = true;
    }
    $patient->save();
    return response()->json(['message' => 'Treatment added and patient updated successfully']);
}
    public function doctorBalance(Request $request){
        $user=$request->user();
        $role=$user->role;
        if($role!='doctor')
        return response()->json(['message'=>'not authorized'],403);
        $doctor=$user->doctor;
        $doctor_id=$doctor->id;
        $doctorBalance = Treatment::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(doctor_share) as total')
    ->whereHas('appointment', function($q) use ($doctor_id) {
        $q->where('doctor_id', $doctor_id);
    })
    ->groupBy('year', 'month')
    ->orderBy('year')
    ->orderBy('month')
    ->get();
    if($doctorBalance->isEmpty())
        return response()->json(['message'=>'you did not work this year'],200);
    return response()->json(['Balance'=>$doctorBalance],200);

    }
    public function addImage(Request $request){
        $user=$request->user();
        $role=$user->role;
        if($role!='doctor')
        return response()->json(['message'=>'not authorized'],403);
        $doctor=$user->doctor;
        $validatedData = $request->validate([ 
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048']);
        if (empty($validatedData['image'])) {
        $doctor->image= '/images/doctors/image.png';
        $doctor->save();


        }
        if($request->hasFile("image")){
            
            $imageName=$request->file("image")->getClientOriginalName()."-". time()."."
            .$request->file("image")->getClientOriginalExtension();
            $request->file("image")->move(public_path("/images/doctors"),$imageName);
            $doctor->image= '/images/doctors/' . $imageName;
            $doctor->save();

        }
    return response()->json(['message'=>'added successfully'],200);
    }
    
}
