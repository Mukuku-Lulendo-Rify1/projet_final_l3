<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rendez_vous_id' => 'required|integer',
            'diagnostic' => 'required|string',
            'traitement' => 'required|string',
            'observation' => 'nullable|string',
        ];
    }
}