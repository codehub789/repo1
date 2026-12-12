<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : "My Website"; ?></title>
    <link rel="stylesheet" href="/mywebsite/assets/css/style.css">
</head>
<body>
<header>
    <nav class="navbar">
        <a href="/mywebsite/index.php" class="logo">MyWebsite</a>
        <ul class="nav-links">
            <li><a href="/mywebsite/index.php">Home</a></li>
            <li><a href="/mywebsite/register.php">Register</a></li>
            <li><a href="/mywebsite/login.php">Login</a></li>
            <li><a href="/mywebsite/contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<main class="container">