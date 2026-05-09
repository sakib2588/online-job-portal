<?php
// model/Applicant.php - handles all DB work for applicants
// Connect to MySQL (hardcoded as the spec asks)
function db_connect() {
    $conn = mysqli_connect("localhost", "root", "", "job_portal");
    if (!$conn) {
        die("DB connection failed: " . mysqli_connect_error()); // die() stops execution and shows the error message
    }
    return $conn;
}
// Check if a username already exists -> blocks duplicates
function usernameExists($username) {
    $conn = db_connect();
    $username = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT id FROM applicants WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $exists = (mysqli_num_rows($result) > 0);
    mysqli_close($conn);
    return $exists;
}
// Insert a new applicant into the table after moving the uploaded photo
function addApplicant($name, $email, $username, $password, $category, $photoTmp, $photoName) {
    // Move photo to uploads folder with a unique timestamped name
    $newName = time() . "_" . basename($photoName);
    move_uploaded_file($photoTmp, __DIR__ . "/../views/static/uploads/" . $newName);

    // Save to database
    $conn = db_connect();
    $sql  = "INSERT INTO applicants (name, email, username, password, category, photo)
             VALUES ('$name', '$email', '$username', '$password', '$category', '$newName')";
    mysqli_query($conn, $sql);
    mysqli_close($conn);
}
?>
