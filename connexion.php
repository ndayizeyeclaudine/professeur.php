<?php
$servename='localhost';
$dbname='gestion_ensignants';
$user='root';
$password='';
$conn = new PDO("mysql:host=$servename;dbname=$dbname", $user, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

?>