<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only the submitter can edit, and only if still in draft
        $document = $this->route('document');
        return auth()->id() === $document->submitted_by && $document->isDraft();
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
}
