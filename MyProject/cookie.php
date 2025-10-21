<?php
// key : Tên lưu trữ cookie
//value: Giá trị của cookie cần lưu trữ
// Thơi gian hết hạn duy trì cookie
// string path : '/'

$key_cookie = "my_cookie";
$value_cookie = "Xin chào các bạn đã đến với PHP";

    setcookie($key_cookie,$value_cookie, time() + (3600*0),'/');
    /*Lữu trữ biến cookie với teen my_cookie trong 1 giờ
      Tạo trang log.php. Tạo thêm thẻ input checbox: với label: Lưu lại thông tin tên truy cập
      - Khi người dung check vào Lưu thông tin thì toàn bộ thông tin đăng nhập (user & pass)
        sẽ được lưu trữ trên cookie (Khi mà người dùng đăng nhập thành công)


      */
 ?>
