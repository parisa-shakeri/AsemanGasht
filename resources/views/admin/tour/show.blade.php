
@extends('layouts.admin')

@section('title', 'جزئیات تور')
@section('heading', 'جزئیات تور')

@section('content')

    <div class="card">
        <div class="card-body">

            <p><strong>مبدا:</strong> {{ $tours->departure }}</p>
            <p><strong>مقصد:</strong> {{ $tours->destination }}</p>
            <p><strong>عنوان:</strong> {{ $tours->title }}</p>
            <strong>عکس :</strong>
            @if($tours->image)
                <img src="{{ asset('storage/' . $tours->image) }}"
                     style="width:200px;height:200px;object-fit:cover;border-radius:8px;" alt="">
            @else
                <p class="text-muted">—</p>
            @endif
            <p><strong>توضیحات:</strong> {{ $tours->description ?? 'ثبت نشده' }}</p>
            <p><strong>زمان شروع:</strong>
                {{ verta($tours->start_date)->format('Y/m/d H:i') }}
            </p>
            <p><strong>زمان پایان:</strong>
                {{ verta($tours->end_date)->format('Y/m/d H:i') }}
            </p>
            <p><strong>قیمت:</strong>
                {{ $tours->price !== null ? number_format($tours->price) : 'ثبت نشده' }} تومان
            </p>
            <p><strong>ظرفیت:</strong> {{ $tours->capacity ??'ثبت نشده' }} نفر</p>
            <p><strong>وضعیت:</strong> {{ $tours->status->title() }}</p>

            <a href="{{ route('admin.tours.tours.edit', $tours->id) }}" class="btn btn-primary">
                ویرایش
            </a>

            <a href="{{ route('admin.tours.index') }}">بازگشت به لیست</a>
        </div>
    </div>

@endsection
