<?php

if (isset($_GET['xoa_id'])) {
    echo "xoa  1 file upload !";
    // xoa theo id - xoa 1 file
    echo $xoa_id = $_GET['xoa_id'];
    //xoa o file thu mục vật lí (upload)
    $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);
    $sql = "SELECT `file_name` FROM `files` WHERE id ='$xoa_id'";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $file_path = "upload/" . $row['file_name'];
        if (file_exists($file_path)) {
            unlink($file_path); //xoa file vat li
        }
    }
    //xoa trong csdl
    $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);
    $sql = "DELETE FROM `files` WHERE id='$xoa_id'";
    $result = $conn->query($sql);


    if ($result) {
        header("location:indexUser.php");
    } else {
        echo "<br> Loi ko xoa dc file";
    }
}




if (isset($_POST['removeFilecheckbox_btn']) && !empty($_POST['checkbox'])) {
    // xoa file check-box
    $checkbox_canXoa = $_POST['checkbox']; // 1 mang cac id can xoa [1,4,6,7]; - can chuyen ve chuoi de gan vao sql
    echo "<pre>";

    // xoa vat li file check-box vat li  tren may
    $ads_list_id  = []; // danh sach id tranh  loi sql 
    // ket noi csdl
    $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);
    foreach ($checkbox_canXoa as $key => $id) {
        // echo "<br> ".$key;
        // echo "<br>".$values;
        $ads_list_id[] = (int)$id; // ép kiểu về số nguyên

    }
    $id_string  = implode(",", $ads_list_id); // chuyen id ve chuoi "1,4,6,7"


    // lay ten file can xoa theo id
    $sql = "SELECT file_name FROM files WHERE id IN ($id_string)";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $file_path = "upload/" . $row['file_name'];

        // Kiểm tra xem file có tồn tại không trước khi xóa
        if (file_exists($file_path)) {
            unlink($file_path); // Lệnh xóa file vật lý

        }
    }

    // xoa trong csdl
    $sql_delete_csdl = "DELETE FROM files WHERE id IN ($id_string)";
    $kq = $conn->query($sql_delete_csdl);

    header("location:indexUser.php");
}

// xoa all file upload +csdl
if (isset($_POST['removeALL_Filecheckbox_btn'])) {
    $allFileUpload = glob("upload/*"); // lay tat ca file trong thu muc upload
    foreach ($allFileUpload as $file) {
        unlink($file);
    }
    // delete csdl
    $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);
    $sql = "DELETE FROM `files`";
    $result = $conn->query($sql);

    //dieu huong ve trang index
    header("location:indexUser.php");
}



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