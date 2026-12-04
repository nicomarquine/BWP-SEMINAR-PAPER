<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Web App'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($basePath) ? $basePath : ''; ?>css/styles.css">
    <style>
        header {
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        nav {
            display: flex;
            margin-top: 10px;
        }
        nav a {
            display: inline-block;
            padding: 5px 15px;
            border: 1px solid #777;
            text-decoration: underline;
            color: blue;
            margin-right: -1px;
            background-color: #fff;
        }
        nav a:hover {
            color: red;
            text-decoration: underline;
        }
        .card-panel {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            max-width: 500px;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        .btn-submit {
            background-color: #0066cc;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #004c99;
        }
        .alert-box {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            border: 1px solid #cce5ff;
            background-color: #e8f4fd;
            color: #004085;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }
        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .data-table tr:nth-child(even) {
            background-color: #fafafa;
        }
        .data-table tr:hover {
            background-color: #f1f5f9;
        }
        .badge-date {
            display: inline-block;
            background-color: #eef2ff;
            color: #3730a3;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <img src="https://keystoneacademic-res.cloudinary.com/image/upload/element/23/233511_aspira_university1.png" width="225" alt="Aspira University Logo">
        <nav>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>js.php">JS</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>jsExample.php">JS Examples</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>calculator.php">Calculator</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>css/css.php">CSS</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>grid.php">Grid</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>phpExamples.php">PHP Examples</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>myApp.php">Travel Log (myApp)</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>ajaxExamples.php">AJAX Examples</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>students.php">Students</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>employeeList.php">Employees</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>employeeAdmin.php">Employee Admin</a>
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>install.php">Install DB</a>
        </nav>
    </header>
    <?php if (isset($header) && !empty($header)) { ?>
        <h1><?=$header?></h1>
    <?php } ?>
