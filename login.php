<?php 
    include("config.php");
    session_start();

    $login_massage = "";

    if (isset($_SESSION["is_login"])) {
        header("location: index.php");
        exit;
    }

if (isset($_POST['login'])) {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = mysqli_prepare($ch, "SELECT email, password FROM datalogin WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = $result ? mysqli_fetch_assoc($result) : null;

    $passwordOk = false;
    if ($data) {
        if (password_verify($password, $data["password"])) {
            $passwordOk = true;
        } elseif (hash_equals($data["password"], $password)) {
            // Migrasi akun lama yang passwordnya masih plaintext di database
            // lokal: terima sekali ini, lalu langsung ganti dengan hash.
            $passwordOk = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $update = mysqli_prepare($ch, "UPDATE datalogin SET password = ? WHERE email = ?");
            mysqli_stmt_bind_param($update, "ss", $newHash, $data["email"]);
            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);
        }
    }
    mysqli_stmt_close($stmt);

    if ($passwordOk) {
        $_SESSION["email"] = $data["email"];
        $_SESSION["is_login"] = true;
        header("Location: index.php");
        exit;
    } else {
        $login_massage = "<script>alert('Email atau password salah'); document.location.href='login.php';</script>";
    }
}

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
      integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQq7MlhAtt6gK9RgyDznBsaa9CtjAPEaR9Q=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <title>Login SMKN 1 Banjarmasin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <div class="loginpp">Login Page <br> SMKN 1 Banjarmasin</div>
    <div class="container">
    </div>
    <form action="login.php" method="POST">
        <img  src="//cdn-icons-png.flaticon.com/128/456/456283.png" alt="" class="profile">
        <input type="text" placeholder="Email or Phone Number" class="email" name="email">
        <br>
        <input type="password" placeholder="Password" class="password" name="password" id="password">
        <br>
        <button type="submit" name="login" id="login">Log In</button>
        <br>
        <i class="login-massage"><?= $login_massage ?></i> 
        <a href="" class="forgot">Forgotten Account?</a>
        <br>
        <p class="or">or</p>
        <br>
        <input name="create" type="button" value="Create New Account" id="BikinAkun" class="btn2"/>
        <script src="Create.js"></script>
    </form>
</body>
</html>

