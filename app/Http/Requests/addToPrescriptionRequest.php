<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class addToPrescriptionRequest extends FormRequest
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
            'medicine_id'=>'required|exists:medicines,id',
            'prescription_id'=>'required|exists:prescriptions,id',
            //
        ];
    }
}
