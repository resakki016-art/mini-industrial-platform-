<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
  header("Location: Login.html");
  exit();
}

$arr = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (!empty($_POST["District"])) {
    $district = $_POST["District"];

    $conn = new mysqli("localhost", "root", "", "jobs");

    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT DISTINCT Name, Role, Number, Timing, Address 
            FROM job_vaccancy 
            WHERE Address LIKE '%$district%'";
    $result = $conn->query($sql);

    if ($result->num_rows <= 0) {
      echo "<script>alert('Data Not Found'); window.location.href = 'jobseekers.html';</script>";
      exit();
    } else {
      while ($row = $result->fetch_assoc()) {
        $arr[] = array($row["Name"], $row["Role"], $row["Number"], $row["Timing"], $row["Address"]);
      }
    }

    $conn->close();
  } else {
    echo "<script>alert('Enter Properly'); window.location.href = 'jobseekers.html';</script>";
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Job Details</title>
  <style>
    body {
      margin: 0;
      font-family: 'Times New Roman', Times, serif;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      min-height: 100vh;
      color: aliceblue;
    }

    header {
      background: rgba(0, 4, 32, 0.856);
      width: 100%;
      height: 120px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }

    header h1 {
      color: aliceblue;
      font-size: 2em;
      margin: 0;
    }

    header button {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background-color: aliceblue;
      color: rgba(0, 4, 32, 0.856);
      border-radius: 9px;
      padding: 10px 20px;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.2s ease;
    }

    header button:hover {
      transform: translateY(-50%) scale(1.05);
    }

    #jobs-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 30px;
      max-width: 1200px;
      margin: 0 auto;
      box-sizing: border-box;
    }

    .job-box {
      background: rgba(0, 4, 32, 0.856);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.5);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .job-box:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 20px 50px rgba(0,0,0,0.7), 0 0 15px rgba(255, 221, 87, 0.6);
      border: 1px solid rgba(255, 221, 87, 0.6);
    }

    .job-box h3 {
      margin-top: 0;
      text-align: center;
    }

    .job-box hr {
      border-color: aliceblue;
      margin: 12px 0;
    }

    .job-box p {
      margin: 6px 0;
    }

    .job-box button {
      margin-top: 15px;
      padding: 10px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #ffdd57, #ff8c42);
      color: #111;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .job-box button:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(255, 221, 87, 0.7);
    }
  </style>
</head>
<body>

  <header>
    <h1>JOB DETAILS</h1>
    <button onclick="window.location.href='jobseekers.html';">HOME</button>
  </header>

  <div id="jobs-container"></div>

  <script>
    let details = <?php echo json_encode($arr); ?>;
    const container = document.getElementById("jobs-container");

    if(details.length > 0){
      details.forEach(job => {
        const box = document.createElement("div");
        box.classList.add("job-box");

        box.innerHTML = `
          <h3>Job Details</h3>
          <hr>
          <p><b>Name:</b> ${job[0]}</p>
          <p><b>Role:</b> ${job[1]}</p>
          <p><b>Number:</b> ${job[2]}</p>
          <p><b>Timing:</b> ${job[3]}</p>
          <p><b>Address:</b> ${job[4]}</p>
          <button onclick="alert('Contact: ${job[2]}')">CONTACT</button>
        `;

        container.appendChild(box);
      });
    }
  </script>

</body>
</html>
