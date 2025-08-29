<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContractRequest;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    //
    public function requestNewContract(ContractRequest $request){
        
        $user=$request->user();
        $doctor=$user->doctor;
        if($user->role!='doctor'){
            return response()->json(['messaage'=>'not authorized'],403);
        }    
    $from=Carbon::today();
    $to=$request->to;
    $id=$doctor->id;
    $name=$doctor->name;
    $users=User::where('role','admin')->get();
    foreach($users as $user){
    Notification::create([
        'user_id'=>$user->id,
        'title'=>'Request new contract',
        'content'=>"Doctor $name request a new contract to the date $to
        Do you approve that ?",
        'date'=>$to,
        'doctor_id'=>$user->id,
        'is_read'=>false
    ]);
}
return response()->json(['message'=>'your request is sent'],200);
    }
}
