deleteButton = document.getElementById("delete");
productId = document.getElementById("productId");


modal = document.getElementById("deleteModal");
modalContent= document.querySelectorAll(".modal-content p");
closeModal = document.getElementById("closeModal");
cancelDelete=document.getElementById("cancelDelete");
confirmDelete = document.getElementById("confirmDelete");

confirmDelete.addEventListener("click", deleteProduct);

deleteButton.addEventListener("click", function (event) {
    event.preventDefault();
    modal.style.display = "block";
});

closeModal.addEventListener("click", hideModal);
cancelDelete.addEventListener("click", hideModal);

window.addEventListener("click", function(event) {
    if (event.target === modal) {
        hideModal();
    }
});
function hideModal(){
    modal.style.display = "none";
}


function deleteProduct(event){
    event.preventDefault();

    const req = new XMLHttpRequest();

    req.open('POST', '/product');
    req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    req.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    req.onload = function () {
        hideModal();
        if (this.status == 200){
            window.location= '/';
        }else{
            alert("Could not delete this product");
        }
    };
    req.send('_method=DELETE&id=' + productId.value);
}