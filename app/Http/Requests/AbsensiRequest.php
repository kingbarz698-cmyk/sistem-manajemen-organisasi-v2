<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('token')) {
            return;
        }

        $token = trim($this->input('token'));

        if (preg_match('/[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}/i', $token, $matches)) {
            $token = $matches[0];
        }

        $this->merge(['token' => $token]);
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string', 'uuid'],
            'lat'   => ['required', 'numeric', 'between:-90,90'],
            'lng'   => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'QR token tidak ditemukan.',
            'token.uuid'     => 'Format token tidak valid.',
            'lat.required'   => 'Data lokasi (latitude) diperlukan.',
            'lng.required'   => 'Data lokasi (longitude) diperlukan.',
            'lat.between'    => 'Nilai latitude tidak valid.',
            'lng.between'    => 'Nilai longitude tidak valid.',
        ];
    }
}
