<?php
    include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container d-flex min-vh-100 justify-content-center align-items-center">
        <div class="card p-5 shadow" style="width: 100%; max-width: 500px;">
        <h3>Welcome</h3>
        <form action="login.php" name="form" method="POST">
            <div class="mb-3 mt-3">
                <label for="user">Username:</label>
                <input type="text" class="form-control" id="user" placeholder="enter username" name="username">
            </div>
            <div class="mb-3">
                <label for="pwd">Password:</label>
                <input type="password" class="form-control" id="pwd" placeholder="Enter Password" name="pswd">
            </div>
            <div>
        <button type="submit" name="_submit" class="btn btn-primary">Submit</button>
           
            </div>
             </form>
             </div>
            </div>
</body>
</html>