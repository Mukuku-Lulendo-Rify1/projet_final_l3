<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRendezVousRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|integer',
            'medecin_id' => 'required|integer',
            'date_rdv' => 'required|date',
            'heure_rdv' => 'required',
            'statut' => 'required|string',
            'motif' => 'nullable|string',
        ];
    }
}