<?php
include 'db_connect.php';

// Initialize employee variables
$id_no = $full_name = $payroll_number = $date_of_birth = $gender = $home_county = $job_group = "";
$education_level = $specialization = $level_id = "";

// SEARCH employee
if (isset($_POST['search'])) {
    $id_no = trim($_POST['id_no']);
    if (!empty($id_no)) {
        $sql = "SELECT * FROM employees WHERE id_no = '$id_no'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $full_name = $row['full_name'];
            $payroll_number = $row['payroll_number'];
            $date_of_birth = $row['date_of_birth'];
            $gender = $row['gender'];
            $home_county = $row['home_county'];
            $job_group = $row['job_group'];
            echo "<script>alert('Record found and loaded successfully!');</script>";
        } else {
            echo "<script>alert('No record found for ID: $id_no');</script>";
        }
    } else {
        echo "<script>alert('Please enter an ID Number to search.');</script>";
    }
}

// SAVE employee
if (isset($_POST['save'])) {
    $id_no = trim($_POST['id_no']);
    $full_name = trim($_POST['full_name']);
    $payroll_number = trim($_POST['payroll_number']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $home_county = trim($_POST['home_county']);
    $job_group = trim($_POST['job_group']);

    $errors = [];
    if (strlen($id_no) < 8) $errors[] = "ID Number must be at least 8 digits long.";
    if (!empty($date_of_birth)) {
        $dob = new DateTime($date_of_birth);
        $today = new DateTime();
        $age = $today->diff($dob)->y;
        if ($age < 18 || $age > 65) $errors[] = "Age must be between 18 and 65 years.";
    } else $errors[] = "Date of Birth is required.";

    if (count($errors) > 0) {
        foreach ($errors as $e) echo "<script>alert('$e');</script>";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM employees WHERE id_no='$id_no'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Record already exists for this ID.');</script>";
        } else {
            $insert = "INSERT INTO employees (id_no, full_name, payroll_number, date_of_birth, gender, home_county, job_group)
                       VALUES ('$id_no','$full_name','$payroll_number','$date_of_birth','$gender','$home_county','$job_group')";
            if (mysqli_query($conn, $insert)) {
                echo "<script>alert('Employee added successfully!');</script>";
            } else {
                echo "<script>alert('Error saving data.');</script>";
            }
        }
    }
}

// SAVE EDUCATION DETAILS
if (isset($_POST['save_education'])) {
    $id_no = trim($_POST['id_no']);
    $education_level = $_POST['education_level'];
    $specialization = $_POST['specialization'];
    $level_id = $_POST['level_id'];

    if (strlen($id_no) < 8) {
        echo "<script>alert('Enter valid ID before saving education details.');</script>";
    } else {
        // Create education table if not exists
        $createEdu = "CREATE TABLE IF NOT EXISTS education_details (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_no INT,
            education_level VARCHAR(50),
            level_id VARCHAR(10),
            specialization VARCHAR(100)
        )";
        mysqli_query($conn, $createEdu);

        // Insert record
        $insertEdu = "INSERT INTO education_details (id_no, education_level, level_id, specialization)
                      VALUES ('$id_no', '$education_level', '$level_id', '$specialization')";
        if (mysqli_query($conn, $insertEdu)) {
            echo "<script>alert('Education details saved successfully!');</script>";
        } else {
            echo "<script>alert('Error saving education details.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee and Education Form</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            padding-top: 40px;
        }

        .container {
            background: white;
            width: 450px;
            padding: 30px 40px;
            margin-bottom: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
            color: #555;
        }

        input[type="text"], input[type="date"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        .button-row {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        input[type="submit"] {
            width: 48%;
            padding: 12px;
            font-size: 15px;
            border-radius: 8px;
            border: none;
            color: white;
            cursor: pointer;
        }

        .search-btn { background-color: #007BFF; }
        .save-btn { background-color: #28a745; }
        .search-btn:hover { background-color: #0056b3; }
        .save-btn:hover { background-color: #1e7e34; }
    </style>

    <script>
        // Run validation only on SAVE, not SEARCH
        function validateForm(actionType) {
            if (actionType === 'search') return true; // skip validation

            const idNo = document.getElementById("id_no").value.trim();
            const dob = document.getElementById("date_of_birth").value;

            if (idNo.length < 8) {
                alert("ID Number must be at least 8 digits long.");
                return false;
            }

            if (dob) {
                const birthDate = new Date(dob);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
                if (age < 18 || age > 65) {
                    alert("Age must be between 18 and 65 years.");
                    return false;
                }
            } else {
                alert("Please enter Date of Birth.");
                return false;
            }
            return true;
        }

        // Education logic
        function toggleSpecialization() {
            const education = document.getElementById("education_level").value;
            const specialization = document.getElementById("specialization");
            const levelId = document.getElementById("level_id");

            if (education === "Primary" || education === "Secondary") {
                specialization.disabled = true;
                specialization.value = "";
            } else {
                specialization.disabled = false;
            }

            const levelCodes = {
                "Primary": "001",
                "Secondary": "002",
                "Diploma": "003",
                "Degree": "004",
                "Masters": "005",
                "PhD": "006"
            };
            levelId.value = levelCodes[education] || "";
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Employee Information Form</h2>
        <form method="POST" action="">
            <label>ID Number:</label>
            <input type="text" name="id_no" id="id_no" value="<?php echo htmlspecialchars($id_no); ?>" required>

            <label>Full Name:</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>">

            <label>Payroll Number:</label>
            <input type="text" name="payroll_number" value="<?php echo htmlspecialchars($payroll_number); ?>">

            <label>Date of Birth:</label>
            <input type="date" name="date_of_birth" id="date_of_birth" value="<?php echo htmlspecialchars($date_of_birth); ?>">

            <label>Gender:</label>
            <select name="gender">
                <option value="">Select</option>
                <option value="Male" <?php if ($gender == "Male") echo "selected"; ?>>Male</option>
                <option value="Female" <?php if ($gender == "Female") echo "selected"; ?>>Female</option>
            </select>

            <label>Home County:</label>
            <input type="text" name="home_county" value="<?php echo htmlspecialchars($home_county); ?>">

            <label>Job Group:</label>
            <input type="text" name="job_group" value="<?php echo htmlspecialchars($job_group); ?>">

            <div class="button-row">
                <input type="submit" name="search" value="Search" class="search-btn" onclick="return validateForm('search')">
                <input type="submit" name="save" value="Save" class="save-btn" onclick="return validateForm('save')">
            </div>
        </form>
    </div>
</body>
</html>
