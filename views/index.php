<?php
$entries = [
        [
                'name' => 'Bread',
                'description' => 'A tasteful loaf of fresh baked bread',
                'img' => 'images/bread.img',
                'price' => '5.5 RON',
                'stockStatus' => 'In stock',
                'availabilityDate' => '15.11.2026',
        ],
        [
                'name' => 'Chocolate',
                'description' => 'Milka Alpine Milk Chocolate 100g',
                'img' => 'images/milkaChoco.img',
                'price' => '6.8 RON',
                'stockStatus' => 'In stock',
                'availabilityDate' => '15.11.2026',
        ],
        [
                'name' => 'Whole Milk',
                'description' => 'Fresh pasteurized 3.5% fat cow milk 1L',
                'img' => 'images/milk.img',
                'price' => '8.2 RON',
                'stockStatus' => 'In stock',
                'availabilityDate' => '15.11.2026',
        ],
        [
                'name' => 'Free-Range Eggs',
                'description' => 'Pack of 10 large organic eggs',
                'img' => 'images/eggs.img',
                'price' => '14.5 RON',
                'stockStatus' => 'Low stock',
                'availabilityDate' => '15.11.2026',
        ],
        [
                'name' => 'Specialty Coffee Beans',
                'description' => 'Medium roast Arabica coffee beans 250g',
                'img' => 'images/coffeeBag.img',
                'price' => '42.0 RON',
                'stockStatus' => 'In stock',
                'availabilityDate' => '15.11.2026',
        ],
        [
                'name' => 'Extra Virgin Olive Oil',
                'description' => 'Cold-pressed Greek olive oil 500ml',
                'img' => 'images/oliveOil.img',
                'price' => '38.9 RON',
                'stockStatus' => 'Out of stock',
                'availabilityDate' => '18.11.2026',
        ],
        [
                'name' => 'Greek Yogurt',
                'description' => 'Creamy 10% fat strained yogurt 400g',
                'img' => 'images/greekYogurt.img',
                'price' => '9.4 RON',
                'stockStatus' => 'In stock',
                'availabilityDate' => '15.11.2026',
        ],
        [
                'name' => 'Acacia Honey',
                'description' => 'Raw unfiltered Romanian acacia honey 350g',
                'img' => 'images/honeyJar.img',
                'price' => '26.0 RON',
                'stockStatus' => 'Low stock',
                'availabilityDate' => '16.11.2026',
        ],
        [
                'name' => 'Sourdough Baguette',
                'description' => 'Artisanal crispy crust French baguette',
                'img' => 'images/baguette.img',
                'price' => '7.0 RON',
                'stockStatus' => 'Out of stock',
                'availabilityDate' => '17.11.2026',
        ],
        [
                'name' => 'Cheddar Cheese',
                'description' => 'Aged English sharp cheddar block 200g',
                'img' => 'images/cheddarCheese.img',
                'price' => '19.5 RON',
                'stockStatus' => 'In stock',
                'availabilityDate' => '15.11.2026',
        ],
];

class Product{
    private $id;
    private $name;
    private $price;
}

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
                <span id="separatorNavbar" ></span>
                <a href="#">Home</a>
                <a href="#">Filter</a>
                <a href="#">Add</a>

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
                <input type="checkbox">
            </td>
            <td><?= $entry['name']?></td>
            <td><?= $entry['description']?></td>
            <td><?= $entry['img']?></td>
            <td><?= $entry['price']?></td>
            <td><?= $entry['stockStatus']?></td>
            <td><?= $entry['availabilityDate']?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>