deleteButton = document.getElementById("delete");
productId = document.getElementById("productId");

deleteButton.addEventListener("click", deleteProduct);

function deleteProduct(event){
    event.preventDefault();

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
    req.send('_method=DELETE&id=' + productId.value);
}