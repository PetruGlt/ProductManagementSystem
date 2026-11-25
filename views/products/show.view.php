<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);
?>

<?php
view('partials/head.php');
view('partials/nav.php');
?>


<!--TODO: Make this look nice-->
<ul>
    <?php foreach ($product as $key => $value) : ?>
        <li><?= $key . " : " . htmlspecialchars($value)?></li>
    <?php endforeach ?>
</ul>
<?php if ($product["image_path"]){ ?>
    <img src="<?= "/uploads/{$product['image_path']}"?>" width="30%" alt=" No photo for this product">
<?php }?>
<!--<form method="post" action="/product" onsubmit="return confirm('Are you sure you want to delete this product?')">-->
<!--    <input type="hidden" name="_method" value="DELETE">-->
<!--    <input type="hidden" name="id" value="--><?php //= $product['id'] ?><!--">-->
<!--    <button type="submit">Delete</button>-->
<!--</form>-->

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

    editButton.setAttribute('href',"/products/edit?id=<?= $product['id'] ?>");

    deleteButton = document.getElementById("delete");

    deleteButton.addEventListener("click", deleteProduct);

    function deleteProduct(){

        if(!confirm("Are you sure you want to delete this product?")){
            return;
        }

        const req = new XMLHttpRequest();

        req.open('POST', '/product');
        req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        req.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        req.onload = function () {
            if (this.status == 200){
                window.location= '/';
            }else{
                alert("Could not delete this product");
            }
        };
        req.send('_method=DELETE&id=<?= $product['id'] ?>');
    }
</script>