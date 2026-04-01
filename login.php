<?php
session_start();
require 'function.php';

if(isset($_POST['login'])){
    $username=$_POST["username"];
    $password=$_POST["password"];

    $result=mysqli_query($conn, "SELECT *FROM users WHERE username ='$username'");
    if (mysqli_num_rows($result)===1){
        $row=mysqli_fetch_assoc ($result);
        if (password_verify($password, $row["password"])){
            $_SESSION["login"]=true;
            header("Location:index.php");
            exit;
        }
    }
    $error=true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="Icon" type="image/png"  href="img/n-removebg-preview.png">
    <style>
        /* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Arial', sans-serif;
}

/* Layout utama */
body {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: #2196f3; /* biru cerah */
}

/* Card Form Login */
form {
  background: #fff;
  padding: 40px 30px;
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  width: 320px;
  text-align: center;
}

/* Judul Login */
h1 {
  text-align: center;
  color: #fff;
  font-size: 32px;
  position: absolute;
  top: 30px;
}

/* Input Box */
form input[type="text"],
form input[type="password"] {
  width: 100%;
  padding: 12px 15px;
  margin: 10px 0;
  border-radius: 25px;
  border: 1px solid #ccc;
  outline: none;
  font-size: 14px;
}

/* Tombol Submit */
form button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 25px;
  background: linear-gradient(90deg, #4CAF50, #66bb6a); /* hijau gradasi */
  color: white;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 10px;
  transition: 0.3s;
}

form button:hover {
  background: linear-gradient(90deg, #43a047, #4CAF50);
}
/* Tombol Back */
.btn-back {
  display: block;
  text-align: center;
  margin-top: 10px;
  padding: 12px;
  border-radius: 25px;
  background: #f1f1f1;
  color: #333;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.btn-back:hover {
  background: #ddd;
}


/* Label & List */
ul {
  list-style: none;
}

li {
  margin-bottom: 15px;
  text-align: left;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #333;
}

/* Error Message */
p {
  color: red;
  font-size: 14px;
  margin-bottom: 10px;
  text-align: center;
}

    </style>
</head>
<body>
    <?php if (isset($error)): ?>
    <p style="color red;">Username Password salah!</p>
    <?php endif;?>

    <form action=""method="post">
        <ul>
            <li>
                <label>Username</label>
                <input type="text" name="username" required>
            </li>
            <li>
                <label>Password</label>
                <input type="text" name="password" required>
            </li>
            <li>
                <button type="submit" name="login">Login</button>
            </li>
            <li>
                <a href="website.php" class="btn-back">Back</a>
            </li>
        </ul>
    </form>
</body>
</html>