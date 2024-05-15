function handleSelectChange(selectElement) {
    var nameDiv = document.getElementById('NameDiv');
    var usernameDiv = document.getElementById('UsernameDiv');
    if (selectElement.value === 'Admin') {
        nameDiv.style.display = 'none';
        usernameDiv.style.display = 'block';
    } else {
        nameDiv.style.display = 'block';
        usernameDiv.style.display = 'none';
    }
}