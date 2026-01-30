<?php
session_start();

if (!isset($_SESSION['stt'])) {
    $_SESSION['stt'] = 1;
}

if (!isset($_SESSION['ds'])) {
    $_SESSION['ds'] = [];
}

$hocVanArr = ["Dưới 12", "TN12", "ĐH", "SĐH"];

if (isset($_POST['them'])) {
    $hoten = trim($_POST['hoten']);
    $ngaysinh = $_POST['ngaysinh'] ?? "";
    $gioitinh = $_POST['gt'] ?? "Nam";
    $hocvan = $hocVanArr[$_POST['hocvan']];

    if ($hoten === "" || $ngaysinh === "") {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!')</script>";
    } else {
        $date = date("d/m/Y", strtotime($ngaysinh));

        $_SESSION['ds'][] = [
            "stt" => $_SESSION['stt']++,
            "hoten" => $hoten,
            "ngaysinh" => $date,
            "gioitinh" => $gioitinh,
            "hocvan" => $hocvan
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        .form-box {
            border: 2px solid #000;
            padding: 15px;
            width: 600px;
            margin: 0 auto 20px auto;
        }

        .form-box div {
            margin-bottom: 12px;
        }

        label {
            display: inline-block;
            width: 180px;
        }

        button {
            padding: 6px 18px;
            margin-right: 10px;
        }

        .ticks {
            display: flex;
            justify-content: space-between;
            width: 300px;
            margin-left: 185px;
            font-size: 14px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>QUẢN LÝ SINH VIÊN</h2>

    <form method="post">
        <div class="form-box">

            <div>
                <label>Họ và tên:</label>
                <input type="text" name="hoten">
            </div>

            <div>
                <label>Ngày tháng năm sinh:</label>
                <input type="date" name="ngaysinh">
            </div>

            <div>
                <label>Giới tính:</label>
                <input type="radio" name="gt" value="Nam" checked> Nam
                <input type="radio" name="gt" value="Nữ"> Nữ
            </div>

            <div>
                <label>Học vấn:</label>
                <input type="range" name="hocvan" min="0" max="3" value="0" style="width:300px">
                <div class="ticks">
                    <span>Dưới 12</span>
                    <span>TN12</span>
                    <span>ĐH</span>
                    <span>SĐH</span>
                </div>
            </div>

            <button type="submit" name="them">Thêm</button>
            <button type="reset">Xóa</button>

        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Họ tên</th>
                <th>Ngày sinh</th>
                <th>Giới tính</th>
                <th>Học vấn</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['ds'] as $row): ?>
                <tr style="<?= $row['gioitinh'] === 'Nữ' ? 'background:#f8c8dc' : '' ?>">
                    <td><?= $row['stt'] ?></td>
                    <td><?= $row['hoten'] ?></td>
                    <td><?= $row['ngaysinh'] ?></td>
                    <td><?= $row['gioitinh'] ?></td>
                    <td><?= $row['hocvan'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>