<?php
//dd($product);
//?>
<?php
view('/partials/head.php');
view('/partials/nav.php');
view('/partials/modals/deleteModal.php');
view('/partials/modals/updateModal.php');
?>
<?php
if(!empty($errors)){
    foreach($errors as $error){
        echo $error;
    }
}
?>

<h2 style="text-align: center">Edit the product with ID: #<?= $product['id'] ?></h2>

<form method="post" action="/product" enctype="multipart/form-data" id="editProductForm">
    <p id="errors" style="color: red"></p>
    <input type="hidden" name="_method" value="PUT">
    <input type="hidden" name="id" value="<?= $product['id'] ?>" id="productId">
    <input type="text" placeholder="Name" required id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>">
    <textarea placeholder="Description" id="description" name="description" rows="5" maxlength="1000"><?= htmlspecialchars($product['description']) ?></textarea>
    <input type="number" placeholder="Price" required id="price" name="price" value="<?= $product['price'] ?>">

    <label for="image_path">Current file: <?= htmlspecialchars($product['image_path']) ?>
    </label>

    <img src="<?= "/uploads/{$product['image_path']}" ?>" class="editImage">
    <input type="file" id="image_path" name="image_path">


    <div class="stock_details">
        <label for="availability_date">Availability date</label>
        <input type="date" id="availability_date" value="<?= $product['availability_date']?>" name="availability_date">

        <label for="stock_status">In stock</label>
        <input type="checkbox" id="stock_status" name="stock_status" value="1" <?= $product['stock_status']? 'checked' : '' ?>>
    </div>
    <button type="button" onclick="openUpdateModal()">Save</button>
</form>

</body>
</html>

<script>
    const searchBar = document.getElementById('searchBar');
    const separators = document.querySelectorAll('.separatorNavbar');
    const searchButton = document.getElementById('searchButton');
    const mainButtons = document.querySelectorAll('.mainButtons');
    const editButton = document.getElementById("edit");
    separators.forEach(i => {
        i.hidden = true;
    });
    searchBar.hidden = true;

    mainButtons.forEach(button => {
        button.hidden = true;
    })

    editButton.hidden = true;

    updateModal=document.getElementById('updateModal');
    closeModal=document.getElementById('closeUpdateModal');
    cancelUpdate=document.getElementById('cancelUpdate');
    confirmUpdate=document.getElementById('confirmUpdate');

    function openUpdateModal() {
        updateModal.style.display = 'block';
    }

    function hideUpdateModal() {
        updateModal.style.display = 'none';
    }

    closeModal.addEventListener('click', hideUpdateModal);
    cancelUpdate.addEventListener('click', hideUpdateModal);

    window.addEventListener("click", function(event) {
        if (event.target === updateModal) {
            hideUpdateModal();
        }
    });

    confirmUpdate.addEventListener('click', updateProduct);

    function updateProduct() {
        hideUpdateModal();

        const form = document.getElementById('editProductForm');
        const formData = new FormData(form);
        formData.append('submit', 'Add');

        const req = new XMLHttpRequest();
        req.open('POST', '/product');
        req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        req.onload = function () {
            if (this.status == 200){
                window.location = '/product?id=' + formData.get('id');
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
<script src="/scripts/deleteProduct.js"></script>