<?php
  //Servername; user; pass; database
  class MyConnection{
    private $servername;
    private $user;
    private $password;
    private $database;

    protected function Connect(){
      $this->servername = 'localhost';
      $this->user = 'root';
      $this->password = '';
      $this->database = 'php_database';
      $conn = new mysqli($this->servername, $this->user, $this->password,
       $this->database);
      return $conn;
    }

  }





 ?>
