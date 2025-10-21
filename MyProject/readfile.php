<?php
    //Mở file myfile.txt
/*
    $path = "myfile.txt"; //Lấy đường dẫn file
        $file = fopen($path,"a") or die("Không tim thấy file: $path"); //r: chỉ đọc; w : mở file và ghi đè; a: mở file và ghi tiếp ;
            //echo fread($file,filesize($path));
            $new_text = "Xin chào các bạn sinh viên K18\n";
                fwrite($file,$new_text);



    fclose($file);

*/

  try{
        $byZero = 1/0; //Lôi chia /0
      }catch(DivisionByZeroError $errByZero){
          echo $errByZero->getMessage()."-".$errByZero->getCode();
  }finally{
    //echo "Lệnh luôn được thực thi";
  }


 ?>
