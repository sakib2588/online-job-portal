<!DOCTYPE html>
<html>
<head>
    <title>Applicant Registration - Job Portal</title>
    <style>
        body { font-family: Arial; background:#eef; padding:30px; }
        table { background:#fff; padding:20px; border:1px solid #ccc; }
        h2 { color:#225; }
        .err { color:red; background:#fee; padding:8px; border:1px solid red; }
        input { padding:5px; width:220px; }
        select { padding:5px; width:230px; }
    </style>

    <!-- Client side JavaScript validation (3+ rules) -->
    <script>
    function validateForm() {
        var username = document.getElementById("username").value;
        var pass     = document.getElementById("password").value;
        var conf     = document.getElementById("confirm").value;
        var terms    = document.getElementById("terms").checked;

        // Rule 1: username 5-20 characters
        if (username.length < 5 || username.length > 20) {
            alert("Username must be between 5 and 20 characters.");
            return false;
        }
        // Rule 2: password length >= 6 AND must equal confirm
        if (pass.length < 6) {
            alert("Password must be at least 6 characters long.");
            return false;
        }
        if (pass != conf) {
            alert("Password and Confirm Password do not match.");
            return false;
        }
        // Rule 3: Terms checkbox must be ticked
        if (!terms) {
            alert("You must accept the Terms & Conditions.");
            return false;
        }
        return true;
    }
    </script>
</head>
<body>

<h2>Job Portal - Applicant Registration</h2>

<?php
// Show server-side errors if controller bounced us back
if (isset($errorList) && $errorList != "") {
    echo "<div class='err'><b>Please fix the following:</b><br>" . $errorList . "</div>";
}
?>

<form action="../controllers/RegisterController.php"
      method="POST"
      enctype="multipart/form-data"
      onsubmit="return validateForm();">

    <table>
        <tr>
            <td>Full Name:</td>
            <td><input type="text" id="name" name="name"></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="text" id="email" name="email"></td>
        </tr>
        <tr>
            <td>Username:</td>
            <td><input type="text" id="username" name="username"></td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" id="password" name="password"></td>
        </tr>
        <tr>
            <td>Confirm Password:</td>
            <td><input type="password" id="confirm" name="confirm"></td>
        </tr>
        <tr>
            <td>Preferred Job Category:</td>
            <td>
                <select name="category">
                    <option value="">-- Select --</option>
                    <option value="IT">IT</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Finance">Finance</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Resume Photo (JPG/PNG, max 2MB):</td>
            <td><input type="file" name="photo" accept="image/jpeg,image/png"></td>
        </tr>
        <tr>
            <td colspan="2">
                <label>
                    <input type="checkbox" id="terms" name="terms" value="1">
                    I accept the Terms &amp; Conditions
                </label>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Register">
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                Already registered? <a href="login.php">Login here</a>
            </td>
        </tr>
    </table>
</form>

</body>
</html>
