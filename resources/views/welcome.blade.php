<!DOCTYPE html>
<html>
<body>
    <h2>Menu Chuyển Trang (Dùng Named Routes)</h2>
    <ul>
        <li><a href="{{ route('home') }}">Trang chủ</a></li>
        <li><a href="{{ route('about') }}">Giới thiệu</a></li>
        <li><a href="{{ route('contact') }}">Liên hệ</a></li>
        <li><a href="{{ route('shop.products') }}">Sản phẩm</a></li>
        <li><a href="{{ route('shop.cart') }}">Giỏ hàng</a></li>
    </ul>
</body>
</html>
