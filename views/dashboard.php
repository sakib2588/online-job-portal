<?php
// views/dashboard.php - protected page with Fetch AJAX job loader
session_start();

// Logout
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    setcookie("job_user", "", time() - 3600, "/");
    header("Location: login.php");
    exit;
}

// Auth check (note: this app stores name in $_SESSION['user'])
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user      = $_SESSION["user"];
$cookieMsg = isset($_COOKIE["job_user"])
    ? "Cookie 'job_user' is set (Remember Me active)."
    : "No 'job_user' cookie found.";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Job Portal</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f4f4ff; }
        h2 { color:#225; }
        table { border-collapse: collapse; margin-top: 15px; background: #fff; }
        th, td { border: 1px solid #888; padding: 8px 12px; }
        th { background: #225; color: #fff; }
        .err { color:red; }
        button { padding: 8px 14px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($user); ?>!</h2>
<p><?php echo $cookieMsg; ?></p>
<p><a href="dashboard.php?logout=1">Logout</a></p>

<hr>

<h3>Open Jobs</h3>
<button onclick="loadJobs()">Load Open Jobs</button>
<p id="status"></p>

<table>
    <thead>
        <tr><th>ID</th><th>Title</th><th>Company</th><th>Location</th></tr>
    </thead>
    <tbody id="jobsTable"></tbody>
</table>

<!-- Vanilla Fetch API - no libraries, no page reload -->
<script>
function loadJobs() {
    const statusEl = document.getElementById("status");
    const tbody    = document.getElementById("jobsTable");
    statusEl.textContent = "Loading...";
    tbody.innerHTML = "";

    fetch("../get_jobs.php")
        .then(function(response) {
            if (!response.ok) {
                throw new Error("Request failed");
            }
            return response.json();
        })
        .then(function(jobs) {
            if (jobs.length == 0) {
                statusEl.innerHTML = "<span class='err'>No jobs available.</span>";
                return;
            }
            let rows = "";
            for (let i = 0; i < jobs.length; i++) {
                const j = jobs[i];
                rows += `<tr><td>${j.id}</td><td>${j.title}</td><td>${j.company}</td><td>${j.location}</td></tr>`;
            }
            tbody.innerHTML = rows;
            statusEl.textContent = `Loaded ${jobs.length} jobs.`;
        })
        .catch(function(err) {
            statusEl.innerHTML = "<span class='err'>Failed to load jobs.</span>";
        });
}
</script>

</body>
</html>
