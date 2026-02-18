<?php
session_start();
include 'dbconn.php'; // تضمين قاعدة البيانات مرة واحدة في الأعلى

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // تأكد أن اسم الجدول 'user' كما هو في قاعدة بياناتك
    $query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        // إصلاح الخطأ: نستخدم $username وليس $user
        $_SESSION['user'] = $username; 
        header("location:index.php"); 
        exit(); // مهم جداً لإيقاف الكود بعد التحويل
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Login</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4 card p-4 shadow">
                <h3 class="text-center mb-4">Admin Login</h3>
                
                <?php if(isset($error)): ?>
                    <div class='alert alert-danger'><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 py-2">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>