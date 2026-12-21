<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vault Tech | Mars Pilot Application</title>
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
        <h1>Vault Tech's Pilot Application</h1>
    </header>
    <main>
        <h2>Fill out this application to be considered for becoming a Mars pilot!</h2>
        <div id="divMessage"></div>
        <form name="frmApp" id="frmApp" method="post" action="mars_app_process.php" onsubmit="return validateForm();">
    <!-- at least 5 form elements are required for the assignment -->
            <div>
                <label for="txtfirst">Your First Name: </label>
                <input type="text" name="txtfirst" id="txtfirst" required>
                <label for="txtlast">Your Last Name: </label>
                <input type="text" name="txtlast" id="txtlast" required>
                <label for="txtDOB">Your date of birth: </label>
                <input type="date" name="txtDOB" id="txtDOB" required>
                <label for="txtAns">Enter Your Pilot Academy Name: </label>
                <input type="text" name="txtAns" id="txtAns" required>
                <!-- dropdown menu to select which level of experience of pilot applying -->
                <label for="Pilot Experience">Select Your Level of Experience</label>
                    <select name="level" id="level">
                        <option value="beginner (1-3 years)">Beginner</option>
                        <option value="intermediate (3.5-6 years)">Intermediate</option>
                        <option value="advanced (6.5+ years)">Advanced</option>
                    </select>
            </div>
             <div>
                <button type="submit">Submit Application</button>
            </div>
        </form>
    </main>
</body>
</html>