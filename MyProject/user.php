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

  $objGetAllUser = new MyGetUser();
  $objGetAllUser->GetListUser();

  //$objGetAllUser->userLogin('guest','guest');
  //  $objGetAllUser->InsertUser('cnnt','cntt');


 ?>




  </body>
</html>
