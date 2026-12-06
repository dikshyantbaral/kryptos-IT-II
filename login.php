<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
 <link rel="stylesheet" href="assets/css/bootstrap.css">
 
</head>
<body>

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