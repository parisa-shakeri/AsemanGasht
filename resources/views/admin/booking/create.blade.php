@extends('layouts.admin')

@section('title', 'افزودن رزرو')
@section('heading', 'افزودن رزرو جدید')

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.bookings.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>انتخاب کاربر</label>
                    <select name="user_id" required>
                        <option value="">انتخاب کاربر</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                            @selected(old('user_id')==$user->id)
                            >
                                {{ $user->first_name }}{{ $user->last_name }}

                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                    <p>{{$message}}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label>انتخاب پرواز</label>
                    <select name="flight_id" required>
                        <option value="">انتخاب پرواز</option>
                        @foreach($flights as $flight)
                            <option value="{{ $flight->id }}"
                            @selected(old('flight_id')==$flight->id)>
                                {{ $flight->flight_number }}
                            </option>
                        @endforeach
                    </select>
                    @error('flight_id')
                    <p>{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>قیمت (تومان)</label>
                    <input type="number" name="total_price" min="0" required value="{{old('total_price')}}">

                    @error('total_price')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>وضعیت</label>
                    <select name="status">
                        <option value="">انتخاب کنید...</option>
                        @foreach(\App\Enums\BookingStatus::cases() as $status)
                            <option value="{{ $status->value }}"
                                @selected(old('status') == $status->value)
                            >
                                {{ $status->title() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">ثبت رزرو</button>
                <a href="{{ route('admin.bookings.index') }}">بازگشت</a>

            </form>

        </div>
    </div>

@endsection
