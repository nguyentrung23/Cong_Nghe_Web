<?php
// dowload file theo id 
if (isset($_GET['dowload_id'])) {
    echo $dowload_id = $_GET['dowload_id'];
    // truy van csdl lay file theo id 
    $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);
    $sql = "SELECT `file_name`, `file_size` FROM `files` WHERE id='$dowload_id'";

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    echo "<pre>";
    print_r($row);
    if ($row) {
        $file_path = "upload/" . $row['file_name']; //upload/anh1.jpg
        // Kiểm tra xem file 'uploads/tailieu.pdf' có thực sự nằm trên ổ cứng không.
        // (Vì có thể trong Database vẫn còn tên, nhưng ai đó đã lỡ tay xóa file trong folder uploads rồi)
        if (file_exists($file_path)) {
            //nếu tồn tại file vật lí -> Xóa bộ đệm ,xóa bất kỳ dữ liệu thừa nào (khoảng trắng, lỗi warning...)
            if (ob_get_level()) {
                ob_end_clean();
            }
        }
        // 4. Thiết lập header tải xuống
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');

        // QUAN TRỌNG: 'filename' ở đây là tên file người dùng sẽ thấy khi tải về.
        // attachment: Bắt buộc trình duyệt tải về máy thay vì mở xem ngay trên web.    
        header('Content-Disposition: attachment; filename="' . $row['file_name'] . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . $row['file_size']);
        // 5. Đọc file
        readfile($file_path);
        exit;
    } else {
        echo "Lỗi: File vật lý không tồn tại trên máy chủ.";
    }
}