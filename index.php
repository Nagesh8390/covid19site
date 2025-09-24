<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>COVID-19 Information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1 class="text-center">COVID-19 Information Portal</h1>
    <p class="text-center">Stay safe! Wear masks, sanitize, and maintain social distancing.</p>

    <!-- Live COVID Data -->
    <h3>🌍 Live Global COVID-19 Cases</h3>
    <div id="covid-data" class="alert alert-info"></div>

    <script>
    fetch("https://disease.sh/v3/covid-19/all")
      .then(res => res.json())
      .then(data => {
          document.getElementById("covid-data").innerHTML = `
            Cases: <b>${data.cases.toLocaleString()}</b> | 
            Recovered: <b>${data.recovered.toLocaleString()}</b> | 
            Deaths: <b>${data.deaths.toLocaleString()}</b>
          `;
      });
    </script>

    <hr>
    <?php if(isset($_SESSION['username'])): ?>
        <p>Welcome, <b><?php echo $_SESSION['username']; ?></b> 
           (<?php echo $_SESSION['role']; ?>) |
           <a href="dashboard.php" class="btn btn-primary btn-sm">Dashboard</a>
           <?php if($_SESSION['role']=='admin'): ?>
              <a href="admin.php" class="btn btn-warning btn-sm">Admin Panel</a>
           <?php endif; ?>
           <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </p>
    <?php else: ?>
        <a href="register.php" class="btn btn-success">Register</a>
        <a href="login.php" class="btn btn-primary">Login</a>
    <?php endif; ?>
</body>
</html>
