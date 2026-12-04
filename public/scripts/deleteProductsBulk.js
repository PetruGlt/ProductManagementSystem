deleteButton = document.getElementById("delete");
currentCheckboxes = document.getElementsByClassName("checkboxes");

modal = document.getElementById("deleteModal");
modalContent= document.querySelectorAll(".modal-content p");
closeModal = document.getElementById("closeModal");
cancelDelete=document.getElementById("cancelDelete");
confirmDelete = document.getElementById("confirmDelete");

confirmDelete.addEventListener("click", deleteProductsBulk);

deleteButton.addEventListener("click", function (event) {
    event.preventDefault();
    modal.style.display = "block";
    modalContent[0].innerHTML = "Are you sure you want to delete "+ getSelectedProducts().length+" products?";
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

function getSelectedProducts() {
    ids = [];

    for (checkbox of currentCheckboxes) {
        if(checkbox.checked) {
            ids.push(checkbox.value);
        }
    }
    return ids;
}

function deleteProductsBulk(){
    ids = getSelectedProducts();

    const req = new XMLHttpRequest();

    req.open('POST', '/product');
    req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    req.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    req.onload = function () {
        hideModal();
        if (this.status == 200){
            loadProducts(page,limit);
            showSnackbar(ids.length + (ids.length == 1 ? " product deleted successfully" : " products deleted successfully"));
        }else{
            alert("Could not delete selected products");
        }
    };
    req.send('_method=DELETE&ids=' + ids.join(','));
}

function showSnackbar(message){
    const snackbar = document.getElementById("snackbar");
    snackbar.textContent = message;
    snackbar.classList.add('show');

    setTimeout(function() {
        snackbar.className = snackbar.className.replace('show', '');
    }, 3000);
}
