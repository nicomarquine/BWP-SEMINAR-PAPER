<?php
$title = 'JavaScript Examples';
include('templates/header.tpl.php');
?>
<script src="js/script.js"></script>

<div class="main-container" style="display: flex; min-height: 400px; border: 1px solid #000; margin-top: 15px;">
    <div class="content" style="flex: 3; padding: 20px; border-right: 1px solid #000;">
        <h1 id="title">Hello World!</h1>

        <div>
            <button onclick="changeText()">Change text</button>
            <button onclick="changeStyle()">Change style</button>
        </div>

        <ol id="orderedList">
            <li>HTML</li>
            <li>CSS</li>
        </ol>
        <button onclick="addListElement()">Add element</button>

        <div class="input-group" style="margin-top: 15px;">
            <div id="emailDisplay"></div>
            <input type="email" id="email" placeholder="john.doe@mail.com" style="padding: 6px;">
            <button onclick="printEmail()">Print email</button>
        </div>
    </div>

    <div class="sidebar" style="flex: 1; padding: 20px;">
        <p>Right column content</p>
        <button id="changeButtonsStyle">Change buttons style</button>
    </div>
</div>

<?php include('templates/footer.tpl.php'); ?>

