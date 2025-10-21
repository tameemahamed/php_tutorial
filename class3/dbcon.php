<?php 
$servername = $_ENV['server'];
$db_user = $_ENV['db_user'];
$db_password = "";
$db_name = $_ENV['db_name'];

$connection = new mysqli($servername, $db_user, $db_password, $db_name);

if($connection->connect_error) {
    die("Connection failed ". $connection->connect_error);
}

?>