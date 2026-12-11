<?php

namespace App\Http\Requests\Panel;

use App\Enums\TourStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'departure' => [
                'nullable',
                'string',
                'max:200',
            ],

            'destination' => [
                'nullable',
                'string',
                'max:200',
            ],

            'status' => [
                'nullable',
                new Enum(TourStatus::class),
            ],

            'title' => [
                'nullable',
                'string',
                'max:200',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'image' => [
                'nullable',
                'image',
                'max:5120',
            ],

            'price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'capacity' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'start_date' => [
                'nullable',
                'string',
            ],

            'end_date' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'departure' => 'مبدا',
            'destination' => 'مقصد',
            'status' => 'وضعیت',
            'title' => 'عنوان',
            'description' => 'توضیحات',
            'image' => 'عکس',
            'price' => 'قیمت',
            'capacity' => 'ظرفیت',
            'start_date' => 'تاریخ شروع',
            'end_date' => 'تاریخ پایان',
        ];
    }
}
