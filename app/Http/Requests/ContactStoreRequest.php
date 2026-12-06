<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactStoreRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->plainText('name'),
            'email' => $this->plainText('email'),
            'subject' => $this->plainText('subject'),
            'message' => $this->plainText('message'),
        ]);
    }

    public function rules(): array
    {
        $singleLine = 'not_regex:/[\x00-\x1F\x7F\x{2028}\x{2029}]/u';
        $messageText = 'not_regex:/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F\x{2028}\x{2029}]/u';

        return [
            'name' => ['required', 'string', 'max:255', $singleLine],
            'email' => ['required', 'string', 'max:255', 'email:rfc,filter'],
            'subject' => ['required', 'string', 'max:255', $singleLine],
            'message' => ['required', 'string', 'max:5000', $messageText],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('contact.index');
    }

    private function plainText(string $key): mixed
    {
        $value = $this->input($key);

        if (! is_string($value)) {
            return $value;
        }

        return trim(strip_tags(str_replace("\0", '', $value)));
    }
}
