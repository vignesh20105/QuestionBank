
<?php
include("connection.php");

// step-1 $_SERVER["REQUEST_METHOD"] === "POST") 
// step-2 $_'POST' === "POST")
// step-1 $_true)
// step-1if(true)


if ($_SERVER["REQUEST_METHOD"] === "POST") {
   
    
    $username = $_POST["username"] ?? null;
    $password = $_POST["pswd"] ?? null;

    
    // step-1 $POST['username'] = vignesh_login
    // step-2 $POST[username] = true;
    // step-3 vignesh_login ? 10: null
    // step-4 username=10;
    // step-5 $username = 10;

    // $_Post['username'] = true ? 10: null;
    // vignesh_login= true ? 10: null;
    // true ? 10: null;
    // username = 10;


    if (!is_string($username) || !is_string($password)) {
        http_response_code(400);
        exit("Invalid login form submission.");
    }

    $sql = "SELECT 1 FROM login_id
            WHERE username = ? AND password = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        error_log(mysqli_error($conn));
        http_response_code(500);
        exit("Unable to process login.");
    }

    mysqli_stmt_bind_param($stmt, "ss", $username, $password);

    if (!mysqli_stmt_execute($stmt)) {
        error_log(mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        http_response_code(500);
        exit("Unable to process login.");
    }

    mysqli_stmt_store_result($stmt);

    $authenticated = mysqli_stmt_num_rows($stmt) === 1;

    mysqli_stmt_close($stmt);

    if ($authenticated) {
        header("Location: question.php");
        exit;
    }

    echo '<script>
        alert("Login failed. Invalid username or password.");
        window.location.href = "index.php";
    </script>';

    exit;
}
?>
