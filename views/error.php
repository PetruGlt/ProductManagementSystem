<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interview Project</title>
    <style>
        <?php style('style.css') ?>
    </style>
</head>
<body>
<header>
    <h1>Product Management System</h1>
    <nav>
        <hr>
        <div class="navigationBar">
            <h1><?= $data['errorCode'] ?>: <?= $data['errorMessage'] ?></h1>
            <span id="separatorNavbar"></span>
            <a href="/">Go Home</a>
        </div>
        <hr>
    </nav>
</header>
</body>
</html>