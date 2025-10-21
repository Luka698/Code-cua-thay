<?php
//Tạo ra đối tượng con người
class People{
    private $name;
    private $age;

    function set_name($name){
      $this->name = $name;
    }

    function get_name(){
      return $this->name;
    }

   function set_age($age){
     $this->age = $age;
   }

   function get_age(){
     return $this->age;
   }

/*
   function __construct() //Hàm khởi tạo không có tham số
   {

   } */

   function __construct($name, $age){
       $this->name = $name;
       $this->age = $age;
   }

  function info(){
    echo "Tôi tên là: $this->name - $this->age tuổi";
  }
}


class Student extends People{
    private $id;
    private $email;

    function set_id($id){
      $this->id = $id;
    }

    function get_id(){
      return $this->id;
    }

    function set_email($email){
      $this->email = $email;
    }

    function get_email(){
      return $this->email;
    }

    function info(){
      parent::info();
      echo " - Mã sinh viên: $this->id - Email: $this->email";
    }


}



//Khởi tạo đối lượng

$objStudent = new Student("Trần Văn Minh",30);
$objStudent->set_id("CQDH160010");
$objStudent->set_email("tranvanminh@gmail.com");
$objStudent->info();

/*
$objPeople = new People("Nguyễn Thị Linh",28);
$objPeople->info();
*/
/*
$objPeople->set_name("Nguyễn Văn Anh");
$objPeople->set_age(20);*/


 ?>
