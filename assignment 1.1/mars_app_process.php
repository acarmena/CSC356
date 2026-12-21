 <!DOCTYPE html>
<html lang="en">
<head>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Application</title>
    <!-- link to CSS file -->
    <link rel="stylesheet" href="mars.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="mars_home.php">Home</a></li>
                <li><a href="mars_app.php">Pilot Application</a></li>
            </ul>
        </nav>
    </header>
    </body>
    </html>
    <?php
    // Process the form data here
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // if true, we can gather the form data and process it
        echo "First name: " . $_POST["txtfirst"] . "<br>";
        echo"Last name: ". $_POST["txtlast"] . "<br>";
        echo "Date of Birth: ". $_POST["txtDOB"] . "<br>";
        echo "Academy: ". $_POST["txtAns"] . "<br>";
        echo "Level of Experience: ". $_POST["level"] . "<br>";
        // Add more form processing logic as needed
        echo "Thank you for your application, " . $_POST["txtfirst"] . "!";
    }
?>