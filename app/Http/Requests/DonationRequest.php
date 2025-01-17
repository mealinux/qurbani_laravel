<?php

namespace App\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class DonationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'phone' => ['required', new PhoneNumber()],
            'donation_type_id' => 'required|numeric|between:1,4',
            'quantity' => 'required|numeric|between:1,7',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bagisci Adi zorunludur.',
            'name.string' => 'Bagisci Adi bir metin olmalidir.',
            'name.max' => 'Bagisci Adi en fazla 100 karakter olmalidir.',

            'phone.required' => 'Telefon alani zorunludur.',

            'donation_type_id.required' => 'Bagis Turu alani zorunludur.',
            'donation_type_id.numeric' => 'Bagis Turu alani bir sayi olmalidir.',
            'donation_type_id.between' => 'Bagis Turu 1 ile 4 arasında bir değer olmalidir.',

            'quantity.required' => 'Miktar alani zorunludur.',
            'quantity.numeric' => 'Miktar alani bir sayi olmalidir.',
            'quantity.between' => 'Miktar 1 ile 7 arasinda bir değer olmalidir.',
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Bagisci Adi',
            'phone' => 'Telefon',
            'donation_type_id' => 'Bagis Türü',
            'quantity' => 'Miktar',
        ];
    }
}
