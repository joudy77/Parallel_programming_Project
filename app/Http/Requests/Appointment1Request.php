<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Appointment1Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'appointment_id' => 'required|exists:appointments,id',
        'patient_id' => 'exists:patients,id',
        'doctor_id'=>'exists:doctors,id'
            //
        ];
    }
}
