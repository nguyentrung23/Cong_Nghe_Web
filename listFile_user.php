<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="css/indexUser.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <?php
// echo "xử lí hiển thị file từ csdl ra cho người dùng";

$conn = new mysqli("localhost","root","","quanlifile",3308 );

$sql ="SELECT * FROM files ORDER BY id DESC"; // hien thi theo id giam dan - anh moi hien thi dau tien

$result = $conn->query($sql);
// echo "<pre>";
// print_r($result);

while($row = $result->fetch_assoc()){
    // print_r($row);
    // echo "<br>";
    $row["file_size"]= round($row["file_size"]/1024/1024, 2); 
     echo ' 
                <div class="list-group-item d-flex align-items-center bg-dark text-light" style="padding: 8px 7px; border-radius: 8px;">
               
                        <input name="checkbox[]" class="form-check-input me-3" type="checkbox" value="'.$row['file_name'].'" id="filecheck_1">
    
                         <label for="filecheck_1" class="d-flex align-items-center flex-grow-1 me-3" style="cursor: pointer;">

                         <img src="upload/'.$row['file_name'].'" class="file-type-icon me-3"style="width: 24px; height: 24px; object-fit: cover; border-radius: 4px;">
                   
                    <div class="file-info">
                             <div class="fw-bold ">'.$row['file_name'].'</div>
                            <small class="text-muted"> '.$row["file_size"].' MB - Tải lên lúc '.$row['upload_at'].'</small>
                    </div>
                        </label>

                <div class="file-actions flex-shrink-0">
                    <a href="#" class="btn btn-link text-light p-1" title="Đổi tên">
                        <i class="bi bi-pencil-fill fs-5"></i>
                    </a>
                    <a href="#" target="_blank" class="btn btn-link text-body-secondary p-1 text-light" title="Xem">
                        <i class="bi bi-eye-fill fs-5"></i>
                    </a>
                    <a href="#" class="btn btn-link text-body-secondary p-1 text-light" title="Tải xuống">
                        <i class="bi bi-download fs-5"></i>
                    </a>
                    <a href="#" class="btn btn-link text-danger p-1 text-light" title="Xóa">
                        <i class="bi bi-trash-fill fs-5"></i>
                    </a>
                </div>
            </div>
                ';
}


?>
</body>
</html>