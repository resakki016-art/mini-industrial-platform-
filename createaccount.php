<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["uname"]) && !empty($_POST["pword"])) {
        $uname = $_POST["uname"];
        $pword = $_POST["pword"];

        $hostname = "localhost";
        $username = "root";
        $password = "";
        $db_name = "new_accounts";
        $conn = new mysqli($hostname, $username, $password, database: $db_name);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        if ($pword === "JS") {
            $sql = "INSERT INTO accounts(email, password) VALUES('$uname', '$pword')";

            if ($conn->query("SELECT * FROM accounts WHERE email = '$uname' AND password = '$pword'")->num_rows > 0) {
                echo "<script>alert('Account Already Exits'); window.location.href = 'Login.html';</script>;
            } else if ($conn->query($sql) === TRUE) {
                $_SESSION["loggedin"] = true;
                $_SESSION["email"] = $username;
                header("Location: jobseekers.html");
                exit();
            } else {
                die("Error" . $conn->error);
            }
        } else {
            echo "<script>alert('Password Not Allowed'); window.location.href = 'CreateAccount.html';</script>";
        }
        $conn->close();
    } else {
        echo "<script>alert('Enter properly'); window.location.href = 'CreateAccount.html';</script>";
    }
}
?>