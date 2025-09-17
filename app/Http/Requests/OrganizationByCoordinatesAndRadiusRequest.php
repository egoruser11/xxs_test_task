<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationByCoordinatesAndRadiusRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'longitude' => 'required|string|regex:/^-?\d+\.?\d*$/',
            'latitude' => 'required|string|regex:/^-?\d+\.?\d*$/',
            'radius' => 'required|int',
        ];
    }

}
