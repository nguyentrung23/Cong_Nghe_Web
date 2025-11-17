<?php

    if(isset( $_GET['xoa_id'])){
        echo "xoa  1 file upload !";
    // xoa theo id - xoa 1 file
    echo $xoa_id = $_GET['xoa_id'];
    $conn = new mysqli("localhost", "root", "", "quanlifile",3308);
    $sql = "DELETE FROM `files` WHERE id='$xoa_id'";
    $result = $conn->query($sql);

    if($result){
        header("location:indexUser.php");
    }
    else{
        echo "<br> Loi ko xoa dc file";
    }
    }




if( isset($_POST['removeFilecheckbox_btn']) && !empty($_GET['checkbox'])  ){
   // xoa file check-box
    $id_checkbox_canXoa = $_GET['checkbox']; // 1 mang cac id can xoa [1,4,6,7]; - can chuyen ve chuoi de gan vao sql

    echo "<pre>";
    print_r($id_checkbox_canXoa);

}




echo "<br>xoa  all - check-box file upload !";









//xóa 1 file
// $ten_file_can_xoa = $_GET['ten_file_can_xoa'];
// unlink($ten_file_can_xoa);
// header('Location:indexUser.php');

// // xoa cac file check box
// if(isset($_POST['removeFilecheckbox_btn']) && !empty($_POST['checkbox'])){
//     $checkbox = $_POST['checkbox'];
//     foreach(  $checkbox  as $valueFile_checkbox){
//         $path = basename($valueFile_checkbox); // lay ten file 
//         if(file_exists("upload/$path")){
//              unlink("upload/$path");
//         }
       
//     }

// }
// header('Location:indexUser.php');

//xoa tat ca cac file

// if(isset($_POST['removeALL_Filecheckbox_btn']) && !empty($_POST['checkbox'])){
//     $allFileUpload = glob("upload/*"); // laay tat ca cac file
//     foreach(   $allFileUpload as $file){
//         unlink($file);
//     }
// }
// header('Location:indexUser.php');

?>