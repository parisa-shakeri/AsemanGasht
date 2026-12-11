
@extends('layouts.admin')

@section('title', 'جزئیات پرواز')
@section('heading', 'جزئیات پرواز')

@section('content')

    <div class="card">
        <div class="card-body">

            <p><strong>شماره پرواز:</strong> {{ $flight->flight_number }}</p>
            <p><strong>شرکت هواپیمایی:</strong> {{ $flight->airline?->name ?? 'ثبت نشده' }}</p>
            <p><strong>مبدأ:</strong> {{ $flight->departureAirport?->name ?? 'ثبت نشده' }}</p>
            <p><strong>مقصد:</strong> {{ $flight->arrivalAirport?->name ?? 'ثبت نشده' }}</p>
            <p><strong>زمان حرکت:</strong> {{ $flight->departure_datetime ?? 'ثبت نشده'}}</p>
            <p><strong>زمان رسیدن:</strong> {{ $flight->arrival_datetime ?? 'ثبت نشده'}}</p>
            <p><strong>قیمت:</strong> {{ number_format($flight->price) ??'ثبت نشده' }} تومان</p>
            <p><strong>ظرفیت:</strong> {{ $flight->capacity ??'ثبت نشده' }} نفر</p>
            <p><strong>وضعیت:</strong> {{ $flight->status->title() }}</p>

            <a href="{{ route('admin.flights.flight.edit', $flight->id) }}" class="btn btn-primary">
                ویرایش
            </a>

            <a href="{{ route('admin.flights.index') }}">بازگشت به لیست</a>

        </div>
    </div>

@endsection
