<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TreatmentRequest extends FormRequest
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
            'appointment_id'=>'required|exists:appointments,id',
            'description'=>'required|string',
            'x_ray'=>'required|boolean',
            'diagnosed_disease'=>'string',
            'recovered_disease'=>'string'
            //
        ];
    }
}
