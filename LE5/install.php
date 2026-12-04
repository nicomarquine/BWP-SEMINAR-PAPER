<?php
require_once 'lib/db.php';

$server = 'localhost';
$username = 'root';
$password = '';
$database = 'travel_planner';

$dbConn = @new mysqli($server, $username, $password);
if ($dbConn->connect_errno) {
    die('Error connecting to MySQL: ' . $dbConn->connect_error);
}

$dbConn->query("CREATE DATABASE IF NOT EXISTS `$database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$dbConn->select_db($database);

$sqlStudents = "CREATE TABLE IF NOT EXISTS students (
    studentID INT(11) NOT NULL AUTO_INCREMENT,
    firstName VARCHAR(100) NOT NULL,
    lastName VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    PRIMARY KEY (studentID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
$dbConn->query($sqlStudents);

$checkStudents = $dbConn->query("SELECT COUNT(*) AS total FROM students");
$rowCount = $checkStudents->fetch_assoc()['total'];
if ($rowCount == 0) {
    $dbConn->query("INSERT INTO students (firstName, lastName, email) VALUES
        ('Nico', 'Marquine', 'nicomarquine@aspira.hr'),
        ('Jose Carlos', 'Valero', 'josecarlosvalero@aspira.hr')");
}

$sqlEmployees = "CREATE TABLE IF NOT EXISTS employees (
    userID INT(11) NOT NULL AUTO_INCREMENT,
    firstName VARCHAR(100) NOT NULL,
    lastName VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    department VARCHAR(100) NOT NULL,
    PRIMARY KEY (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
$dbConn->query($sqlEmployees);

$checkEmployees = $dbConn->query("SELECT COUNT(*) AS total FROM employees");
$rowCountEmp = $checkEmployees->fetch_assoc()['total'];
if ($rowCountEmp == 0) {
    $dbConn->query("INSERT INTO employees (firstName, lastName, email, salary, department) VALUES
        ('Javier', 'Ramirez', 'jacierramirez@aspira.hr', 4500.00, 'Management'),
        ('Pepe', 'Dominguez', 'pepedominguez@aspira.hr', 2800.00, 'IT')");
}

$title = 'Database Installation';
$header = 'Database Installation';
include 'templates/header.php';
?>

<div class="card-panel">
    <div class="alert-box" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
        Database and all necessary entities have been created and initialized successfully!
    </div>
    <ul>
        <li>Table <strong>students</strong> ready</li>
        <li>Table <strong>employees</strong> ready</li>
    </ul>
    <p>
        <a href="employeeList.php" class="btn-submit" style="display:inline-block; text-decoration:none;">Go to Employee List</a>
        <a href="employeeAdmin.php" class="btn-submit" style="display:inline-block; text-decoration:none; background-color:#28a745;">Add / Manage Employees</a>
    </p>
</div>

<?php
include 'templates/footer.php';
?>
