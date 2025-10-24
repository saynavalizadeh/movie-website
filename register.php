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
    <form action="register.php" method="post" enctype="multipart/form-data">
        <h2>register here </h2>
        <input id="name" name="name" type="text" placeholder="ali"> <br>
        <label for="name"> enter your name</label><br>
        <input id="username" name="username" type="text" placeholder="aliz"><br> 
        <label for="username">enter your username  </label><br>
       <input id="password" name="password" type="password" placeholder="123">
       <label for="password">enter your password </label><br>
       <input id="avatar" name="avatar" type="file" accept="image/*">
       <label for="avatar">choose your avatar</label><br>
       <input type="submit" value="submit">
    </form>
       <a href="login.php">already have an account.</a>
       <a href="index.php">back to main page</a>
    </div>
     
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost","root","","user_system");
    if ($conn->connect_error){
        die("failed to connect".$conn->connect_error);
    }
    // else {
    //     echo"connected";
    // }
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $avatarFileName = null;

if (!empty($_FILES['avatar']['tmp_name'])) {
    $avatarFileName = uniqid('avatar_') . '.' . pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['avatar']['tmp_name'], "uploads/$avatarFileName");
}
 
    if (empty($username) || empty($password) || empty($name)){
        echo"همه قسمت ها پر بشه";
    }else{
         $hashedPassword = password_hash($password, PASSWORD_DEFAULT);


    $stmt = $conn->prepare("INSERT INTO users(name,username,password,avatar) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$name,$username,$hashedPassword,$avatarFileName);

    if($stmt->execute()){
        // echo"ثبت نام با موفقیت انجام شد";
        header('location: login.php');
    }else{
        echo"خطا.$stmt->error";
    }
    $stmt->close();
    }
    $conn->close();
}
    ?>
</body>
</html>