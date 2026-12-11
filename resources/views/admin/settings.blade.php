@extends('layouts.admin')
@section('title', 'تنظیمات')
@section('heading', 'تنظیمات سیستم')
@section('content')
<div class="card card-pad">
    <div class="section-head"><div><h2>تنظیمات عمومی</h2><p>اطلاعات پایه وب‌سایت و راه‌های ارتباطی را مدیریت کنید.</p></div><i class="ri-settings-3-line settings-heading-icon"></i></div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form class="admin-form settings-form" method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')
        <div class="field"><label for="site_name">نام سایت</label><input id="site_name" name="site_name" required maxlength="150" value="{{ old('site_name', $settings['site_name'] ?? 'آسمان‌گشت') }}"></div>
        <div class="field"><label for="phone">شماره تماس</label><input id="phone" name="phone" maxlength="30" value="{{ old('phone', $settings['phone'] ?? '') }}" placeholder="021-00000000"></div>
        <div class="field"><label for="email">ایمیل</label><input id="email" type="email" name="email" maxlength="150" value="{{ old('email', $settings['email'] ?? '') }}" placeholder="info@example.com"></div>
        <div class="field"><label for="support_hours">ساعت پشتیبانی</label><input id="support_hours" name="support_hours" maxlength="100" value="{{ old('support_hours', $settings['support_hours'] ?? 'شبانه‌روزی') }}"></div>
        <div class="field full"><button class="btn btn-primary" type="submit"><i class="ri-save-3-line"></i> ذخیره تنظیمات</button></div>
    </form>
</div>
@endsection
