<!DOCTYPE html>
<html lang="vi" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
    <form class="" action="home.php" method="post">
      <div>
        <input type="text" name="username" value="<?php if(isset($_COOKIE['user_cookie'])){echo $_COOKIE['user_cookie']; } ?>" placeholder="Tên truy cập">
      </div>
      <div>
        <input type="password" name="password" value="<?php if(isset($_COOKIE['pass_cookie'])){echo $_COOKIE['user_cookie']; } ?>" placeholder="Mật khẩu">
      </div>
      <div>
        <input type="checkbox" name="saveinfo" value="checked">Ghi nhớ thông tin đăng nhập.
      </div>
      <div>
        <button type="submit" name="login">Đăng nhập</button>
      </div>
    </form>



  </body>
</html>
