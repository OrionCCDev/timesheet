<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApproveTimesheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isManagerChecker();
    }

    public function rules(): array
    {
        return [
            'rejection_reason' => 'required_if:action,reject|string|max:500',
            'action' => 'required|in:approve,reject',
        ];
    }
}

