<?php
require_once 'lib/db.php';

if (isset($_GET['ajax']) && $_GET['ajax'] === 'stats') {
    header('Content-Type: application/json; charset=utf-8');
    $type = isset($_GET['type']) ? $_GET['type'] : '';
    $response = ['status' => 'success', 'type' => $type, 'data' => null];

    if ($type === 'avg_all') {
        $res = $db->query("SELECT AVG(salary) AS avgSalary FROM employees");
        $row = $res->fetch_assoc();
        $response['data'] = [
            'avgSalary' => number_format((float)($row['avgSalary'] ?? 0), 2, '.', '')
        ];
    } elseif ($type === 'avg_department') {
        $res = $db->query("SELECT department, AVG(salary) AS avgSalary, COUNT(*) AS count FROM employees GROUP BY department ORDER BY department ASC");
        $list = [];
        while ($row = $res->fetch_assoc()) {
            $list[] = [
                'department' => $row['department'],
                'avgSalary' => number_format((float)$row['avgSalary'], 2, '.', ''),
                'count' => (int)$row['count']
            ];
        }
        $response['data'] = $list;
    } elseif ($type === 'total_expense') {
        $res = $db->query("SELECT SUM(salary) AS totalExpense, COUNT(*) AS totalEmployees FROM employees");
        $row = $res->fetch_assoc();
        $response['data'] = [
            'totalExpense' => number_format((float)($row['totalExpense'] ?? 0), 2, '.', ''),
            'totalEmployees' => (int)($row['totalEmployees'] ?? 0)
        ];
    } else {
        $response['status'] = 'error';
    }

    echo json_encode($response);
    exit;
}

$employees = [];
$res = $db->query("SELECT * FROM employees ORDER BY userID ASC");
if ($res) {
    while ($row = $res->fetch_array(MYSQLI_ASSOC)) {
        $employees[] = $row;
    }
}

$title = 'Employee List';
$header = 'Employees & Salary Analytics';
include 'templates/header.php';
?>

<div class="card-panel">
    <h3>AJAX Salary Statistics</h3>
    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px;">
        <button id="btnAvgSalary" class="btn-submit">Average Salary (All)</button>
        <button id="btnAvgDept" class="btn-submit" style="background-color: #28a745;">Average Salary per Department</button>
        <button id="btnTotalExpense" class="btn-submit" style="background-color: #6f42c1;">Total Monthly Expense</button>
    </div>

    <div id="statsResult" style="display: none; padding: 15px; border-radius: 4px; background-color: #f8f9fa; border: 1px solid #ddd; margin-top: 15px;"></div>
</div>

<div class="card-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h3 style="margin: 0;">Employee Directory</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Salary (€)</th>
                <th>Department</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($employees)) { ?>
                <tr>
                    <td colspan="6">No employees found. <a href="install.php">Run install.php</a> or <a href="employeeAdmin.php">Add a new employee</a>.</td>
                </tr>
            <?php } else { ?>
                <?php foreach ($employees as $emp) { ?>
                    <tr>
                        <td><?=intval($emp['userID'])?></td>
                        <td><?=htmlspecialchars($emp['firstName'])?></td>
                        <td><?=htmlspecialchars($emp['lastName'])?></td>
                        <td><?=htmlspecialchars($emp['email'])?></td>
                        <td><?=number_format((float)$emp['salary'], 2)?> €</td>
                        <td><span class="badge-date"><?=htmlspecialchars($emp['department'])?></span></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    function displayBox(htmlContent) {
        $('#statsResult').hide().html(htmlContent).fadeIn();
    }

    $('#btnAvgSalary').click(function() {
        $.ajax({
            url: 'employeeList.php?ajax=stats&type=avg_all',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    displayBox('<strong>Average Salary of All Employees:</strong> ' + response.data.avgSalary + ' €');
                }
            },
            error: function() {
                alert('Error fetching average salary.');
            }
        });
    });

    $('#btnAvgDept').click(function() {
        $.ajax({
            url: 'employeeList.php?ajax=stats&type=avg_department',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    let html = '<h4 style="margin-top:0;">Average Salary per Department:</h4><table class="data-table" style="max-width: 600px;"><thead><tr><th>Department</th><th>Headcount</th><th>Average Salary (€)</th></tr></thead><tbody>';
                    response.data.forEach(function(item) {
                        html += '<tr><td>' + item.department + '</td><td>' + item.count + '</td><td>' + item.avgSalary + ' €</td></tr>';
                    });
                    html += '</tbody></table>';
                    displayBox(html);
                }
            },
            error: function() {
                alert('Error fetching department average salaries.');
            }
        });
    });

    $('#btnTotalExpense').click(function() {
        $.ajax({
            url: 'employeeList.php?ajax=stats&type=total_expense',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    let html = '<strong>Total Monthly Salary Expense:</strong> ' + response.data.totalExpense + ' € (across ' + response.data.totalEmployees + ' employees)';
                    displayBox(html);
                }
            },
            error: function() {
                alert('Error fetching total salary expense.');
            }
        });
    });
});
</script>

<?php
include 'templates/footer.php';
?>
