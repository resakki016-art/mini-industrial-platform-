<?php
  session_start();
  if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(!empty($_POST["uname"]) && !empty($_POST["pword"])){
      $username = $_POST["uname"];
      $password = $_POST["pword"];

      $conn = new mysqli("localhost", "root", "", "new_accounts");
      if($conn->connect_error){
        die("Connection failed");
      }
      $sql = "SELECT * FROM accounts WHERE email = '$username' AND password = '$password'";

      if($conn->query($sql)->num_rows > 0 && $password === "JS"){
        $_SESSION["loggedin"] = true;
        $_SESSION["email"] = $username;
        header("Location: jobseekers.html");
        exit();
      }
      else{
        echo "<script>window.location.href = 'Login.html'; alert('INCOREECT MAIL AND PASSWORD');</script>";
      }
      $conn->close();
    }
  }
?>