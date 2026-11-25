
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
        if (i>10) {
            break;
        }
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