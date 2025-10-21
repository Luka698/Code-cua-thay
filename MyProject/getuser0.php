<?php
  class MyGetUser extends MyGetData{
    public function GetListUser(){
      $getUser = $this->GetUserData(); // Trả về dữ liệu dạng mảng
            echo "<table style='border-collapse:collapse;'>
                  <tr style='background:#000;color:#fff;'><td>ID</td>
                      <td>Tên người dùng</td>
                      <td>Mật khẩu</td><tr>
              ";
            foreach ($getUser as $row) {
              echo "<tr style='background:#ff0000;color:#fff;'><td>".$row['id']."</td>";
              echo "<td>".$row['username']."</td>";
              echo "<td>".$row['password']."</td></tr>";
            }
            echo "</table>";
    }

//Tạo function userLogin
    public function userLogin($user, $password){
      $userlog = $this->isLog($user,$password);
      if($userlog){
        echo "Đăng nhập thành công.";
      }else{
        echo "Tài khoản hoặc mật khẩu không chính xác.";
      }
    }


// Tạo function InsertUser
    public function InsertUser($username, $password){
        $insertUser = $this->InsertNewUser($username,$password);
            if($insertUser){ echo "Thêm mới người dùng thành công."; }
                else { echo "Có lỗi khi thêm mới dữ liệu người dùng."; }
    }





  }



?>
