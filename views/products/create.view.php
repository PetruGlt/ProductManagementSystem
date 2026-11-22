<?php
view('/partials/head.php');
view('/partials/nav.php');
?>

<?php
if(!empty($errors)){
    foreach($errors as $error){
        echo $error;
    }
}
?>

<h2 style="text-align: center">Add a product</h2>
<form method="post" action="/product" enctype="multipart/form-data">

    <input type="text" placeholder="Name" id="name" name="name" required>
    <input type="text" placeholder="Description" id="description" name="description">
    <input type="number" placeholder="Price" id="price" name="price" required step="0.01">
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

<script>
    const searchBar = document.getElementById('searchBar');
    const separators = document.querySelectorAll('.separatorNavbar');
    const searchButton = document.getElementById('searchButton');
    const mainButtons = document.querySelectorAll('.mainButtons');
    const options = document.querySelectorAll('.options');

    separators.forEach(i => {
        i.hidden = true;
    });
    searchBar.hidden = true;

    mainButtons.forEach(button => {
        button.hidden = true;
    })

    options.forEach(button => {
        button.hidden = true;
    })

</script>