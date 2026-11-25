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

<!--    --><?php //foreach ($entries as $entry): ?>
<!--        <tr>-->
<!--            <td>-->
<!--                <input type="checkbox" id="--><?php //$entry["id"]; ?><!--" value="--><?php //$entry["id"]; ?><!--" class="checkboxes"/>-->
<!--            </td>-->
<!--            <td><a href="/product?id=--><?php //= $entry["id"]; ?><!--">--><?php //= htmlspecialchars($entry['name'])?><!--</a></td>-->
<!--            <td>--><?php //= htmlspecialchars($entry['description'])?><!--</td>-->
<!---->
<!--            <td>-->
<!--                --><?php //if ($entry["image_path"]){ ?>
<!--                    <img src="--><?php //= "/uploads/{$entry['image_path']}"?><!--" width="30%" alt=" No photo for this product">-->
<!--                --><?php //}?>
<!--            </td>-->
<!--            <td>--><?php //= $entry['price']?><!-- RON</td>-->
<!--            <td>--><?php //= $entry['stock_status']?><!--</td>-->
<!--            <td>--><?php //= $entry['availability_date']?><!--</td>-->
<!--        </tr>-->
<!--    --><?php //endforeach; ?>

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


<p id="show"></p>


</body>
</html>

<script>


    var page=1;
    var limit=5;
    var lastTotalItems=null;
    const itemsPerPage= document.getElementById("itemsPerPage");
    const displayPage=document.getElementById("currentPageDisplay");
    const pageSelector=document.getElementById("pageSelector");

    pageSelector.addEventListener("change", function(){
        page = pageSelector.value;
        loadProducts(page,limit)
    })


    itemsPerPage.addEventListener("change", function(){
        limit = itemsPerPage.value;
        page=1;
        loadProducts(page,limit)
    })

    function pagesSelection(pageSelector, totalPages){
        pageSelector.innerHTML = '';

        for (i = 1; i <= totalPages; i++) {
            option = document.createElement('option');
            option.value = i;
            option.textContent = i;
            pageSelector.appendChild(option);
        }
    }

    function limitSelection(itemsPerPage, totalItems){
        itemsPerPage.innerHTML = '';

        for (i = 1; i <= totalItems/5+1; i++) {
            option = document.createElement('option');
            option.value = i*5;
            option.textContent = i*5;
            itemsPerPage.appendChild(option);
        }
    }

    function updateCurrentPageDisplay(){
        displayPage.innerText='Page '+  currentPage + '/' + totalPages;
    }

    function prevPage(){
        if (page > 1){
            page--;
        }
        loadProducts(page,limit);
    }

    function nextPage(){
        if (page < totalPages){
            page++;
        }
        else{
            page=1;
        }
        loadProducts(page,limit);
    }

    function loadProducts(page, limit) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', '/?page=' + page + '&limit=' + limit);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function () {
            const data = JSON.parse(this.responseText);
            currentPage=data.currentPage;
            totalPages = data.totalPages;
            totalItems = data.totalItems;
            pagesSelection(pageSelector, totalPages);

            if (totalItems !== lastTotalItems){
                limitSelection(itemsPerPage, totalItems);
                lastTotalItems = totalItems;
            }

            renderTableData(data.entries);

            // testing
            console.log(data.entries[0].name);
            name = data.entries[0].name;
            words = name.split(" ");
            console.log(words);
            searchDict = new Map();
            for (i = 0; i < data.entries.length; i++){
                name = data.entries[i].name;
                words = name.split(" ");
                id=data.entries[i].id;
                searchDict.set(id, words);
                console.log(data.entries[i].name);
            }
            console.log(searchDict);
        };
        xhr.send();
    }

    tbody = document.getElementById('productsBody');

    function addCell(currentRow, content){
        td = document.createElement('td');
        if (content instanceof Node){
            td.appendChild(content);
        }else {
            td.textContent = content;
        }
        currentRow.appendChild(td);
    }

    function renderTableData(dbEntries){
        tbody.innerHTML = '';

        dbEntries.forEach(entry => {
            currentRow = document.createElement('tr');

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'checkboxes';
            checkbox.value = entry.id;
            checkbox.addEventListener('change', updateOptions)

            const name = document.createElement('a');
            name.textContent = entry.name;
            name.href = 'product?id=' + entry.id;

            let img = '';
            if (entry.image_path){
                img = document.createElement('img');
                img.src = '/uploads/' + entry.image_path;
                img.width = 60;
                img.alt = 'No photo for this product'
            }

            addCell(currentRow, checkbox);
            addCell(currentRow, name);
            addCell(currentRow, entry.description);
            addCell(currentRow, img);
            addCell(currentRow, entry.price + ' RON');
            addCell(currentRow, entry.stock_status == 1 ? 'In stock' : 'Out of stock');
            addCell(currentRow, entry.availability_date);

            tbody.appendChild(currentRow);
        });

        selectAll.checked = false;
        updateOptions();
        updateCurrentPageDisplay()
    }

    loadProducts(page, limit);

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
        const currentCheckboxes = document.querySelectorAll('.checkboxes');
        hasChecked = false;

        for (const checkbox of currentCheckboxes){
            if (checkbox.checked) {
                hasChecked = true;
                break;
            }
        }

        options.forEach(option => {
            option.hidden = !hasChecked;
        });
        separators[1].hidden = !hasChecked;
    }

    // select_all functionality
    const selectAll = document.getElementById('selectAll');

    selectAll.addEventListener('change', () =>{
        const currentCheckboxes = document.querySelectorAll('.checkboxes');
        currentCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });

        updateOptions();
    })
    updateOptions();

</script>

