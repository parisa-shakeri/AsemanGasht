@extends('layouts.admin')
@section('title','داشبورد مدیریت')
@section('heading','داشبورد مدیریتی')
@section('content')
    <div class="stats">
        <div class="stat"><small>رزروهای امروز</small>
            <h2>{{ $todayBookings ?? '—' }}</h2><span class="muted">آمار رزروها</span></div>
        <div class="stat"><small>فروش این ماه</small>
            <h2>{{ $monthlySales ?? '—' }}</h2><span class="muted">مجموع فروش</span></div>
        <div class="stat"><small>کاربران</small>
            <h2>{{ $usersCount ?? '—' }}</h2><span class="muted">کاربران ثبت‌نام‌شده</span></div>
        <div class="stat"><small>پروازهای فعال</small>
            <h2>{{ $activeFlights ?? '—' }}</h2><span class="muted">پروازهای برنامه‌ریزی‌شده</span></div>
    </div>
    <div class="grid3">
        <div class="card card-pad" style="grid-column:span 2"><h3>نمای کلی فروش</h3>
            <div class="chart">@foreach ([40,62,47,80,54,70,95,58,77,85,66,100] as $v)
                    <span style="height:{{ $v }}%"></span>
                @endforeach</div>
            <small class="muted">نمودار در انتظار اتصال به داده‌های واقعی</small></div>
        <div class="card card-pad"><h3>عملیات سریع</h3>
            <p><a class="btn btn-light" href="{{ url('/admin/flights/create') }}">+ افزودن پرواز</a></p>
            <p><a class="btn btn-light" href="{{ url('/admin/tours/create') }}">+ افزودن تور</a></p>
            <p><a class="btn btn-light" href="{{ url('/admin/booking') }}">بررسی رزروها</a></p></div>
    </div>
@endsection
