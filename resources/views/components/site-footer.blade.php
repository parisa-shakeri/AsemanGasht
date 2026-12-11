<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="brand"><span class="brand-mark">✈</span> آسمان‌گشت</div>
                <p>همراه شما برای تجربه سفرهایی آسوده، خاطره‌انگیز و هوشمندانه. پرواز، تور و خدمات سفر در یک جا.</p>
            </div>
            <div><h4>دسترسی سریع</h4>
                <p><a href="{{ url('/flights') }}">جستجوی پرواز</a><br><a href="{{ url('/tours') }}">تورهای
                        گردشگری</a><br><a href="{{ url('/services') }}">خدمات سفر</a></p></div>
            <div><h4>راهنما</h4>
                <p><a href="{{ url('/about') }}">درباره ما</a><br><a href="{{ url('/contact') }}">تماس با ما</a><br><a
                        href="{{ url('/profile') }}">پیگیری رزرو</a></p></div>
            <div><h4>ارتباط با ما</h4>
                <p>۰۲۱-۴۴۴۴۴۴۴۴<br>info@aseman-gasht.ir<br>تهران، ایران</p></div>
        </div>
        <div class="footer-bottom">© {{ date('Y') }} آسمان‌گشت</div>
    </div>
</footer>
