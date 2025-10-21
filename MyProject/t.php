<?php
  class MyConnectDatabase{
    private $servername;
    private $user;
    private $password;
    private $database;

    private $conn;
    protected function connect(){
      $this->servername = 'localhost';
      $this->user = 'root';
      $this->password = '';
      $this->database = 'php_database';

          $conn = new mysqli($this->servername, $this->user,$this->password,$this->database);
          return $conn;
    }


  }


  class GetListUserData extends MyConnectDatabase{
    protected function GetAllUser(){
      $query = "SELECT * FROM users";
      $result = $this->connect()->query($query);
      $getRows =  $result->num_rows;
      if($getRows>0){
        while($rows= $result->fetch_assoc()){
          $userRow[] = $rows;
        }
        return $userRow;
      }

      $this->disconnect();
    }
  }


  class ShowUserData extends GetListUserData{

    public function GetUser(){
          $userData = $this->GetAllUser();
            foreach ($userData as $data) {
        echo "ID" . $data['id'];
      }
    }
  }
 ?>
