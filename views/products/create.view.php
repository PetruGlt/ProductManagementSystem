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

<?php
if(!empty($errors)){
    foreach($errors as $error){
        echo $error;
    }
}
?>

<h4><a href="/">Go back</a></h4>
<h2 style="text-align: center">Add a product</h2>
<form method="post" action="/product" enctype="multipart/form-data">

    <input type="text" placeholder="Name" required id="name" name="name">
    <input type="text" placeholder="Description" id="description" name="description">
    <input type="number" placeholder="Price" required id="price" name="price">
    <input type="file" id="image_path" name="image_path">

    <div class="stock_details">
        <label for="availability_date">Availability date</label>
        <input type="date" id="availability_date" value="<?= date('Y-m-d')?>" name="availability_date">

        <label for="stock_status">In stock</label>
        <input type="checkbox" id="stock_status" name="stock_status" value="off">
    </div>
    <button type="submit" value="Upload_image" name="submit">Add</button>
</form>

</body>
</html>