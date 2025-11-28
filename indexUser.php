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

<body data-bs-theme="dark">

    <div class="d-flex main-layout">

        <div class="sidebar">
            <div class="dropdown">
                <button class="new-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="icon">[+]</span> Thêm Mới
                </button>

                <ul class="dropdown-menu dropdown-menu-dark">
                    <li>
                        <a class="dropdown-item" href="">
                            <div class="item-content">
                                <i class="bi bi-folder-plus"></i>
                                <span>Thư mục mới</span>
                            </div>
                            <span class="shortcut">Alt+C sau đó là F</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#" id="show-upload-ui-btn">
                            <div class="item-content">
                                <i class="bi bi-file-earmark-arrow-up"></i>
                                <span>Tải tệp lên</span>
                            </div>
                            <span class="shortcut">Alt+C sau đó là U</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <div class="item-content">
                                <i class="bi bi-folder-arrow-up"></i>
                                <span>Tải thư mục lên</span>
                            </div>
                            <span class="shortcut">Alt+C sau đó là I</span>
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider" style="border-color: #444;">
                    </li>

                </ul>
            </div>

            <nav>
                <ul>
                    <li>
                        <a href="listFile_user.php">
                            <span class="icon">[🏠]</span> Trang chủ
                        </a>
                    </li>
                    <li>
                        <a href="#" class="active">
                            <span class="icon">[►]</span> Drive của tôi
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <span class="icon">[👥]</span> Được chia sẻ với tôi
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <span class="icon">[🗑️]</span> Thùng rác
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="icon">[👥]</span>nguyen ngoc trung
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="icon">[]</span>dang xuat
                        </a>
                    </li>
                </ul>
            </nav>

        </div>


        <div class="main-content p-4">


            <div class="d-flex justify-content-between align-items-center mb-3">

                <div id="upload-container" class="mb-3 flex-grow-1">
                    <!-- hien thi file sau khi upload -->
                    <?php
                    if (isset($_POST['submit'])) {
                        if (isset($_FILES['inputFile'])) {
                            //xu li file
                            $file = $_FILES['inputFile'];
                            // echo '<pre>';
                            // print_r( $file );
                            $file_name = $file['name'];
                            $file_tmp = $file['tmp_name'];
                            $file_size = $file['size'];

                            $file_name_explode = explode('.', $file_name);
                            $ext = end($file_name_explode);

                            //kiem tra trung ten file hay ko -tien hanh doi ten file
                            $dem = 1;
                            while (file_exists("upload/" . $file_name)) {
                                $file_name = $file_name_explode[0] . "_copy" . $dem . "." . $ext;
                                $dem++;
                            }

                            if (!empty($file_name)) {
                                // thực hiện upload file 
                                $upload = move_uploaded_file($file_tmp, "upload/" . $file_name);

                                // thêm vào csdl 
                                $conn  = new mysqli("localhost", "root", "", "quanlifile", 3308);
                                $sql = "INSERT INTO `files`( `file_name`, `file_size`, `upload_by_user_id`, `title`, `file_path_on_sever`) 
                        VALUES ('$file_name','$file_size','','',' $file_tmp')";

                                $result = $conn->query($sql);
                                // if( $result){
                                //   header("location:thongbao.php");
                                // }else{
                                //     echo "<br> lỗi thêm bản ghi vào csdl";
                                // }
                                if ($upload) {
                                    // echo "<h2> upload thành công!</h2>";
                                    echo '
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-check-circle-fill me-2"></i>
                                            <div>
                                                Upload thành công!
                                            </div>
                                        </div>

                                        <button type="button" 
                                                class="btn-close btn-close-white my-custom-close-btn" 
                                                data-bs-dismiss="alert" 
                                                aria-label="Close"></button>
                                    </div>
                                    ';
                                }
                                if ($_FILES['inputFile']['error'] == 4) {
                                    //   echo"<h2>Bạn để trống file upload! , Vui lòng chọn lại file</h2> ";
                                    echo '
                                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <div>
                                        Bạn để trống file upload! Vui lòng chọn lại file.
                                    </div>
                                    <button type="button" class="btn-close btn-close-white my-custom-close-btn" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                         ';
                                }
                            }
                        }
                    }
                    ?>
                </div>

            </div>
            <!-- start chuc nang tim kiem ten file -->
            <form action="" method="get">
                <div class="input-group">
                    <input class="form-control border-secondary py-2" id="search" name="search"
                        placeholder="Tìm kiếm tên file" type="search">

                    <input type="submit" name="submit_search_file" value="Tìm kiếm" class="btn btn-outline-success">
                </div>
            </form>
            <!-- end-chuc nang tim kiem ten file -->


            <!-- form hien thi danh sach file -->
            <form method="post" action="delete_file_upload.php">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Danh sách file của tôi</h2>
                    <div class="btn-group ms-auto" role="group">


                        <button type="submit" name="removeFilecheckbox_btn" class="btn btn-outline-secondary btn-sm"
                            onclick="return confirm('Bạn có chắc muốn xóa các file đã chọn?')">
                            <i class="bi bi-trash-fill me-1"></i>
                            Xóa file đã chọn
                        </button>

                        <button type="submit" name="removeALL_Filecheckbox_btn" class="btn btn-danger btn-sm"
                            onclick="return confirm('CẢNH BÁO: Hành động này sẽ xóa TẤT CẢ file và không thể hoàn tác! Bạn có chắc chắn không?')">
                            <i class="bi bi-trash2-fill me-1"></i>
                            Xóa tất cả
                        </button>

                    </div>

                </div>
                <!-- end - form hien thi nut xoa file va xoa tat ca -->

                <!-- hien thi danh sach file -từ csdl  -->
                <?php
                $conn = new mysqli("localhost", "root", "", "quanlifile", 3308);

                $sql = "SELECT * FROM files ORDER BY id DESC"; // hien thi theo id giam dan - anh moi hien thi dau tien

                $result = $conn->query($sql);
                // echo "<pre>";
                // print_r($result);

                while ($row = $result->fetch_assoc()) {
                    // print_r($row);
                    // echo "<br>";
                    $row["file_size"] = round($row["file_size"] / 1024 / 1024, 2);

                    // xu li phan icon file
                    // Lấy phần mở rộng file
                    $ext = strtolower(pathinfo($row['file_name'], PATHINFO_EXTENSION));

                    // Xử lý icon/ảnh
                    $fileIcon = '';
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        // Nếu là ảnh thì hiển thị ảnh thật
                        $fileIcon = '<img src="upload/' . $row['file_name'] . '" 
                        class="file-type-icon me-3"
                        style="width: 24px; height: 24px; object-fit: cover; border-radius: 4px;">';
                    } elseif ($ext == 'pdf') {
                        $fileIcon = '<i class="bi bi-file-earmark-pdf text-danger fs-4 me-3"></i>';
                    } elseif (in_array($ext, ['doc', 'docx'])) {
                        $fileIcon = '<i class="bi bi-file-earmark-word text-primary fs-4 me-3"></i>';
                    } elseif (in_array($ext, ['xls', 'xlsx'])) {
                        $fileIcon = '<i class="bi bi-file-earmark-excel text-success fs-4 me-3"></i>';
                    } elseif (in_array($ext, ['ppt', 'pptx'])) {
                        $fileIcon = '<i class="bi bi-file-earmark-ppt text-warning fs-4 me-3"></i>';
                    } elseif ($ext == 'txt') {
                        $fileIcon = '<i class="bi bi-file-earmark-text fs-4 me-3"></i>';
                    } elseif (in_array($ext, ['zip', 'rar'])) {
                        $fileIcon = '<i class="bi bi-file-earmark-zip fs-4 me-3"></i>';
                    } else {
                        $fileIcon = '<i class="bi bi-file-earmark fs-4 me-3"></i>';
                        //  $fileIcon ="";
                    }

                    echo ' 
                <div class="list-group-item d-flex align-items-center bg-dark text-light" style="padding: 8px 7px; border-radius: 8px;">
               
                        <input name="checkbox[]" class="form-check-input me-3" type="checkbox" value="' . $row['id'] . '" id="filecheck_' . $row['id'] . '">
    
                         <label for="filecheck_' . $row['id'] . '" class="d-flex align-items-center flex-grow-1 me-3" style="cursor: pointer;">
                ' . $fileIcon . '
                   
                    <div class="file-info">
                             <div class="fw-bold ">' . $row['file_name'] . '</div>
                            <small class="text-muted"> ' . $row["file_size"] . ' MB - Tải lên lúc ' . $row['upload_at'] . '</small>
                    </div>
                        </label>

                <div class="file-actions flex-shrink-0">
                    <a href="rename_file.php?rename_id=' . $row["id"] . '" class="btn btn-link text-light p-1" title="Đổi tên">
                        <i class="bi bi-pencil-fill fs-5"></i>
                    </a>
                    <a href="#" target="" class="btn btn-link text-body-secondary p-1 text-light" title="Xem">
                        <i class="bi bi-eye-fill fs-5"></i>
                    </a>
                    <a href="dowload_file.php?dowload_id=' . $row["id"] . '" class="btn btn-link text-body-secondary p-1 text-light" title="Tải xuống">
                        <i class="bi bi-download fs-5"></i>
                    </a>
                    <a href="delete_file_upload.php?xoa_id=' . $row["id"] . ' class="btn btn-link text-danger p-1 text-light" title="Xóa">
                        <i class="bi bi-trash-fill fs-5"></i>
                    </a>
                </div>
            </div>
             ';
                }
                echo "<br>";

                include "pagination.php";

                ?>
            </form>
            <!-- end -->


            <div class=" action-bar d-flex justify-content-between align-items-center mb-3">
            </div>

            <div class="table-responsive">
                <table class="table table-dark-custom table-hover align-middle">
                </table>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Đợi cho tất cả nội dung trang được tải xong
    document.addEventListener('DOMContentLoaded', function() {

        // 1. Tìm các phần tử bằng ID
        const showUploadTrigger = document.getElementById('show-upload-ui-btn');
        const uploadContainer = document.getElementById('upload-container');

        // 2. Thêm sự kiện "click" cho link "Tải tệp lên"
        showUploadTrigger.addEventListener('click', function(event) {
            // Ngăn hành động mặc định của thẻ <a> (nhảy trang)
            event.preventDefault();

            // 3. Tạo đoạn HTML cho thẻ input (dùng class của Bootstrap)
            // Đây chính là đoạn HTML sẽ được chèn vào
            const inputHtml = `
            <div class="card p-3 w-100 ">
            <form method="post" enctype="multipart/form-data" >
                <label for="visibleFileInput" class="form-label">Chọn tệp để tải lên:</label>
                <input name="inputFile" class="form-control" type="file" id="visibleFileInput" required>
                <input type="submit" name="submit" value="Tải lên " style="padding:0 10px; margin-top:10px;">
            </form>
            </div>
        `;

            // 4. Chèn (vẽ) đoạn HTML này vào div container
            uploadContainer.innerHTML = inputHtml;
        });

    });
    </script>
</body>

</html>