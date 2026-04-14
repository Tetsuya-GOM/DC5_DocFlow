<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'min:5', 'max:255'],
            'description'     => ['nullable', 'string', 'max:2000'],
            'type'            => ['required', 'in:memo,report,request,contract,policy'],
            'priority'        => ['required', 'in:low,normal,high,urgent'],
            'required_levels' => ['required', 'integer', 'min:1', 'max:3'],
            'approvers'       => ['required', 'array', 'min:1'],
            'approvers.*'     => ['required', 'exists:users,id'],
            'file'            => ['nullable', 'file', 'mimes:pdf,doc,docx,xlsx,xls,png,jpg', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Document title is required.',
            'title.min'            => 'Title must be at least 5 characters.',
            'type.required'        => 'Please select a document type.',
            'priority.required'    => 'Please select a priority level.',
            'approvers.required'   => 'At least one approver must be assigned.',
            'approvers.*.exists'   => 'One or more selected approvers are invalid.',
        ];
    }
}
