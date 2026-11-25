<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);?>

<?php
view('/partials/head.php');
view('/partials/nav.php');
?>

    <div id="mainTable">
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Stock Status</th>
                    <th>Availability Date</th>
                </tr>
            </thead>
            <tbody id="productsBody"></tbody>
        </table>

        <p id="currentPageDisplay"></p>
        <div id="tableIndexControls">
            <button onclick="prevPage()">Previous</button>

            <select name="pageSelector" id="pageSelector">
                <!--        Get the total number of pages if a page has x items-->
            </select>
            <button onclick="nextPage()">Next</button>
            <select name="itemsPerPage" id="itemsPerPage">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="15">15</option>
                <option value="20">20</option>
                <option value="25">25</option>
            </select>
        </div>
    </div>
</body>
</html>

<script src="/scripts/tableNavigator.js" defer></script>
<script src="/scripts/renderProductTable.js" defer></script>
<script src="/scripts/navBar.js" defer></script>

<script>
    deleteButton = document.getElementById("delete");
    currentCheckboxes = document.getElementsByClassName("checkboxes");
    deleteButton.addEventListener("click", deleteProduct);

    function getSelectedProducts() {
        ids = [];

        for (checkbox of currentCheckboxes) {
            if(checkbox.checked) {
                ids.push(checkbox.value);
            }
        }
        return ids;
    }

    function deleteProduct(){
        ids = getSelectedProducts();

        if(!confirm("Are you sure you want to delete "+ ids.length+" products?")){
            return;
        }

        const req = new XMLHttpRequest();

        req.open('POST', '/product');
        req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        req.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        req.onload = function () {
            if (this.status == 200){
                loadProducts(page,limit);
            }else{
                alert("Could not delete selected products");
            }
        };
        req.send('_method=DELETE&ids=' + ids.join(','));
    }

</script>
