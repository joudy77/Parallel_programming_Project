<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Appointment;
use App\Models\Comment as ModelsComment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Rating;
use App\Models\Treatment;
//use Dom\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator as FacadesValidator;


class PatientController extends Controller
{
    //
    public function getalldepartments()
    {
        $departments = Department::all();
        return response()->json($departments, 200);
    }
    public function department_info(DepartmentRequest $request)
    {
        $id=$request->id;
        $user=$request->user();
        $role=$user->role;
        if($role=='patient'){
        $department = Department::with([
            'images:id,path,department_id',
            'doctors:id,name,department_id',
        ])->find($id);
        return response()->json($department, 200);
        }
        
        $department1 = Department::with([
            'doctors:id,name,department_id',
        ])->find($id);
        return response()->json($department1, 200);
        
    }
    public function getDoctorById(Request $request){
        $user=$request->user();
        $patient=$user->patient;
    $doctor_id=$request->doctor_id;
    $doctor=Doctor::where('id',$doctor_id)
            ->select(['id','name','department_id','graduation_date','years_of_experience','study_place'])
                ->with('certificates') 
                ->with('comments')
                    ->first();
                    $doctor->is_favorite = $patient->favoriteDoctors()->where('doctor_id', $doctor->id)->exists();
                    $doctor->stars=$patient->ratings()->where('doctor_id', $doctor->id) ->value('stars');
                    if(!$doctor->stars)
                        $doctor->stars=0;
                    
    return response()->json(['doctor_profile'=>$doctor],200);
    
}
    public function add_rating(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'stars' => 'required|numeric|min:0|max:5'
        ]);
        $user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
        $patient_id=$patient->id;
        $doctor_id=$request->doctor_id;
        //$doctor=Doctor::find($doctor_id);
        $rating = Rating::where('doctor_id', $doctor_id)
                    ->where('patient_id', $patient_id)
                    ->first();

    if ($rating) {
        
        $rating->update([
            'stars' => $request->stars
        ]);
        $message = 'Rating updated successfully';
    }
    else{
        $rating = Rating::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => $patient_id,
            'stars' => $request->stars
        ]);
        
            $message = 'rating added successefully';
    }
    
    return response()->json([
        'message' => $message
    ], 200);
}

    public function getDoctorAverage($doctorId)
    {
        $ratings = Rating::where('doctor_id', $doctorId)->get();

        if ($ratings->isEmpty()) {
            return response()->json([
                'message' => 'there is not any rating yet',
                'average' => 0,
                'count' => 0
            ], 200);
        }

        $average = round($ratings->avg('stars'), 1); 
        $count = $ratings->count();

        return response()->json([
            'doctor_id' => $doctorId,
            'average' => $average,
            'count' => $count
        ], 200);
    }


    public function addFavorite(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id'
        ]);
$user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
       // $patient_id=$patient->id;
       // $patient = Patient::findOrFail($request->patient_id);
        $patient->favoriteDoctors()->syncWithoutDetaching([$request->doctor_id]);

        return response()->json(['message' => 'added to favourite successfuly'], 201);
    }

    public function removeFavorite(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id'
        ]);
$user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
        $patient->favoriteDoctors()->detach($request->doctor_id);
        return response()->json(['message' => 'removed from favourite successfully'], 200);
    }
    public function getFavorites(Request $request)
{
    $user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
$fav=$patient->favoriteDoctors->select(['id','name','graduation_date','years_of_experience','study_place']);
    //$patient = Patient::with('favoriteDoctors')->findOrFail($patient_id);
    return response()->json($fav, 200);
}
public function getPersonalInfo(Request $request)
    {
        $user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
        //$id=$patient->id;
        //$patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['error' => 'patient is not found'], 404);
        }
        $data = [
            'name'       => $patient->name,
            'image'      => $patient->image,
            'phone'      => $patient->phone,
            'gender'     => $patient->gender,
            'birth_date' => $patient->birth_date,
            'location'   => $patient->location,
        ];

        return response()->json($data, 200);
    }

    
    public function getSecurityInfo(Request $request)
    {
        $user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
    
       // $patient_id=$patient->id;
        //$patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['error' => 'patient is not found'], 404);
        }
        $data = [
            'email'       => $user->email,
        ];

        return response()->json($data, 200);
    }


    public function getMedicalInfo(Request $request)
    {
        $user=$request->user();
        if($user->role!='patient')
            return response()->json(['not authorize'],403);
        $patient=$user->patient;
        if (!$patient) {
    return response()->json(['message' => 'No patient profile found'], 404);
}
        //$patient_id=$patient->id;
        //$patient = Patient::find($id);
        
        /*if (!$patient) {
            return response()->json(['error' => 'patient is not found'], 404);
        }*/

        $data = [
            'Eyestrain' => $patient->Eyestrain,
            'Astigmatism' => $patient->Astigmatism,
            'pressure' => $patient->pressure,
            'diabtes' => $patient->diabtes,
            'Color_blindness' => $patient->Color_blindness,
            'Strabismus' => $patient->Strabismus,
            'Dry_eye'  => $patient->Dry_eye,
            'allergy'  => $patient->allergy,
            'Retinal_detachment'=> $patient->Retinal_detachment,
            'Conjunctivitis'  => $patient->Conjunctivitis,
            'Keratoconus'  => $patient->Keratoconus,
            'Glaucoma'  => $patient->Glaucoma,
            'Cataract'  => $patient->Cataract,
        ];

        return response()->json($data, 200);
    }
    public function pastAppointments(Request $request)
    {
        $user=$request->user();
        $patient=$user->patient;
        $patientId=$patient->id;
        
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
    public function upcomingAppointments(Request $request)
    {
        $user=$request->user();
        $patient=$user->patient;
        $patientId=$patient->id;
        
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
    public function updatePatientInfo(Request $request)
{
    $id=$request->id;
    $patient = Patient::findOrFail($id);
    $patient->name       = $request->name;
    $patient->email      = $request->email;
    $patient->phone      = $request->phone;
    $patient->gender     = $request->gender;
    $patient->birth_date = $request->birth_date;
    $patient->location   = $request->location;


    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('patients', 'public');
        $patient->image = $path;
    }

    $patient->save();

    return response()->json([
        'message' => 'updated successfully',
        'patient' => $patient
    ], 200);

}
public function getTreatments(Request $request){
    $user=$request->user();
    $role=$user->role;
    if($role!='patient'){
        return response()->json(['message'=>' not authorize'],403);
    
}
    $patient=$user->patient;
    $appointments=$patient->appointments;
    $treatments=collect();
    foreach($appointments as $appointment){
        $treatment=$appointment->treatment;
        $treatments->push($treatment);

    }

    $treatments->select(['id','appointment_id','description','x_ray','diagnosed_disease','recovered_disease','bill','paid'])->sortByDesc('created_at')->values();
    return response()->json([$treatments],200);


}
public function getBalance(Request $request){
    $user=$request->user();
    $patient=$user->patient;
    $balance=$patient->wallet_balance;
    return response()->json([$balance],200);
}
public function getPrescriptions(Request $request){
    $user=$request->user();
    $patient=$user->patient;
    $prescriptions= $patient->prescriptions()->with('medicines')->orderByDesc('created_at')
        ->get();
    return response()->json([$prescriptions],200);
}
public function addComment(Request $request){
    $user=$request->user();
    $patient=$user->patient;
    $patient_id=$patient->id;
    $doctor_id=$request->doctor_id;
    $doctor=Doctor::find($doctor_id);
    $appointments=$doctor->appointments;
    $appointments1=$patient->appointments;
    $treatments=collect();
    foreach($appointments1 as $appointment){
        //$treatment=$appointment->treatment;
       // $treatments->push($treatment);
       if ($appointment->treatment) { // فقط لو عنده علاج
        $treatments->push($appointment->treatment);
    }

    }
    if(!$treatments)
        return response()->json(['message'=>'you can not comment because you  must have at least 3 treatments with this doctor']);
    $d_p_t=0;
    foreach($appointments as $appointment){
    foreach($treatments as $treatment)
        if($appointment->id==$treatment->appointment_id)
            $d_p_t++;
}
$count = $patient->comments()
        ->where('doctor_id',$doctor_id)
        ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
        ->count();
        if($count>=2)
            return response()->json(['message'=>'you can not comment because your limit is 2 comments a week for the same doctor'],400);
if ($d_p_t<3){
    return response()->json(['message'=>'you can not comment because you  must have at least 3 treatments with this doctor']);
}
else
    $comment=ModelsComment::create([
'doctor_id'=>$doctor_id,
'patient_id'=>$patient_id,
'content'=>$request->content
    ]);
    return response()->json(['message'=>'comment is added successfully'],200);
}
public function deleteComment(Request $request,$id){
    $user=$request->user();
    $patient=$user->patient;
    $comment=ModelsComment::find($id);
    if($comment->patient_id!=$patient->id)
        return response()->json(['message'=>'you can not delete another patient comment'],403);
    $comment->delete();
    return response()->json(['message'=>'comment is deleted successfully'],200);
}



}
