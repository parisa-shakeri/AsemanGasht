<aside class="sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark"><i class="ri-flight-takeoff-line"></i></span> آسمان‌گشت</a>
    <nav aria-label="منوی مدیریت">
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="ri-dashboard-line"></i><span>داشبورد</span></a>
        <a class="{{ request()->routeIs('admin.flights.*') ? 'active' : '' }}" href="{{ route('admin.flights.index') }}"><i class="ri-flight-takeoff-line"></i><span>پروازها</span></a>
        <a class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}"><i class="ri-ticket-2-line"></i><span>رزروها</span></a>
        <a class="{{ request()->routeIs('admin.tours.*') ? 'active' : '' }}" href="{{ route('admin.tours.index') }}"><i class="ri-map-2-line"></i><span>تورها</span></a>
        <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="ri-group-line"></i><span>کاربران</span></a>
        <a class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="ri-settings-3-line"></i><span>تنظیمات</span></a>
        <a href="{{ url('/') }}"><i class="ri-external-link-line"></i><span>مشاهده سایت</span></a>
    </nav>
</aside>
