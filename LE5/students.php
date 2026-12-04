<?php
require_once 'lib/db.php';

$info = '';
if (isset($_POST['Save'])) {
    $sql = "UPDATE students
            SET firstName = '".$db->real_escape_string($_POST['firstName'])."',
                lastName = '".$db->real_escape_string($_POST['lastName'])."',
                email = '".$db->real_escape_string($_POST['email'])."'
            WHERE studentID = '".intval($_POST['id'])."'";
    $db->query($sql);
    $info = 'Changes saved successfully!';
}

$student = null;
if (!empty($_GET['id'])) {
    $sql = "SELECT *
            FROM students
            WHERE studentID = '".intval($_GET['id'])."'";
    $result = $db->query($sql);
    $student = $result->fetch_array(MYSQLI_ASSOC);
}

$students = [];
$res = $db->query("SELECT * FROM students ORDER BY studentID ASC");
if ($res) {
    while ($row = $res->fetch_array(MYSQLI_ASSOC)) {
        $students[] = $row;
    }
}

$title = 'Students';
$header = 'Students List & Edit';
include 'templates/header.php';
?>

<div class="card-panel">
    <?php if (!empty($info)) { ?>
        <div class="alert-box" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
            <?=htmlspecialchars($info)?>
        </div>
    <?php } ?>

    <?php if (!empty($student)) { ?>
        <h3>Edit Student #<?=intval($student['studentID'])?></h3>
        <form action="students.php" method="post">
            <input type="hidden" name="id" value="<?=intval($student['studentID'])?>">
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="firstName" value="<?=htmlspecialchars($student['firstName'])?>" required>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="lastName" value="<?=htmlspecialchars($student['lastName'])?>" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?=htmlspecialchars($student['email'])?>" required>
            </div>
            <input type="submit" name="Save" value="Save" class="btn-submit">
            <a href="students.php" style="margin-left: 10px;">Cancel</a>
        </form>
        <hr style="margin: 20px 0;">
    <?php } ?>

    <h3>Students Directory</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Action</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($students)) { ?>
                <tr>
                    <td colspan="4">No students found.</td>
                </tr>
            <?php } else { ?>
                <?php foreach ($students as $student) { ?>
                    <tr>
                        <td>
                            <a href="students.php?id=<?=intval($student['studentID'])?>">[ edit]</a>
                        </td>
                        <td><?=htmlspecialchars($student['firstName'])?></td>
                        <td><?=htmlspecialchars($student['lastName'])?></td>
                        <td><?=htmlspecialchars($student['email'])?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
include 'templates/footer.php';
?>
