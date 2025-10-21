<!DOCTYPE html>
<html lang="vi" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
    <?php
    require 'config.php';
    require 'getdata.php';
    require 'getuser.php';
      session_start();
      //session_unset(); //Hủy tất cả các biến session
      //session_destroy(); //Hủy tất cả các session
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $username = $_POST["username"];
            $password = $_POST["password"];
                if(($username == "admin") && ($password == "admin")){
                    $_SESSION["user"] = $username;
                }

                if(isset($_POST["saveInfo"]) && ($saveInfo === "checked")){
                      setcookie("user_cookie",$username, time() + 3600,'/');
                      setcookie("pass_cookie",$password, time() + 3600,'/');
                }else{
                  setcookie("user_cookie",$username, time() - 3600,'/');
                  setcookie("pass_cookie",$password, time() - 3600,'/');
                }


              $objGetAllUser = new MyGetUser();
              $objGetAllUser->userLogin($username,$password);


    }


     ?>
     <form class="" action="logout.php" method="post">
       <div class="">
         <?php
        /*if(isset($_SESSION["user"])){
             echo "Xin chào:".$_SESSION["user"];
         }*/

          ?>
       </div>
       <div class="">
           <button type="submit" name="button">Đăng xuất</button>
       </div>
     </form>


  </body>
</html>
