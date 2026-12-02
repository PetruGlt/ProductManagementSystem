<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);
?>

<?php
view('partials/head.php');
view('partials/nav.php');
view('/partials/modals/deleteModal.php');
?>


<!--TODO: Make this look nice-->
<table id="displayProduct">
    <?php $first = true; ?>
    <?php foreach ($product as $key => $value) : ?>
        <tr>
            <?php if($key == "id" || $key == "image_path"){ continue;}?>
            <td><?= htmlspecialchars($key) ?></td>
            <td>
                <?php if($key == "stock_status"):?>
                    <?= $value == 1 ? "In Stock" : "Out of Stock"?>
                <?php else:?>
                    <?= htmlspecialchars($value ?? '')?>
                <?php endif;?>
            </td>
            <?php if($first): ?>
                <td rowspan="<?= count($product) ?>" class="productImg">
                <?php if(!empty($product["image_path"])): ?>
                    <img src="/uploads/<?= $product['image_path']?>" width="90%" alt=" No photo for this product">
                <?php endif; ?>
                </td>
                <?php $first = false; ?>
            <?php endif; ?>
        </tr>
    <?php endforeach ?>
</table>

<input type="hidden" id="productId" value="<?= $product['id'] ?>">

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
</script>

<script src="/scripts/deleteProduct.js"></script>