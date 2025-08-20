<?php

namespace App\Http\Requests\Admin\Commission;

use Illuminate\Foundation\Http\FormRequest;

class CommissionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'driver_type' => 'required',
            'commission_type' => 'required',
            'amount' => 'required',
        ];
    }
}
