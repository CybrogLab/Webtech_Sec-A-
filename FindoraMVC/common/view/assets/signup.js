const role = document.getElementById('role');
function showOwnerFields() {
    const owner = role.value === 'owner';
    document.getElementById('ownerFields').hidden = !owner;
    document.getElementById('country').required = owner;
    document.getElementById('city').required = owner;
}
role.onchange = showOwnerFields;
showOwnerFields();
