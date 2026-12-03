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
<div class="productDetails">
    <div class="productImage">
        <?php if (!empty($product['image_path'])) : ?>
            <img src="/uploads/<?= htmlspecialchars($product['image_path']) ?>"
                 alt="<?= htmlspecialchars($product['name']) ?>">
        <?php else : ?>
            <p>No photo for this product</p>
        <?php endif; ?>
    </div>

    <table id="displayProduct">
        <?php foreach ($product as $key => $value) : ?>
            <?php if ($key == "id" || $key == "image_path") { continue; } ?>
            <tr>
                <td><?= htmlspecialchars($key) ?></td>
                <td>
                    <?php if ($key == "stock_status") : ?>
                        <?= $value == 1 ? "In Stock" : "Out of Stock" ?>
                    <?php else : ?>
                        <?= htmlspecialchars($value ?? '') ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>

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