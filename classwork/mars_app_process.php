<?php
    // Process the form data here
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // if true, we can gather the form data and process it
        echo "name: " . $_POST["txtName"] . "<br>";
        // Add more form processing logic as needed
        echo "Thank you for your application, " . $_POST["txtName"] . "!";
    }
?>