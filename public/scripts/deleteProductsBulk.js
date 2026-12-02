deleteButton = document.getElementById("delete");
currentCheckboxes = document.getElementsByClassName("checkboxes");
deleteButton.addEventListener("click", deleteProductsBulk);

function getSelectedProducts() {
    ids = [];

    for (checkbox of currentCheckboxes) {
        if(checkbox.checked) {
            ids.push(checkbox.value);
        }
    }
    return ids;
}

function deleteProductsBulk(event){
    event.preventDefault();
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
