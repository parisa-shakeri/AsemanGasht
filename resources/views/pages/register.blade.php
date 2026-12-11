@extends('layouts.auth')
@section('title','ثبت‌نام | آسمان‌گشت')
@section('content')
    <section class="section">
        <div class="card form-card"><h1>ایجاد حساب کاربری</h1>
            <p class="muted">برای ثبت‌نام فرم زیر را تکمیل کنید</p>
            <form class="form-stack" method="POST"
                  action="{{ url('/register') }}">
                @csrf
                <label>
                    نام
                    <input name="first_name" value="{{old('first_name')}}" required>
                </label>
                <label>
                    نام خانوادگی
                    <input name="last_name" value="{{old('last_name')}}" required>
                </label>
                <label>
                    ایمیل
                    <input name="email" value="{{old('email')}}" required>
                </label>
                <label>رمز عبور
                    <input name="password" type="password" required minlength="8">
                </label>
                <button class="btn btn-primary">ثبت‌نام</button>
            </form>
            <p class="muted">حساب دارید؟
                <a href="{{ route('admin.auth.login') }}" style="color:var(--blue)">وارد شوید</a></p>
        </div>
    </section>
@endsection
