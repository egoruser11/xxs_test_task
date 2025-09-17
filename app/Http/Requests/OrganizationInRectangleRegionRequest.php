<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationInRectangleRegionRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bbox.north' => 'required|string|regex:/^-?\d+\.?\d*$/',
            'bbox.south' => 'required|string|regex:/^-?\d+\.?\d*$/',
            'bbox.west' => 'required|string|regex:/^-?\d+\.?\d*$/',
            'bbox.east' => 'required|string|regex:/^-?\d+\.?\d*$/',
        ];
    }

}
