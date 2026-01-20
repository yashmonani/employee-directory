<?php
/**
 * Employee Directory Application
 * A cloud-native application that stores structured employee data in RDS (MySQL)
 * and offloads static assets (profile images) to S3 for cost optimization.
 * Author: [Yashraj Monani]
 * Stack: PHP 8.1, AWS SDK, MySQL
 */
require 'db-config.php';
require 'vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

// CONFIG
$bucketName = 'BUCKET_NAME'; 
$region = '_REGION'; 

// HANDLE FORM SUBMISSION
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $dept = $_POST['dept'];
    $salary = $_POST['salary'];
    
    $file_name = basename($_FILES["photo"]["name"]);
    $target_file_path = "uploads/" . $file_name;
    
    $s3 = new S3Client([
        'version' => 'latest',
        'region'  => $region
    ]);

    try {
        $result = $s3->putObject([
            'Bucket' => $bucketName,
            'Key'    => $target_file_path,
            'SourceFile' => $_FILES["photo"]["tmp_name"]
        ]);
        $s3_url = $result['ObjectURL'];

        $sql = "INSERT INTO employees (name, dept, salary, image_url) VALUES ('$name', '$dept', '$salary', '$s3_url')";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>✅ Employee Added Successfully!</div>";
        } else {
            $message = "<div class='alert error'>❌ Database Error: " . $conn->error . "</div>";
        }
    } catch (AwsException $e) {
        $message = "<div class='alert error'>❌ S3 Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Employee Directory</title>
    <style>
	body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }

        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; margin-bottom: 20px; }
        
        h2 { text-align: center; color: #333; margin-top: 0; }
        
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        
        input[type="submit"] { width: 100%; background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; transition: background 0.3s; }
        input[type="submit"]:hover { background-color: #0056b3; }

        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .toggle-btn { background-color: #28a745; margin-bottom: 20px; width: 100%; max-width: 500px; }
        .toggle-btn:hover { background-color: #218838; }
        
        #employeeList { display: none; width: 100%; max-width: 800px; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        
        .card { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; display: flex; flex-direction: column; align-items: center; }
        .card img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 3px solid #007bff; }
        .card h3 { margin: 5px 0; font-size: 18px; color: #333; }
        .card p { margin: 3px 0; color: #666; font-size: 14px; }
        .salary { font-weight: bold; color: #28a745; }
    </style>
    
    <script>
        function toggleList() {
            var list = document.getElementById("employeeList");
            var btn = document.getElementById("toggleBtn");
            if (list.style.display === "grid") {
                list.style.display = "none";
                btn.value = "📂 Show Employee Directory";
            } else {
                list.style.display = "grid";
                btn.value = "📂 Hide Employee Directory";
            }
        }
    </script>
</head>
<body>

    <div class="container">
        <h2>🚀 Add New Employee</h2>
        <?= $message ?>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="dept" placeholder="Department (e.g., DevOps)" required>
            <input type="number" name="salary" placeholder="Salary ($)" required>
            <label style="display:block; margin-top:10px; color:#666;">Profile Photo:</label>
            <input type="file" name="photo" required>
            <input type="submit" value="Upload & Save">
        </form>
    </div>

    <input type="button" id="toggleBtn" class="toggle-btn" value="📂 Show Employee Directory" onclick="toggleList()" style="padding: 12px; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">

    <div id="employeeList">
        <?php
        $sql = "SELECT * FROM employees ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='card'>";
                echo "<img src='" . $row["image_url"] . "' alt='Employee Photo'>";
                echo "<h3>" . $row["name"] . "</h3>";
                echo "<p>Dept: " . $row["dept"] . "</p>";
                echo "<p class='salary'>Salary: $" . number_format($row["salary"]) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; width:100%; color:#666;'>No employees found.</p>";
        }
        $conn->close();
        ?>
    </div>

</body>
</html>
