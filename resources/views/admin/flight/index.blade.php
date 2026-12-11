
@extends('layouts.admin')

@section('title', 'مدیریت پروازها')
@section('heading', 'مدیریت پروازها')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3>لیست پروازها</h3>

            <a href="{{ route('admin.flights.create') }}" class="btn btn-primary">
                افزودن پرواز جدید
            </a>
        </div>

        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>شماره پرواز</th>
                    <th>شرکت هواپیمایی</th>
                    <th>مبدأ</th>
                    <th>مقصد</th>
                    <th>زمان حرکت</th>
                    <th>قیمت</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                    @if($flights->count()>0)
                    @foreach($flights as $key=>$flight)
                        <tr>
                            <td> {{ $key+1 }}</td>
                            <td> {{ $flight->flight_number }}</td>
                            <td> {{ $flight->Airline?->name?? 'ثبت نشده' }}</td>
                            <td> {{ $flight->arrivalAirport?->name ?? 'ثبت نشده' }}</td>
                            <td> {{ $flight->departureAirport?->name ?? 'ثبت نشده' }}</td>
                            <td>
                                <span style="display: inline-block;
                                 direction: rtl">
                                    {{ verta($flight->departure_datetime)  ?? 'ثبت نشده' }}
                                </span>
                            </td>
                            <td> {{ $flight->price ?? 'ثبت نشده' }}</td>
                            <td> {{ $flight->status->title() }}</td>
                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('admin.flights.flight.show', $flight->id) }}"
                                       class="btn btn-primary btn-sm"
                                       title="مشاهده">
                                        <i class="ri-eye-line"></i>
                                    </a>

                                    <a href="{{ route('admin.flights.flight.edit', $flight->id) }}"
                                       class="btn btn-secondary btn-sm"
                                       title="ویرایش">
                                        <i class="ri-pencil-line"></i>
                                    </a>

                                    <form action="{{ route('admin.flights.flight.destroy', $flight->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('آیا از حذف این پرواز مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @endforeach
                @else
                    <tr colspan="8">
                       <td> داده ای یافت نشد</td>
                    </tr>
                @endif
                </tbody>

            </table>
        </div>
    </div>

@endsection
