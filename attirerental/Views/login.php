<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Rental Attire</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color:rgba(221, 44, 221, 0.42);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .login-card {
                width: 100%;
                max-width: 400px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(245, 4, 205, 0.97);
            }
            .login-card .card-body {
                padding: 2rem;
            }
            .btn-primary {
                width: 100%;
            }
        </style>
    </head>
    <body>
    <div class="card login-card">
        <div class="card-body">
            <h3 class="text-center mb-4">Login into BFB</h3>
            <?=isset($_GET['msg'])? "<label>".$_GET['msg']."</label>":''?>
            <form action="../Page/authenticate.php?function=login" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
