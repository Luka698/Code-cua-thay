<?php
  class MyGetData extends MyConnection {
        protected function GetUserData(){
            $query = "SELECT * FROM users"; //Câu lệnh truy vấn lấy toàn bộ dữ liệu từ bảng users
            $result = $this->Connect()->query($query); //Thực thi câu lệnh truy vấn
            $getRows = $result->num_rows; // Trả về số dòng tồn tại trong bảng users
            if($getRows>0){
              while($rows = $result->fetch_assoc()){
                $arrayRowUser[] = $rows;  //Tạo ra mảng arrayRowUser để lưu trữ trường dữ liệu
              }
              return $arrayRowUser;  //Trả về mảng
            }
          }

//Tạo function : isLog

        protected function isLog($user, $password){
            $query = "SELECT * FROM users WHERE username='$user' AND password='$password'";
            $result = $this->Connect()->query($query);
            $getRows = $result->num_rows;
            if($getRows>0){
              return TRUE; //Nếu như tồn tại field trả về TRUE
            }else{
              return FALSE; ////Nếu như không tồn tại field trả về FALSE
            }
        }

//Tạo function : Insert new user

    protected function InsertNewUser($username,$password){
      $query = "INSERT INTO users(username,PASSWORD)
              VALUES('$username','$password')";
                 $result = $this->Connect()->query($query);
                 if($result){ return TRUE;}
                 else { return FALSE; }
    } // Function sẽ trả về TRUE khi câu lệnh insert được thực thi và
    //Trả về FALSE khi câu lệnh insert không được thực thi (có lỗi phát sinh).

    protected function DeleteUser($uid){
      $query = "DELETE FROM users WHERE id=$uid";
                 $result = $this->Connect()->query($query);
                 if($result){ return TRUE;}
                 else { return FALSE; }
    } // Function sẽ trả về TRUE khi câu lệnh insert được thực thi và

}

?>
