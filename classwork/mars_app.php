<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mars Pilot Application</title>
    <!-- link to CSS file -->
    <link rel="stylesheet" href="mars.css">
    <!-- link to JavaScript file -->
    <script src="mars.js"></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="mars_home.php">Home</a></li>
                <li><a href="mars_app.php">Pilot Application</a></li>
            </ul>
        </nav>
        <h1>Mars Pilot Application</h1>
    </header>
    <main>
        <h2>Fill out this application to be considered for becoming a Mars pilot!</h2>
        <div id="divMessage"></div>
        <form name="frmApp" id="frmApp" method="post" action="mars_app_process.php" onsubmit="return validateForm();">
    <!-- at least 5 form elements are required for the assignment -->
            <div>
                <label for="txtName">Your name: </label>
                <input type="text" name="txtName" id="txtName" required>
            </div>
            <!-- add at least 4 more form inputs -->
             <div>
                <button type="submit">Submit Application</button>
            </div>
        </form>
    </main>
</body>
</html>