<?php

namespace App\Http\Requests;

use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;

class CreateJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $salaryFrom = removeCommaFromNumbers($this->request->get('salary_from'));
        $salaryTo = removeCommaFromNumbers($this->request->get('salary_to'));

        $this->request->set('salary_from', $salaryFrom);
        $this->request->set('salary_to', $salaryTo);

        $addresses = $this->input('addresses');

        if (!empty($addresses[0]['zip_code'])) {
            $addresses[0]['zip_code'] = preg_replace('/\D/', '', $addresses[0]['zip_code']);
            $this->merge([
            'addresses' => $addresses
        ]);
    }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = Job::$rules;

        if (in_array($this->input('work_format'), ['in_personal', 'hybrid'])) {
        $rules['addresses.0.zip_code'] = 'required|string|max:9';
        $rules['addresses.0.street'] = 'required|string|max:255';
        $rules['addresses.0.number'] = 'required|string|max:10';
        $rules['addresses.0.complement'] = 'nullable|string|max:255';
        $rules['addresses.0.neighborhood'] = 'required|string|max:255';
        $rules['addresses.0.city_name'] = 'required|string|max:255';
        $rules['addresses.0.state_uf'] = 'required|string|max:2';
    } else {
        $rules['addresses.0.zip_code'] = 'nullable|string|max:9';
        $rules['addresses.0.street'] = 'nullable|string|max:255';
        $rules['addresses.0.number'] = 'nullable|string|max:10';
        $rules['addresses.0.complement'] = 'nullable|string|max:255';
        $rules['addresses.0.neighborhood'] = 'nullable|string|max:255';
        $rules['addresses.0.city_name'] = 'nullable|string|max:255';
        $rules['addresses.0.state_uf'] = 'nullable|string|max:2';
    }

        return $rules;
    }
}
