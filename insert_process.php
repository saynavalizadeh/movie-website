<?php
include "db.php";

// نمایش خطاها
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ------------------ درج خبر ------------------
if (isset($_POST['insert_news'])) {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? '';

    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid('news_') . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $sql = "INSERT INTO news (title, content, category, image, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    $stmt = $connect->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $title, $content, $category, $imageName);
        if ($stmt->execute()) {
            header("Location: insert.php?msg=news_ok");
            exit;
        } else {
            echo "❌ خطا در درج خبر: " . $stmt->error;
        }
    } else {
        echo "❌ SQL Error: " . $connect->error;
    }
}

// ------------------ درج سریال ------------------
if (isset($_POST['insert_series'])) {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';

    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid('series_') . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $sql = "INSERT INTO top_series (title, description, image, created_at) 
            VALUES (?, ?, ?, NOW())";
    $stmt = $connect->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sss", $title, $description, $imageName);
        if ($stmt->execute()) {
            header("Location: insert.php?msg=series_ok");
            exit;
        } else {
            echo "❌ خطا در درج سریال: " . $stmt->error;
        }
    } else {
        echo "❌ SQL Error: " . $connect->error;
    }
}
?>
