<?php
$title = 'Interactive Dashboard';
include('templates/header.tpl.php');
?>
<script src="js/script.js"></script>

<div class="main-container" style="display: flex; min-height: 400px; border: 1px solid #000; margin-top: 15px;">
    <div class="content" style="flex: 3; padding: 20px; border-right: 1px solid #000;">
        <h1 id="mainTitle">Interactive Task Dashboard</h1>
        <p id="welcomeMessage">Welcome to your workspace!</p>
        
        <div>
            <button onclick="updateTitle()">Change title text</button>
            <button onclick="highlightTitle()">Change title style</button>
        </div>

        <hr style="margin: 20px 0;">

        <h3>Project Tasks</h3>
        <ol id="taskList">
            <li>Design user interface layout</li>
            <li>Write HTML structure</li>
        </ol>
        <button onclick="addNewTask()">Add task</button>

        <hr style="margin: 20px 0;">

        <h3>User Profile Registration</h3>
        <div class="input-group" style="margin-top: 15px; margin-bottom: 15px;">
            <input type="email" id="userEmail" placeholder="Enter user email address" style="padding: 6px; width: 250px;">
            <button onclick="displayUserProfile()">Save & print email</button>
        </div>
        
        <div class="user-card" id="profileOutput" style="background-color: #f4f4f4; padding: 10px; margin-top: 10px; border-radius: 4px;">
            <em>No email registered yet.</em>
        </div>
    </div>

    <div class="sidebar" style="flex: 1; padding: 20px;">
        <h3>Control Panel</h3>
        <p>Customize the look and feel of all buttons across the application:</p>
        <button id="changeButtonsStyle">Apply custom theme to buttons</button>
    </div>
</div>

<?php include('templates/footer.tpl.php'); ?>

