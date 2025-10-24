<?php 
 $conn = new mysqli("localhost","root","","contacts");
 if($conn->connect_error){
    die("connection failed".$conn->connect_error);
 }
error_reporting(E_ALL);
ini_set('display_errors', 1);

 if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);


      if (!empty($name) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "✅ پیام شما با موفقیت ارسال شد.";
            echo "<br><a href='index.php'>بازگشت</a>";
        } else {
            echo "❌ خطا در ارسال: " . $stmt->error;
        }
    } else {
        echo "⚠️ لطفا همه فیلدها را پر کنید.";
    }
}

?>