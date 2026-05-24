
<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location: index.php');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Welcome <?php echo $_SESSION['user']; ?></h2>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h4>Employees</h4>
                <p>Total Employees: 25</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h4>Tasks</h4>
                <p>Pending Tasks: 12</p>
            </div>
        </div>
    </div>

    <a href="logout.php" class="btn btn-danger mt-4">Logout</a>
</body>
</html>
