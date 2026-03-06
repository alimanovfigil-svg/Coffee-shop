<?php

include 'db.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$coffee = $_POST['coffee'];

$utm_source = $_POST['utm_source'];
$utm_medium = $_POST['utm_medium'];
$utm_campaign = $_POST['utm_campaign'];

$sql = "INSERT INTO orders
(name,phone,coffee,utm_source,utm_medium,utm_campaign)

VALUES
('$name','$phone','$coffee','$utm_source','$utm_medium','$utm_campaign')";

$conn->query($sql);

header("Location: success.html");

?>