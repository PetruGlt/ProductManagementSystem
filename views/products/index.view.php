<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);?>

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
                <a href="/">Home</a>
                <a href="/products/create">Add</a>
                <a href="#">Search</a>
                <span id="separatorNavbar" ></span>
                <input type="search" placeholder="Search by name.." id="searchBar" style="" />
                <span id="separatorNavbar" ></span>
                <a href="#">Delete</a>
                <a href="#">Edit</a>
            </div>
        <hr>
    </nav>
</header>
<table>
        <tr>
            <th></th>
            <th>Name</th>
            <th>Description</th>
            <th>Image</th>
            <th>Price</th>
            <th>Stock Status</th>
            <th>Availability Date</th>
        </tr>
    <?php foreach ($entries as $entry): ?>
        <tr>
            <td>
                <input type="checkbox" id="<?php $entry["id"]; ?>" value="<?php $entry["id"]; ?>"/>
            </td>
            <td><a href="/product?id=<?= $entry["id"]; ?>"><?= $entry['name']?></a></td>
            <td><?= $entry['description']?></td>
            <td><img src="<?= "/uploads/{$entry['image_path']}"?>" width="40px" height="40px"></td>
            <td><?= $entry['price']?> RON</td>
            <td><?= $entry['stock_status']?></td>
            <td><?= $entry['availability_date']?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>