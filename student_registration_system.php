<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_registration_db";

// Create connection without database first
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_create_db) === TRUE) {
    // Database created or already exists
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($dbname);

// Create students table if it doesn't exist
$sql_create_table = "CREATE TABLE IF NOT EXISTS `students` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `reg_number` VARCHAR(50) NOT NULL,
    `firstname` VARCHAR(100) NOT NULL,
    `middlename` VARCHAR(100) DEFAULT NULL,
    `lastname` VARCHAR(100) NOT NULL,
    `gender` VARCHAR(20) NOT NULL,
    `date_of_birth` DATE NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `faculty` VARCHAR(100) NOT NULL,
    `programme` VARCHAR(100) NOT NULL,
    `address` TEXT,
    `registration_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_email` (`email`),
    UNIQUE KEY `unique_reg_number` (`reg_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql_create_table) === TRUE) {
    // Table created or already exists
} else {
    die("Error creating table: " . $conn->error);
}

// Handle form submission
$message = "";
$message_type = "";

if(isset($_POST['submit'])) {
    // Get form data
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $faculty = mysqli_real_escape_string($conn, $_POST['faculty']);
    $programme = mysqli_real_escape_string($conn, $_POST['programme']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Generate registration number
    $year = date('Y');
    $random_num = rand(100, 999);
    $reg_number = "ICT/" . $year . "/" . $random_num;
    
    // Check if email already exists
    $check_email = "SELECT email FROM students WHERE email = '$email'";
    $result = $conn->query($check_email);
    
    if($result->num_rows > 0) {
        $message = " Email already exists in the database!";
        $message_type = "error";
    } else {
        // Check if registration number already exists (to avoid duplicates)
        $check_reg = "SELECT reg_number FROM students WHERE reg_number = '$reg_number'";
        $reg_result = $conn->query($check_reg);
        
        if($reg_result->num_rows > 0) {
            // Generate new registration number if duplicate
            $reg_number = "ICT/" . $year . "/" . rand(100, 999);
        }
        
        // Insert data into database
        $sql = "INSERT INTO students (reg_number, firstname, middlename, lastname, gender, date_of_birth, email, phone, faculty, programme, address) 
                VALUES ('$reg_number', '$firstname', '$middlename', '$lastname', '$gender', '$dob', '$email', '$phone', '$faculty', '$programme', '$address')";
        
        if ($conn->query($sql) === TRUE) {
            $message = " Student registered successfully! Registration Number: " . $reg_number;
            $message_type = "success";
        } else {
            $message = " Error: " . $conn->error;
            $message_type = "error";
        }
    }
}

// Handle Delete Request
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id_to_delete = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_sql = "DELETE FROM students WHERE id = '$id_to_delete'";
    if($conn->query($delete_sql) === TRUE) {
        $message = " Student record deleted successfully!";
        $message_type = "success";
    } else {
        $message = " Error deleting record: " . $conn->error;
        $message_type = "error";
    }
}

// Handle Edit Request - Fetch student data for editing
$edit_student = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id_to_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_query = "SELECT * FROM students WHERE id = '$id_to_edit'";
    $edit_result = $conn->query($edit_query);
    if($edit_result->num_rows > 0) {
        $edit_student = $edit_result->fetch_assoc();
    }
}

// Handle Update Request
if(isset($_POST['update'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $faculty = mysqli_real_escape_string($conn, $_POST['faculty']);
    $programme = mysqli_real_escape_string($conn, $_POST['programme']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $update_sql = "UPDATE students SET 
                   firstname = '$firstname',
                   middlename = '$middlename',
                   lastname = '$lastname',
                   gender = '$gender',
                   date_of_birth = '$dob',
                   email = '$email',
                   phone = '$phone',
                   faculty = '$faculty',
                   programme = '$programme',
                   address = '$address'
                   WHERE id = '$student_id'";
    
    if($conn->query($update_sql) === TRUE) {
        $message = " Student record updated successfully!";
        $message_type = "success";
        $edit_student = null;
    } else {
        $message = " Error updating record: " . $conn->error;
        $message_type = "error";
    }
}

// Fetch all registered students
$students_query = "SELECT * FROM students ORDER BY registration_date DESC";
$students_result = $conn->query($students_query);

// Get total count of students
$total_students = 0;
if($students_result) {
    $total_students = $students_result->num_rows;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: rgba(255,255,255,0.2);
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
        }

        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        nav {
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        nav a {
            color: #667eea;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 5px;
            transition: all 0.3s;
            display: inline-block;
        }

        nav a:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .main-content {
            padding: 30px;
        }

        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .form-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .column {
            flex: 1;
            min-width: 200px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
            width: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-delete {
            background: #dc3545;
            padding: 5px 10px;
            font-size: 12px;
            width: auto;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        .btn-edit {
            background: #28a745;
            padding: 5px 10px;
            font-size: 12px;
            width: auto;
        }

        .btn-edit:hover {
            background: #218838;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .students-table {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        tr:hover {
            background: #f5f5f5;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }
            
            header h1 {
                font-size: 1.8em;
            }
            
            .main-content {
                padding: 20px;
            }
            
            .stats {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
    
    <script>
        function validateForm() {
            let firstname = document.getElementById("firstname").value.trim();
            let lastname = document.getElementById("lastname").value.trim();
            let gender = document.getElementById("gender").value;
            let dob = document.getElementById("dob").value;
            let email = document.getElementById("email").value.trim();
            let phone = document.getElementById("phone").value.trim();
            let faculty = document.getElementById("faculty").value.trim();
            let programme = document.getElementById("programme").value;

            if(firstname === "" || lastname === "" || gender === "" || dob === "" || 
               email === "" || phone === "" || faculty === "" || programme === "") {
                alert("Please fill all required fields!");
                return false;
            }

            if(phone.length < 10) {
                alert("Phone number must be at least 10 digits!");
                return false;
            }

            let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(email)) {
                alert("Please enter a valid email address!");
                return false;
            }

            let today = new Date();
            let birthDate = new Date(dob);
            let age = today.getFullYear() - birthDate.getFullYear();
            let monthDiff = today.getMonth() - birthDate.getMonth();
            
            if(monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            if(age < 16) {
                alert("Student must be at least 16 years old!");
                return false;
            }

            return true;
        }

        function validatePhone(input) {
            let phone = input.value.replace(/\D/g, '');
            if(phone.length > 10) {
                phone = phone.slice(0, 10);
            }
            input.value = phone;
        }

        function confirmDelete(regNumber) {
            return confirm("Are you sure you want to delete student with Registration Number: " + regNumber + "?");
        }
    </script>
</head>
<body>
    <div class="container">
        <header>
            <h1> STUDENT REGISTRATION SYSTEM</h1>
            <p>Register and manage student information</p>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo date('Y'); ?></div>
                    <div class="stat-label">Current Year</div>
                </div>
            </div>
        </header>
        
        <nav>
            <a href="#"> Home</a>
            <a href="#registration"> Register</a>
            <a href="#students-list"> Students List</a>
            <a href="#"> Courses</a>
            <a href="#"> Reports</a>
        </nav>
        
        <div class="main-content">
            <?php if($message != ""): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-section" id="registration">
                <h2><?php echo $edit_student ? " Edit Student Information" : " Register New Student"; ?></h2>
                <form method="post" onsubmit="return validateForm()">
                    <?php if($edit_student): ?>
                        <input type="hidden" name="student_id" value="<?php echo $edit_student['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="column">
                            <label for="firstname">First Name *</label>
                            <input type="text" id="firstname" name="firstname" placeholder="Enter first name" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['firstname']) : ''; ?>" required>
                        </div>
                        
                        <div class="column">
                            <label for="middlename">Middle Name</label>
                            <input type="text" id="middlename" name="middlename" placeholder="Enter middle name"
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['middlename']) : ''; ?>">
                        </div>
                        
                        <div class="column">
                            <label for="lastname">Last Name *</label>
                            <input type="text" id="lastname" name="lastname" placeholder="Enter last name"
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['lastname']) : ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="column">
                            <label for="gender">Gender *</label>
                            <select id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo ($edit_student && $edit_student['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($edit_student && $edit_student['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        
                        <div class="column">
                            <label for="dob">Date of Birth *</label>
                            <input type="date" id="dob" name="dob" 
                                   value="<?php echo $edit_student ? $edit_student['date_of_birth'] : ''; ?>" required>
                        </div>
                        
                        <div class="column">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" placeholder="example@domain.com"
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="column">
                            <label for="phone">Phone Number *</label>
                            <input type="text" id="phone" name="phone" placeholder="Enter phone number" 
                                   onkeyup="validatePhone(this)"
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['phone']) : ''; ?>" required>
                        </div>
                        
                        <div class="column">
                            <label for="faculty">Faculty *</label>
                            <input type="text" id="faculty" name="faculty" placeholder="Enter faculty"
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['faculty']) : ''; ?>" required>
                        </div>
                        
                        <div class="column">
                            <label for="programme">Programme *</label>
                            <select id="programme" name="programme" required>
                                <option value="">Select Programme</option>
                                <option value="ICT with Management" <?php echo ($edit_student && $edit_student['programme'] == 'ICT with Management') ? 'selected' : ''; ?>>ICT with Management</option>
                                <option value="ICT with Business" <?php echo ($edit_student && $edit_student['programme'] == 'ICT with Business') ? 'selected' : ''; ?>>ICT with Business</option>
                                <option value="ICT with Systems" <?php echo ($edit_student && $edit_student['programme'] == 'ICT with Systems') ? 'selected' : ''; ?>>ICT with Systems</option>
                                <option value="Computer Science" <?php echo ($edit_student && $edit_student['programme'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Information Technology" <?php echo ($edit_student && $edit_student['programme'] == 'Information Technology') ? 'selected' : ''; ?>>Information Technology</option>
                                <option value="Software Engineering" <?php echo ($edit_student && $edit_student['programme'] == 'Software Engineering') ? 'selected' : ''; ?>>Software Engineering</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="column">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" placeholder="Enter student's address"><?php echo $edit_student ? htmlspecialchars($edit_student['address']) : ''; ?></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" name="<?php echo $edit_student ? 'update' : 'submit'; ?>" class="btn">
                        <?php echo $edit_student ? " UPDATE STUDENT" : " REGISTER STUDENT"; ?>
                    </button>
                    
                    <?php if($edit_student): ?>
                        <a href="student_registration_system.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none; margin-top: 10px;">❌ Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="form-section" id="students-list">
                <h2> Registered Students</h2>
                <div class="students-table">
                    <?php if($students_result && $students_result->num_rows > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Reg Number</th>
                                    <th>Full Name</th>
                                    <th>Gender</th>
                                    <th>Programme</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Registration Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($student = $students_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['reg_number']); ?></td>
                                        <td><?php echo htmlspecialchars($student['firstname'] . " " . $student['middlename'] . " " . $student['lastname']); ?></td>
                                        <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                        <td><?php echo htmlspecialchars($student['programme']); ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($student['registration_date'])); ?></td>
                                        <td class="action-buttons">
                                            <a href="?edit=<?php echo $student['id']; ?>" class="btn btn-edit" style="text-decoration: none;">✏️ Edit</a>
                                            <a href="?delete=<?php echo $student['id']; ?>" class="btn btn-delete" style="text-decoration: none;" onclick="return confirmDelete('<?php echo $student['reg_number']; ?>')">🗑️ Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="text-align: center; padding: 40px;">No students registered yet. Please register a student using the form above.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <footer>
            <p> 2026 Student Registration System. All rights reserved. | Developed with  using PHP & MySQL</p>
            <p>Database: <?php echo $dbname; ?> | Connected successfully </p>
        </footer>
    </div>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>