
@extends('layouts.admin')

@section('title', 'ویرایش تور')
@section('heading', 'ویرایش تور')

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.tours.tours.update', $tours->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>مبدا</label>

                    <input
                        type="text"
                        name="departure"
                        class="form-control"
                        value="{{ old('departure', $tours->departure) }}"
                        required
                    >

                    @error('capacity')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label>مقصد</label>

                    <input
                        type="text"
                        name="destination"
                        class="form-control"
                        value="{{ old('destination', $tours->destination) }}"
                        required
                    >

                    @error('destination')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label>عنوان</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $tours->title) }}"
                        required
                    >

                    @error('title')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">عکس</label>
                    @if($tours->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $tours->image) }}"
                                 style="width:100px;height:100px;object-fit:cover;border-radius:8px;" alt="عکس تور">
                        </div>
                    @endif
                    <input name="image" type="file" accept="image/*" class="form-control" >
                    @error('image') <p class="text-danger">{{ $message }}</p> @enderror

                </div>


                <div class="form-group">
                    <label>زمان شروع</label>

                    <input
                        type="text"
                        name="start_date"
                        class="form-control"
                        placeholder="1405/09/15 21:30"
                        value="{{ old('start_date	', verta($tours->start_date	)->format('j/n/Y H:i')) }}"
                        required
                    >

                    @error('start_date')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>زمان پایان</label>

                    <input
                        type="text"
                        name="end_date"
                        class="form-control"
                        placeholder="1405/09/16 14:25"
                        value="{{ old('end_date', verta($tours->end_date)->format('j/n/Y H:i')) }}"
                        required
                    >

                    @error('end_date')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>قیمت</label>

                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('price', $tours->price) }}"
                        required
                    >

                    @error('price')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>ظرفیت</label>

                    <input
                        type="number"
                        name="capacity"
                        class="form-control"
                        min="1"
                        value="{{ old('capacity', $tours->capacity) }}"
                        required
                    >

                    @error('capacity')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>وضعیت</label>

                    <select name="status" class="form-control" required>
                        @foreach (\App\Enums\TourStatus::cases() as $status)
                            <option value="{{ $status->value }}"
                                @selected(old('status', $tours->status->value) == $status->value)>
                                {{ $status->title() }}
                            </option>
                        @endforeach
                    </select>

                    @error('status')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label>توضیحات</label>

                    <input
                        type="text"
                        name="description"
                        class="form-control"
                        value="{{ old('description', $tours->description) }}"
                        required
                    >

                    @error('title')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.tours.index') }}" class="btn btn-secondary">
                    بازگشت
                </a>

            </form>

        </div>
    </div>

@endsection
