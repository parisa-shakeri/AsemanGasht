<?php
namespace App\Http\Requests\Panel;

use App\Enums\TourStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'departure' => [
                'required',
                'string',
                'max:200',
            ],

            'destination' => [
                'required',
                'string',
                'max:200',
            ],

            'status' => [
                'required',
                new Enum(TourStatus::class),
            ],

            'title' => [
                'required',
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
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1',
            ],

            'start_date' => [
                'required',
                'string',
            ],

            'end_date' => [
                'required',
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
