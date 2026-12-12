<?php
$pageTitle = "Login";
include "includes/header.php";
?>

<section class="form-container">
    <h2>Register</h2>
    <form action="process/register_process.php" method="POST">
        <input type="email" name="email"
               placeholder="Email" required>
        <input type="password" name="password"
               placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

</section>
<?php include "includes/footer.php"; ?>