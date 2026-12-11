
@extends('layouts.admin')

@section('title', 'ویرایش پرواز')
@section('heading', 'ویرایش پرواز')

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.flights.flight.update', $flight->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- نمایش خطاهای اعتبارسنجی --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- شرکت هواپیمایی --}}
                <div class="form-group">
                    <label>شرکت هواپیمایی</label>

                    <select name="airline_id" class="form-control" required>
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}"
                                @selected(old('airline_id', $flight->airline_id) == $airline->id)>
                                {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('airline_id')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- فرودگاه مبدأ --}}
                <div class="form-group">
                    <label>فرودگاه مبدأ</label>

                    <select name="departure_id" class="form-control" required>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}"
                                @selected(old('departure_id', $flight->departure_id) == $airport->id)>
                                {{ $airport->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('departure_id')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- فرودگاه مقصد --}}
                <div class="form-group">
                    <label>فرودگاه مقصد</label>

                    <select name="arrival_airport_id" class="form-control" required>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}"
                                @selected(old('arrival_airport_id', $flight->arrival_airport_id) == $airport->id)>
                                {{ $airport->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('arrival_airport_id')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- شماره پرواز --}}
                <div class="form-group">
                    <label>شماره پرواز</label>

                    <input
                        type="text"
                        name="flight_number"
                        class="form-control"
                        value="{{ old('flight_number', $flight->flight_number) }}"
                        maxlength="20"
                        required
                    >

                    @error('flight_number')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان حرکت</label>

                    <input
                        type="text"
                        name="departure_datetime"
                        class="form-control"
                        placeholder="1405/09/15 21:30"
                        value="{{ old('departure_datetime', verta($flight->departure_datetime)->format('j/n/Y H:i')) }}"
                        required
                    >

                    @error('departure_datetime')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان رسیدن</label>

                    <input
                        type="text"
                        name="arrival_datetime"
                        class="form-control"
                        placeholder="1405/09/16 14:25"
                        value="{{ old('arrival_datetime', verta($flight->arrival_datetime)->format('j/n/Y H:i')) }}"
                        required
                    >

                    @error('arrival_datetime')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- قیمت --}}
                <div class="form-group">
                    <label>قیمت</label>

                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('price', $flight->price) }}"
                        required
                    >

                    @error('price')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ظرفیت --}}
                <div class="form-group">
                    <label>ظرفیت</label>

                    <input
                        type="number"
                        name="capacity"
                        class="form-control"
                        min="1"
                        value="{{ old('capacity', $flight->capacity) }}"
                        required
                    >

                    @error('capacity')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- وضعیت --}}
                <div class="form-group">
                    <label>وضعیت</label>

                    <select name="status" class="form-control" required>
                        @foreach (\App\Enums\FlightStatus::cases() as $status)
                            <option value="{{ $status->value }}"
                                @selected(old('status', $flight->status->value) == $status->value)>
                                {{ $status->title() }}
                            </option>
                        @endforeach
                    </select>

                    @error('status')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.flights.index') }}" class="btn btn-secondary">
                    بازگشت
                </a>

            </form>

        </div>
    </div>

@endsection
