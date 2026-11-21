<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);
?>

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
            <input type="search" placeholder="Search by name.." id="searchBar" style="" />
            <button type="submit"> Search </button>
            <span id="separatorNavbar" ></span>
            <a href="/">Home</a>
            <a href="/products/edit?id=<?= $product['id'] ?>">Edit</a>
            <a href="/products/create">Add</a>
        </div>
        <hr>
    </nav>
</header>

<!--TODO: Make this look nice-->
<ul>
    <?php foreach ($product as $key => $value) : ?>
        <li><?= $key . " : " . $value?></li>
    <?php endforeach ?>
</ul>
<img src="<?= "/uploads/{$product['image_path']}" ?>" width="80%" height="60%">
<form method="post" action="/product">
    <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <button type="submit">Delete</button>
</form>

</body>
</html>