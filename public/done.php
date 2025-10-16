<?php

                if(isset($_POST['submit'])) {
                /*$servername = "localhost";
                $username = "username";
                $password = "password";*/

                $servername = $_POST['servername'];
                $database = $_POST['database'];
                $username = $_POST['username'];
                $password = $_POST['password'];

                // Create connection
                $conn = new mysqli($servername, $database, $username, $password);
                // Check connection
                if ($conn->connect_error) {
                  die("Connection failed: " . $conn->connect_error);
                }

                // sql to create table
                $sql = "CREATE TABLE MyGuests (
                id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                firstname VARCHAR(30) NOT NULL,
                lastname VARCHAR(30) NOT NULL,
                email VARCHAR(50),
                reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )";

                if ($conn->query($sql) === TRUE) {
                  echo "Table MyGuests created successfully" . "<br>";
                } else {
                  echo "Error creating table: " . $conn->error;
                }

                $sql = "INSERT INTO MyGuests (firstname, lastname, email)
                VALUES ('John', 'Doe', 'john@example.com')";

                if ($conn->query($sql) === TRUE) {
                  echo "New record created successfully";
                } else {
                  echo "Error: " . $sql . "<br>" . $conn->error;
                }

                //echo "All okay!";
                $conn->close();
        }
?>