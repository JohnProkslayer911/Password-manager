<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & Login page</title>
</head>
<body>

<!-- REGISTER FORM -->
<div class="container" id="signup" style="display: none;">
    <h1 class="title-register">Register</h1>

    <form method="post" action="register.php">
        <div class="input">
            <input type="text" name="fName" required>
            <label>First Name</label>
        </div>
        <div class="input">
            <input type="text" name="lName" required>
            <label>Last Name</label>
        </div>
        <div class="input">
            <input type="email" name="email" required>
            <label>Email</label>
        </div>
        <div class="input">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>

        <input type="submit" class="btn" value="Sign Up" name="signUp">
    </form>

    <div class="links">
        <p>Already have an account?</p>
        <button id="signInButton">Sign In</button>
    </div>
</div>



<!-- LOGIN FORM -->
<div class="container" id="register">
    <h1 class="title-login">Login</h1>

    <form method="post" action="register.php">
        <div class="input">
            <input type="email" name="email" required>
            <label>Email</label>
        </div>
        <div class="input">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>

        <p class="recover">
            <a href="#">Reset password</a>
        </p>

        <input type="submit" class="btn" value="Login" name="signIn">
    </form>

    <div class="links">
        <p>Don't have an account?</p>
        <button id="registerButton">Register Here</button>
    </div>
</div>

<script src="script.js"></script>

</body>
</html>
