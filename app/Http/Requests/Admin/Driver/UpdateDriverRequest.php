<?php

namespace App\Http\Requests\Admin\Driver;

use App\Http\Requests\BaseRequest;

class UpdateDriverRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'sometimes|max:50',
            'first_name' => 'sometimes|max:50',
            'last_name' => 'sometimes|max:50',
            'mobile'=>'required|mobile_number|min:8',
            'email'=>'required|email',
            'transport_type'=>'sometimes',
            'siren_no'=>'sometimes',
            // 'address'=>'required|min:10',
            // 'state'=>'max:100',
            // 'city'=>'required',
            // 'country'=>'required|exists:countries,id',
            // 'gender'=>'required|in:male,female,others',
            // 'is_company_driver' => 'sometimes|required|in:0,1',
            'company'=>'sometimes',
            'company_name'=>'sometimes',
            'company_address'=>'sometimes',
            // 'type' => 'sometimes|required',
            // 'owner_id' => 'required',


        ];
    }
}
