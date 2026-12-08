<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
 <link rel="stylesheet" href="assets/css/bootstrap.css">
 
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">Contact Us</a>
                    </li>
                </ul>
                <a href="login.php" class="btn btn-primary me-2">Login</a>

                <a href="register.php" class="btn btn-success">Register</a>
            </div>
        </div>
    </nav>

    <div class="container min-vh-100 d-flex align-items-center justify-content-center">

        <div class="form-field">

            <div class="mb-3">
                <label for="fieldText" class="form-label">Username</label>
                <input
                    type="text"
                    class="form-control"
                    id="fieldText"
                    placeholder="Enter your name"
                >
            </div>

         
            <div class="mb-3">
                <label for="password1" class="form-label">Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="password1"
                    placeholder="Enter password">
                

            </div>

            
            <button class="btn btn-primary mt-3" type="button">
                Login
            </button>

            
            <p class="text-center mt-4">
                Don't remember password?
                <a href="register.php">Forget Password</a>
            </p>

        </div>

    </div>

    <script src="assets/js/bootstrap.js"></script>

</script>
</body>
</html>