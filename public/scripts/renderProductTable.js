var searchDict = new Map();
var searchKeyword ='';

function loadProducts(page, limit) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '/?page=' + page + '&limit=' + limit + '&search=' + encodeURIComponent(searchKeyword));
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.onload = function () {
        const data = JSON.parse(this.responseText);
        currentPage=data.currentPage;
        totalPages = data.totalPages;
        totalItems = data.totalItems;

        page = currentPage;
        pagesSelection(pageSelector, totalPages);

        if (totalItems !== lastTotalItems){
            limitSelection(itemsPerPage, totalItems);
            lastTotalItems = totalItems;
        }
        renderTableData(data.entries);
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

    if (dbEntries.length === 0){
        row = document.createElement('tr');
        const emptyCell = document.createElement('td');
        emptyCell.colSpan = '7';
        emptyCell.textContent = 'No products found.';
        row.appendChild(emptyCell);
        tbody.appendChild(row);
    }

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