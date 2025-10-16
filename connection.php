<?php

    $conn = new mysqli("localhost", "root", "", "music_db");

    if ($conn->connect_error) {
        die("Failed to connect :( " . $conn->connect_error);
    }
   
?>