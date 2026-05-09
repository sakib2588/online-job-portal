<?php
// get_jobs.php - returns jobs.json as JSON for AJAX
header("Content-Type: application/json");
echo file_get_contents(__DIR__ . "/jobs.json");
?>
