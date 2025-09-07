<?php

// Connection
$conn = new m
, 'root', '', 'homs');

if ($conn->connect_error) {
    die ("Connection Failed: " . $conn->connect_error);
}


?>