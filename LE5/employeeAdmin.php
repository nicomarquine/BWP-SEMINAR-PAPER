<?php
require_once 'lib/db.php';

$info = '';
$error = '';
$employee = null;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    $deleteID = intval($_GET['id']);
    $sqlDelete = "DELETE FROM employees WHERE userID = '$deleteID'";
    if ($db->query($sqlDelete)) {
        $info = 'Employee deleted successfully!';
    } else {
        $error = 'Failed to delete employee.';
    }
}

if (isset($_POST['save_employee'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $firstName = $db->real_escape_string(trim($_POST['firstName']));
    $lastName = $db->real_escape_string(trim($_POST['lastName']));
    $email = $db->real_escape_string(trim($_POST['email']));
    $salary = floatval($_POST['salary']);
    $department = $db->real_escape_string(trim($_POST['department']));

    if (empty($firstName) || empty($lastName) || empty($email) || empty($department)) {
        $error = 'All fields are required.';
    } else {
        if ($id > 0) {
            $sql = "UPDATE employees SET
                    firstName = '$firstName',
                    lastName = '$lastName',
                    email = '$email',
                    salary = '$salary',
                    department = '$department'
                    WHERE userID = '$id'";
            if ($db->query($sql)) {
                $info = 'Employee updated successfully!';
            } else {
                $error = 'Error updating employee.';
            }
        } else {
            $sql = "INSERT INTO employees (firstName, lastName, email, salary, department)
                    VALUES ('$firstName', '$lastName', '$email', '$salary', '$department')";
            if ($db->query($sql)) {
                $info = 'Employee added successfully!';
            } else {
                $error = 'Error adding employee.';
            }
        }
    }
}

if (!empty($_GET['id']) && (!isset($_GET['action']) || $_GET['action'] !== 'delete')) {
    $editID = intval($_GET['id']);
    $result = $db->query("SELECT * FROM employees WHERE userID = '$editID'");
    if ($result && $result->num_rows > 0) {
        $employee = $result->fetch_array(MYSQLI_ASSOC);
    }
}

$title = 'Employee Administration';
$header = $employee ? 'Edit Employee' : 'Employee Administration';
include 'templates/header.php';
?>

<div class="card-panel">
    <?php if (!empty($info)) { ?>
        <div class="alert-box" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
            <?=htmlspecialchars($info)?>
        </div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
        <div class="alert-box" style="background-color: #f8d7da; border-color: #f5c6cb; color: #721c24;">
            <?=htmlspecialchars($error)?>
        </div>
    <?php } ?>

    <h3><?= $employee ? 'Edit Employee #' . intval($employee['userID']) : 'Add New Employee' ?></h3>
    <form action="employeeAdmin.php" method="post">
        <input type="hidden" name="id" value="<?= $employee ? intval($employee['userID']) : 0 ?>">
        
        <div class="form-group">
            <label>First Name:</label>
            <input type="text" name="firstName" value="<?= $employee ? htmlspecialchars($employee['firstName']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Last Name:</label>
            <input type="text" name="lastName" value="<?= $employee ? htmlspecialchars($employee['lastName']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= $employee ? htmlspecialchars($employee['email']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Salary (€):</label>
            <input type="number" step="0.01" name="salary" value="<?= $employee ? htmlspecialchars($employee['salary']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Department:</label>
            <input type="text" name="department" value="<?= $employee ? htmlspecialchars($employee['department']) : '' ?>" required placeholder="e.g. IT, HR, Sales, Management">
        </div>

        <input type="submit" name="save_employee" value="<?= $employee ? 'Update Employee' : 'Add Employee' ?>" class="btn-submit">
        <?php if ($employee) { ?>
            <a href="employeeAdmin.php" style="margin-left: 10px;">Cancel Editing</a>
        <?php } ?>
        <a href="employeeList.php" style="margin-left: 15px;">View Employees List &rarr;</a>
    </form>
</div>

<div class="card-panel">
    <h3>Existing Employees</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Salary (€)</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $adminEmpRes = $db->query("SELECT * FROM employees ORDER BY userID ASC");
            if (!$adminEmpRes || $adminEmpRes->num_rows === 0) { ?>
                <tr>
                    <td colspan="7">No employees found.</td>
                </tr>
            <?php } else {
                while ($adminEmp = $adminEmpRes->fetch_assoc()) { ?>
                    <tr>
                        <td><?=intval($adminEmp['userID'])?></td>
                        <td><?=htmlspecialchars($adminEmp['firstName'])?></td>
                        <td><?=htmlspecialchars($adminEmp['lastName'])?></td>
                        <td><?=htmlspecialchars($adminEmp['email'])?></td>
                        <td><?=number_format((float)$adminEmp['salary'], 2)?> €</td>
                        <td><span class="badge-date"><?=htmlspecialchars($adminEmp['department'])?></span></td>
                        <td>
                            <a href="employeeAdmin.php?id=<?=intval($adminEmp['userID'])?>">[Edit]</a>
                            <a href="employeeAdmin.php?action=delete&id=<?=intval($adminEmp['userID'])?>" onclick="return confirm('Are you sure you want to delete this employee?');" style="color: red; margin-left: 8px;">[Delete]</a>
                        </td>
                    </tr>
                <?php }
            } ?>
        </tbody>
    </table>
</div>

<?php
include 'templates/footer.php';
?>
