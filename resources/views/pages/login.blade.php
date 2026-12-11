@extends('layouts.auth')
@section('title','ورود | آسمان‌گشت')
@section('content')
    <section class="section">
        <div class="card form-card"><h1>خوش آمدید</h1>
            <p class="muted">برای ورود اطلاعات خود را وارد کنید</p>
            <form class="form-stack" method="POST"
                  action="{{ route('admin.auth.login') }}">
                @csrf
                <label>
                     ایمیل
                    <input name="email" placeholder="ایمیل خود را وارد کنید" value="{{ old('email') }}" required>
                </label>
                <label>
                    رمز عبور
                    <input name="password" type="password" placeholder="رمزعبور خود را وارد کنید" required>
                </label>
                <button class="btn btn-primary">ورود به حساب</button>

            </form>
            <p class="muted">حساب ندارید؟ <a href="{{ route() }}" style="color:var(--blue)">ثبت‌نام کنید</a>
            </p></div>
    </section>
@endsection
