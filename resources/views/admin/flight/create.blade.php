@extends('layouts.admin')

@section('title', 'افزودن پرواز')
@section('heading', 'افزودن پرواز جدید')

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.flights.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>شرکت هواپیمایی</label>
                    <select name="airline_id" required>
                        <option value="">انتخاب شرکت هواپیمایی</option>
                        @foreach($airlines as $airline)
                            <option value="{{ $airline->id }}"
                            @selected(old('airline_id') == $airline->id)
                            >
                                {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('airline_id')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>فرودگاه مبدأ</label>
                    <select name="departure_id" required>
                        <option value="">انتخاب مبدأ</option>
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" @selected(old('departure_id')==$airport->id)>
                                {{ $airport->name }} - {{ $airport->city }}
                            </option>
                        @endforeach
                    </select>
                    @error('departure_id')
                    <p>{{@$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>فرودگاه مقصد</label>
                    <select name="arrival_airport_id" required>
                        <option value="">انتخاب مقصد</option>
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" @selected(old('arrival_airport_id') == $airport->id)>
                                {{ $airport->name }} - {{ $airport->city }}
                            </option>
                        @endforeach
                    </select>
                    @error('arrival_airport_id')
                    <p>{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>شماره پرواز</label>
                    <input type="number" name="flight_number" value="{{ old('flight_number') }}" required>

                    @error('flight_number')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان حرکت</label>
                    <input type="text" name="departure_datetime"
                           placeholder="1405/09/11 14:30"
                           required value="{{old('departure_datetime')}}">

                    @error('departure_datetime')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان رسیدن</label>
                    <input type="text" name="arrival_datetime"
                           placeholder="1405/09/11 14:30"
                           value="{{ old('arrival_datetime') }}" required>

                    @error('arrival_datetime')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>قیمت (تومان)</label>
                    <input type="number" name="price" min="0" required value="{{old('price')}}">

                    @error('price')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>ظرفیت</label>
                    <input type="number" name="capacity" min="1" required value="{{ old('capacity') }}">

                    @error('capacity')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>وضعیت</label>
                    <select name="status">
                        <option value="">انتخاب کنید...</option>
                        @foreach(\App\Enums\FlightStatus::cases() as $status)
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

                <button type="submit" class="btn btn-primary">ثبت پرواز</button>
                <a href="{{ route('admin.flights.index') }}">بازگشت</a>

            </form>

        </div>
    </div>

@endsection
