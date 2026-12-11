@extends('layouts.admin')

@section('title', 'افزودن تور')
@section('heading', 'افزودن تور جدید')

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label> مبدا </label>
                    <input type="text" name="departure" min="0" required value="{{old('departure')}}">

                    @error('departure')
                    <p>{{$message}}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label> مقصد </label>
                    <input type="text" name="destination" min="0" required value="{{old('destination')}}">

                    @error('destination')
                    <p>{{$message}}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label> عنوان تور </label>
                    <input type="text" name="title" min="0" required value="{{old('title')}}">

                    @error('title')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label >عکس</label>
                    <input name="image" type="file" accept="image/*" >

                    @error('image')
                    <p>{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان شروع</label>
                    <input type="text" name="start_date"
                           placeholder="1405/09/11 14:30"
                           required value="{{old('start_date')}}">

                    @error('start_date')
                    <p>{{$message}}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان پایان</label>
                    <input type="text" name="end_date"
                           placeholder="1405/09/11 14:30"
                           value="{{ old('end_date') }}" required>

                    @error('end_date')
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
                        @foreach(\App\Enums\TourStatus::cases() as $status)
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

                <div class="form-group">
                    <label>توضیحات</label>
                    <textarea name="description" required>
                        {{ old('description') }}
                    </textarea>
                    @error('description')
                    <p>{{$message}}</p>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">ثبت تور</button>
                <a href="{{ route('admin.tours.index') }}">بازگشت</a>

            </form>

        </div>
    </div>

@endsection
