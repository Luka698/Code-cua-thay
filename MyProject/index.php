<!DOCTYPE html>
<html lang="vi" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
<form name="frmIndex" method="post" action="">
<?php
/*
    date_default_timezone_set('Asia/Ho_Chi_Minh'); //Lấy múi giờ của VN
        $my_date = date("d/m/y"); //d: Ngày; m: Tháng; y: 2 số cuối của năm; Y: Đầy đủ 4 chữ số của năm
            $my_date1 = date("d/m/Y H:i:s"); //H: Giờ ;  i: Phút; s: giây
                echo "Ngày: $my_date1";

*/

session_start();
    $_SESSION["user"] = "Adminstrator";
        $_SESSION["password"] = "123";


/*
  Tạo trang login.php gồm 2 thẻ input text:
  Tên truy cập và Mật khẩu; 1 nút bấm: Đăng nhập
  Khi người dùng ấn nút Đặng nhập thì sẽ khởi tạo biến session
  lưu trữ tên truy cập.
  Giả định: user và pass đăng nhập có giá trị là: "admin"
  Sau khi đăng nhập thành công thì sẽ chuyển hướng sang trang home.php
  - Trang home.php sẽ hiển thị biến session đã lưu trữ tên truy cập.
  Có nút bấm Đăng xuất: Khi người dùng ân nút Đăng xuất sẽ hủy biến session
  lưu trữ tên truy cập và quay trở lại trang login.php
*/
 ?>




</form>

  </body>
</html>
