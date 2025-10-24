<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <form action="login.php" method="post">
         <h2>login</h2>
        <input id="username" name="username" type="text" placeholder="aliz"><br>
        <label for="username"> enter your name </label><br>
        <input type="password" name="password" id="password" placeholder="123"><br>
        <label for="password"> enter your password </label><br>
        <input type="submit">
       </form>
       <a  href="register.php">don't have an account?</a>
       <a href="index.php">back to main page</a>
    </div> 
    <?php
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $conn = new mysqli('localhost','root','','user_system');
    if($conn->connect_error){
        die('failed to connect'.$conn->connect_error);
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'همه فیلد هارو پر کنید';
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 1){
            $stmt->bind_result($id, $hashedPassword);
            $stmt->fetch();

              if (password_verify($password, $hashedPassword)) {
             $_SESSION['user_id'] = $id;
             $_SESSION['username'] = $username;
        
                header('location: index.php');
                exit();
            }else{
                $error = "رمز عبور اشتباه است";
            }
        }else{
            $error = "نام کاربری اشتباه است";
        }
        $stmt->close();
    }
    $conn->close();
    
    if (!empty($error)) {
        echo "<p style='color:red;'>$error</p>";
    }
}

    ?>
</body>
</html>