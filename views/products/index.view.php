<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);?>

<?php
view('/partials/head.php');
view('/partials/nav.php');
?>

<table>
        <tr>
            <th><input type="checkbox" id="selectAll"></th>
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
                <input type="checkbox" id="<?php $entry["id"]; ?>" value="<?php $entry["id"]; ?>" class="checkboxes"/>
            </td>
            <td><a href="/product?id=<?= $entry["id"]; ?>"><?= htmlspecialchars($entry['name'])?></a></td>
            <td><?= htmlspecialchars($entry['description'])?></td>

            <td>
                <?php if ($entry["image_path"]){ ?>
                    <img src="<?= "/uploads/{$entry['image_path']}"?>" width="30%" alt=" No photo for this product">
                <?php }?>
            </td>
            <td><?= $entry['price']?> RON</td>
            <td><?= $entry['stock_status']?></td>
            <td><?= $entry['availability_date']?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>

<script>

    // search bar update on button click logic
    const searchBar = document.getElementById('searchBar');
    const separators = document.querySelectorAll('.separatorNavbar');
    const searchButton = document.getElementById('searchButton');
    const homeButton = document.getElementById('homeButton');

    homeButton.hidden = true;
    separators[0].hidden = true;
    searchBar.hidden = true;

    searchButton.addEventListener('click', () => {
        separators[0].hidden = !separators[0].hidden;
        searchBar.hidden = !searchBar.hidden;

        if (!searchBar.hidden) {
            searchBar.focus();
        }
    });

    // options (delete, edit) buttons appear on selecting at least one product
    const checkboxes = document.querySelectorAll('.checkboxes');
    const options = document.querySelectorAll('.options');

    function updateOptions() {
        hasChecked = false;
        for (const checkbox of checkboxes){
            if (checkbox.checked) {
                hasChecked = true;
                break;
            }
        }

        options.forEach(option => {
            option.hidden = !hasChecked;
            separators[1].hidden = !hasChecked;
        });
    }

    updateOptions();

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateOptions)
    })

    // select_all functionality
    const selectAll = document.getElementById('selectAll');

    selectAll.addEventListener('change', () =>{
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });

        updateOptions();
    })

</script>

