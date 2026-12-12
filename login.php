<?php
$pageTitle = "Login";
include "includes/header.php";
?>

<section class="form-container">
    <h2>Login</h2>
    <form action="process/login_process.php" method="POST">
        <input type="email" name="email"
               placeholder="Email" required>
        <input type="password" name="password"
               placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

</section>
<?php include "includes/footer.php"; ?>