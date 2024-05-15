function handleRemoveSelectChange(selectElement) {
    var categoryDiv = document.getElementById('RemoveCategory');
    var conditionDiv = document.getElementById('RemoveCondition');
    var sizeDiv = document.getElementById('RemoveSize');
    var usernameDiv = document.getElementById('RemoveUsernameDiv');
    categoryDiv.style.display = 'none';
    conditionDiv.style.display = 'none';
    sizeDiv.style.display = 'none';
    usernameDiv.style.display = 'none';
    if (selectElement.value === 'Admin' || selectElement.value === 'User') {
        usernameDiv.style.display = 'block';
    } else if (selectElement.value === 'Category') {
        categoryDiv.style.display = 'block';
    } else if (selectElement.value === 'Condition') {
        conditionDiv.style.display = 'block';
    } else if (selectElement.value === 'Size') {
        sizeDiv.style.display = 'block';
    }
}