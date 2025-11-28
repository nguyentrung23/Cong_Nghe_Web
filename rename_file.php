<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>rename_file</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/indexUser.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
    body {
        width: 60%;
        display: flex;
        /* bật flexbox */
        justify-content: center;
        /* căn giữa theo chiều ngang */
        align-items: center;
        /* căn giữa theo chiều dọc */
        /* bỏ khoảng trống mặc định */
    }
    </style>
</head>

<body>
    <?php

    // echo "<br> doi ten file<br>";

    if (isset($_GET['rename_id'])) {
        $rename_id = $_GET['rename_id'];

        // b1 ket noi csdl
        //b2 //lay tenfile theo id
        //b3 thuc hien truy van -+ doi ten file
        //b4 cap nhap lai trang indexUser.php

        $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);

        $sql = "SELECT `file_name` FROM `files` WHERE id='$rename_id'";

        $result = $conn->query($sql);
        // echo "<pre>";
        $row = $result->fetch_assoc();
    }
    // print_r($row);
    ?>

    <form method="get">
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text" id="basic-addon1">Ten file cu </span>
            </div>
            <input type="hidden" name="rename_id" value="<?php echo $rename_id; ?>">
            <input type="text" name="doiten_input" class="form-control"
                placeholder="<?php print_r($row['file_name']); ?>" aria-label="Username"
                aria-describedby="basic-addon1">
            <button type="submit" name="rename" class="btn btn-success">Đổi tên </button>
        </div>
    </form>

    <?php

    if (isset($_GET['doiten_input'])  && isset($_GET['rename']) && isset($_GET['rename_id'])) {

        $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);
        $sql = "SELECT `file_name` FROM `files` WHERE id='$rename_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        //du lieu cu , moi do user nhap 
        $oldName = $row['file_name'];
        $newName = $_GET['doiten_input'];
        $rename_id = $_GET['rename_id'];
        //lay phan duoi file
        $ext = explode('.', $oldName);
        $ext = end($ext);

        //duong dan moi trong thu muc upload
        $oldPath = "upload/" . $oldName; // ten duong dan cu
        $newPath = "upload/" . $newName . "." . $ext; // ten duong dan moi

        if (rename($oldPath, $newPath)) {
            // Cập nhật lại DB
            $sql_update = "UPDATE files SET file_name='" . $newName . "." . $ext . "' WHERE id='$rename_id'";
            $conn->query($sql_update);
            echo "Đổi tên thành công!";
            header("location:indexUser.php");
        }
    }

    ?>


</body>

</html>