@extends('layouts.admin')
@section('title', 'مدیریت کاربران')
@section('heading', 'مدیریت کاربران')
@section('content')
<div class="card card-pad">
    <div class="section-head">
        <div><h2>فهرست کاربران</h2><p>مشاهده اعضای ثبت‌نام‌شده در سامانه</p></div>
        <span class="status">{{ $users->total() }} کاربر</span>
    </div>
    <form method="GET" action="{{ route('admin.users.index') }}" class="user-search">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="جستجو بر اساس نام، ایمیل یا شماره تماس...">
        <button class="btn btn-primary" type="submit"><i class="ri-search-line"></i> جستجو</button>
        @if(request('search')) <a class="btn btn-outline" href="{{ route('admin.users.index') }}">پاک کردن</a> @endif
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>نام و نام خانوادگی</th><th>ایمیل</th><th>شماره تماس</th><th>نقش</th><th>تاریخ عضویت</th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>{{ trim($user->first_name.' '.$user->last_name) ?: '—' }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?: '—' }}</td>
                    <td><span class="status {{ $user->role?->is_admin ? '' : 'pending' }}">{{ $user->role?->name ?? 'بدون نقش' }}</span></td>
                    <td>{{ $user->created_at?->format('Y/m/d') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-state">{{ request('search') ? 'کاربری با این مشخصات پیدا نشد.' : 'هنوز کاربری ثبت نشده است.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $users->links() }}</div>
</div>
@endsection
