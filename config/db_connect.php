<?php 
     // connect to database
     $conn = mysqli_connect("localhost", "YOUR_DB_USER", "YOUR_DB_PASSWORD", "YOUR_DB_NAME");

     // check connection
     if (!$conn) {
         echo 'Connection error: SQL';
     }