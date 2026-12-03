<?php //foreach ($entries as $entry) {
//    $result[] = $entry['id'];
//    }
//    dd($result);?>

<?php
view('/partials/head.php');
view('/partials/nav.php');
view('/partials/modals/deleteModal.php');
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
<!--            <label for="itemsPerPage" style="margin-left: 10px; font-size: small;">Items per page:</label>-->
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
<script>
    editButton = document.getElementById("editButton");
    editButton.hidden = true;
</script>

<script src="/scripts/tableNavigator.js" defer></script>
<script src="/scripts/renderProductTable.js" defer></script>
<script src="/scripts/navBar.js" defer></script>
<script src="/scripts/deleteProductsBulk.js"></script>
