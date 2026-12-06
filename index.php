<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
 <link rel="stylesheet" href="assets/css/bootstrap.css">
 
</head>
<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="form-field">
  <label for="fieldText" class="form-label">Full Name</label>
  <input type="text" class="form-control" id="fieldText" placeholder="Enter your name">
  <div class="form-field">
  <label for="fieldText" class="form-label">Email address</label>
  <input type="email" class="form-control" id="fieldText" placeholder="name@example.com">
</div>
 <div>
  <label for="password1" class="form-label">Password</label>
  <input type="password" class="form-control" id="password1" placeholder="Enter password">
  <div class="strength" data-bs-strength>
    <div class="strength-segment"></div>
    <div class="strength-segment"></div>
    <div class="strength-segment"></div>
    <div class="strength-segment"></div>
  </div>
</div> 
<div>
  <label for="password1" class="form-label">Confirm Password</label>
  <input type="password" class="form-control" id="password1" placeholder="Enter password">
  <div class="strength" data-bs-strength>
    <div class="strength-segment"></div>
    <div class="strength-segment"></div>
    <div class="strength-segment"></div>
    <div class="strength-segment"></div>
  </div>
</div>

<button class="btn btn-primary mt-3 ms-6">Register</button>
<p class="text-center mt-4">Already have an account? <a href="register.php">Login</a></p>
</div>
<script src="assets/js/bootstrap.js">

</script>
</body>
</html>