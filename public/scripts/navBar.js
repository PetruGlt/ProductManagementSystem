// search bar update on button click logic
const searchBar = document.getElementById('searchBar');
const separators = document.querySelectorAll('.separatorNavbar');
const searchButton = document.getElementById('searchButton');
const homeButton = document.getElementById('homeButton');

homeButton.hidden = true;
separators[0].hidden = true;
searchBar.hidden = true;

searchBar.addEventListener('change', function(){
    searchKeyword = searchBar.value.trim().toLowerCase();
    page = 1;
    loadProducts(page, limit);
});

searchButton.addEventListener('click', () => {
    separators[0].hidden = !separators[0].hidden;
    searchBar.hidden = !searchBar.hidden;

    if (!searchBar.hidden) {
        searchBar.focus();
    }
    else if (searchKeyword !== ''){
        searchBar.value = '';
        searchKeyword = '';
        page=1;
        loadProducts(page, limit);
    }
});



// options (delete, edit) buttons appear on selecting at least one product
const checkboxes = document.querySelectorAll('.checkboxes');
editOption=document.getElementById("edit");
deleteOption=document.getElementById("delete");

editOption.hidden = true;

function updateOptions() {
    const currentCheckboxes = document.querySelectorAll('.checkboxes');
    hasChecked = false;

    for (const checkbox of currentCheckboxes){
        if (checkbox.checked) {
            hasChecked = true;
            break;
        }
    }

    deleteOption.hidden = !hasChecked;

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