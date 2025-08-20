<?php

namespace App\Http\Requests\Admin\FleetDriver;

use App\Http\Requests\BaseRequest;

class UpdateFleetDriverRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|max:50',
            'mobile'=>'required|mobile_number|min:8',
            'email'=>'required|email',
            'transport_type'=>'sometimes',
            'company'=>'sometimes',
            'type' => 'sometimes|required',
            'owner_id' => 'required',
        ];
    }
}