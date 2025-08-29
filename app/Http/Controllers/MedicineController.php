<?php

namespace App\Http\Controllers;

use App\Events\StockUpdated;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Supply;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    //
    public function get_medicines (Request $request){
        $user=$request->user();
        $doctor=$user->doctor;
        $doctor_id=$doctor->id;
        $patient_id=$request->patient_id;
        if($user->role!='doctor')
        return response()->json(['message'=>'You dont have authority'],403);
    $prescription = Prescription::create([
        'patient_id' => $patient_id,
        'doctor_id' => $doctor_id,
        'date' => Carbon::today()->toDateString()
    ]);
    
        $today = Carbon::today();
        $patient = Patient::findOrFail($patient_id);
        $medicines = Medicine::with(['prescriptions' => function ($q) use ($patient_id, $today) {
        $q->where('patient_id', $patient_id)
        ->wherePivot('finish_date', '>', $today);
    }])
    ->paginate(10) 
    ->through(function ($medicine) use ($patient_id, $today) {
        
        $currentPrescription = $medicine->prescriptions->first();
        
        return [
            'id' => $medicine->id,
            'name' => $medicine->trade_name,
            'image'=>$medicine->image,
            'dose' => $currentPrescription?->pivot?->dose??0, 
        ];
    });

    return response()->json([
        'prescription_id'=>$prescription->id,
        'medicines' =>$medicines->items(),
        'current_page' => $medicines->currentPage(),
        'last_page' => $medicines->lastPage(),
        'per_page' => $medicines->perPage(),
        'total_records' => $medicines->total(),
        'next_page_url' => $medicines->nextPageUrl()
    ],200);
}


    /*   $medicines = Medicine::query()
    ->select('id','trade_name', 'price', 'image')
    ->paginate(10);
    return response()->json([
        'medicines' =>$medicines->items(),
        'current_page' => $medicines->currentPage(),
        'last_page' => $medicines->lastPage(),
        'per_page' => $medicines->perPage(),
        'total_records' => $medicines->total(),
        'next_page_url' => $medicines->nextPageUrl()
    ],200);
    }*/
    public function updateQuantity(Request $request )
{
    $kind=$request->kind;
    $id=$request->id;

    if($kind=='medicine'){
    $medicine = Medicine::findOrFail($id);
    $medicine->quantity = $request->quantity;
    $medicine->save();
    event(new StockUpdated($medicine));
    }
    elseif($kind=='glass'){
    $supply = Supply::findOrFail($id);
    $supply->quantity = $request->quantity;
    $supply->save();
    event(new StockUpdated($supply));
    }
    else {
    return response()->json(['message' => 'unknown type'], 400);
}
    return response()->json(['message' => 'updated succefully']);


    
}
}
