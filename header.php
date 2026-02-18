<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    
    <style>
        .header-section {
            background-color: #333;
            color: #fff;
            padding: 30px;
            position: relative;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .header-title {
            text-align: center;
            letter-spacing: 2px;
            font-weight: 500;
            margin: 0;
            text-transform: uppercase;
        }
        .logout-wrapper {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        .btn-logout {
            border-radius: 20px;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        @media (max-width: 768px) {
            .logout-wrapper {
                position: static;
                text-align: center;
                margin-top: 15px;
                transform: none;
            }
        }
    </style>
</head>
<body>

<header class="header-section container-fluid mb-4">
    <div class="container position-relative">
        <h1 class="header-title">CRUD Operations in PHP</h1>
        
        <div class="logout-wrapper">
            <a href="logout.php" class="btn btn-outline-light btn-logout" onclick="return confirm('Are you sure you want to logout?')">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</header>

<div class="container">
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>