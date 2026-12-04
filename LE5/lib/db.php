<?php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'travel_planner';

$db = @new mysqli($server, $username, $password);

if ($db->connect_errno) {
    die('Error connecting to MySQL: ' . $db->connect_error);
}

$db->query("CREATE DATABASE IF NOT EXISTS `$database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$db->select_db($database);

$sqlMessages = "CREATE TABLE IF NOT EXISTS messages (
    messageID INT(11) NOT NULL AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    PRIMARY KEY (messageID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
$db->query($sqlMessages);

$sqlTrips = "CREATE TABLE IF NOT EXISTS trips (
    tripID INT(11) NOT NULL AUTO_INCREMENT,
    destination VARCHAR(255) NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    travel_date DATE NOT NULL,
    notes TEXT NOT NULL,
    PRIMARY KEY (tripID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
$db->query($sqlTrips);

$db->set_charset("utf8mb4");
?>
