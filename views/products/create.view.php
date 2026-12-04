<?php
view('/partials/head.php');
view('/partials/nav.php');
?>

<?php
//if(!empty($errors)){
//    foreach($errors as $error){
//        echo $error;
//    }
//}
//?>

<h2 style="text-align: center">Add a product</h2>
<form method="post" action="/product" enctype="multipart/form-data" id="createProductForm">
    <p id="errors" style="color: red"></p>
    <input type="text" placeholder="Name" id="name" name="name" required>
    <textarea placeholder="Description" id="description" name="description" rows="5" maxlength="1000"></textarea>
    <input type="number" placeholder="Price" id="price" name="price" required step="0.01">
    <input type="file" id="image_path" name="image_path">

    <div class="stock_details">
        <label for="availability_date">Availability date</label>
        <input type="date" id="availability_date" value="<?= date('Y-m-d')?>" name="availability_date">

        <label for="stock_status">In stock</label>
        <input type="checkbox" id="stock_status" name="stock_status" value="1">
    </div>
    <button type="button" onclick="createProduct()" >Add</button>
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

    function createProduct() {
        const form = document.getElementById('createProductForm');
        const formData = new FormData(form);
        formData.append('submit', 'Add');

        const req = new XMLHttpRequest();
        req.open('POST', '/product');
        req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        req.onload = function () {
            if (this.status == 200){
                window.location = '/';
            }else{
                const data = JSON.parse(this.responseText);
                let text = '';
                for (let field in data.errors) {
                    text+= data.errors[field] + '<br>';
                }
                document.getElementById('errors').innerHTML = text;
            }
        }
        req.send(formData);
    }

</script>