<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(!empty($_POST["num"]) && !empty($_POST["address"]) && !empty($_POST["rol"]) && !empty($_POST["time"]) && !empty($_POST["uname"]) && strlen($_POST["num"]) == 10){
        $add = $_POST["address"];
        $num = $_POST["num"];
        $role = $_POST["rol"];
        $time = $_POST["time"];
        $org_name = $_POST["uname"];

        $conn = new mysqli("localhost", "root", "", "jobs");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        else{
            $check = "SELECT * FROM job_Vaccancy WHERE Number = '$num' OR Name = '$org_name'";
            $result = $conn->query($check);

            if($result->num_rows > 0){
                echo "<script>alert('You already registered!'); window.location.href = 'home.html'</script>";
            }
            else{
                $sql = "INSERT INTO job_Vaccancy(Name, Role, Timing, Number, Address) VALUES('$org_name', '$role', '$time', '$num', '$add')";
                $conn->query("DELETE FROM job_vaccancy WHERE created_at < NOW() - INTERVAL 1 MONTH");
                if($conn->query($sql) === TRUE){
                    echo "<script>alert('Job was Registered'); window.location.href = 'home.html'</script>";
                }
                else{
                    echo "<script>alert('Retry')</script>";
                }
            }
        }
    }
    else{
        echo "<script>alert('Please Enter Your details properly')</script>";
    }
}
?>
