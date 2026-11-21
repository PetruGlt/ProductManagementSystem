<?php
//dd($product);
//?>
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
</header>
<hr style = "margin-bottom: 40px">
<h4><a href="/">Go back</a></h4>
<h2 style="text-align: center">Edit the product with ID: #<?= $product['id'] ?></h2>

<!--TODO: This must be a PUT request-->
<form method="post" action="/product">
    <input type="hidden" name="_method" value="PUT">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <input type="text" placeholder="Name" required id="name" name="name" value="<?= $product['name'] ?>">
    <input type="text" placeholder="Description" id="description" name="description" value="<?= $product['description'] ?>">
    <input type="number" placeholder="Price" required id="price" name="price" value="<?= $product['price'] ?>">

    <label for="image_path">Current file: <?= $product['image_path'] ?></label>
    <input type="file" id="image_path" name="image_path" value="<?= $product['image_path'] ?>">

    <div class="stock_details">
        <label for="availability_date">Availability date</label>
        <input type="date" id="availability_date" value="<?= $product['availability_date']?>" name="availability_date">

        <label for="stock_status">In stock</label>
        <input type="checkbox" id="stock_status" name="stock_status" value="<?= $product['stock_status'] ?>">
    </div>
    <button type="submit">Add</button>
</form>

</body>
</html>