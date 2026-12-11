<?php

namespace App\Http\Requests\Panel;

use App\Enums\FlightStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreFlightRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'airline_id' => [
                'nullable',
                Rule::exists('airlines', 'id'),
            ],

            'departure_id' => [
                'nullable',
                Rule::exists('airports', 'id'),
            ],

            'arrival_airport_id' => [
                'nullable',
                Rule::exists('airports', 'id'),
            ],

            'flight_number' => [
                'nullable',
                'string',
                'max:20',
            ],

            'departure_datetime' => [
                'nullable',
//                'after_or_equal:today',
            ],

            'arrival_datetime' => [
                'nullable',
//                'after:departure_datetime',
            ],

            'price'=>[
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'capacity' => [
                'nullable',
                'numeric',
            ],

            'status' => [
                'nullable',
                new Enum(FlightStatus::class),
            ]
        ];
    }

    /**
     * @return string[]
     */
    public function attributes(): array
    {
        return [
            'airline_id' => 'شناسه آژانس هواپیمایی',
            'departure_id' => 'شناسه فرودگاه مبدا',
            'arrival_id' => 'شناسه فرودگاه مقصد',
            'flight_number' => 'شماره پرواز',
            'departure_datetime' => 'زمان حرکت',
            'arrival_datetime' => 'زمان رسیدن',
            'price' => 'قیمت',
            'capacity' => 'ظرفیت',
            'status' => 'وضعیت',
        ];
    }
}
