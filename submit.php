<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1 style="color: #28a745;">Registration Successful!</h1>
    <p style="text-align: center;">Here are the details we received:</p>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect and sanitize input data
        $name = htmlspecialchars($_POST['name']);
        $usn = htmlspecialchars($_POST['usn']);
        $branch = htmlspecialchars($_POST['branch']);
        $email = htmlspecialchars($_POST['email']);

        echo "<table>";
        echo "<tr><th>Name:</th><td>$name</td></tr>";
        echo "<tr><th>USN:</th><td>$usn</td></tr>";
        echo "<tr><th>Branch:</th><td>$branch</td></tr>";
        echo "<tr><th>Email:</th><td>$email</td></tr>";
        echo "</table>";
    } else {
        echo "<p>No data submitted.</p>";
    }
    ?>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="index.html" style="text-decoration: none; color: #555;">&larr; Go Back</a>
    </div>
</div>

</body>
</html>