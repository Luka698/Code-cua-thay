<?php
require 'config.php';
require 'getdata.php';
require 'getuser.php';

$objGetAllUser = new MyGetUser();
if(isset($_GET['action']) && isset($_GET['id']))
{
  $get_action = $_GET['action']; //Nhận delete or update
  $get_uid = $_GET['id'];

  if($get_action === 'delete'){
      $objGetAllUser->ActionDeleteUser($get_uid);
      header('Location:user.php');
  }

//

}




 ?>
