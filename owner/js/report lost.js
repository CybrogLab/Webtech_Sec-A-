const form = document.getElementById("lostForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const itemname = document.getElementById("itemname").value.trim();
    const category = document.getElementById("category").value;
    const description = document.getElementById("description").value.trim();
    const datelost = document.getElementById("datelost").value;
    const location = document.getElementById("location").value.trim();
    const image = document.getElementById("image").value;

    const itemnameError = document.getElementById("itemnameError");
    const categoryError = document.getElementById("categoryError");
    const descriptionError = document.getElementById("descriptionError");
    const datelostError = document.getElementById("datelostError");
    const locationError = document.getElementById("locationError");
    const imageError = document.getElementById("imageError");
    const message = document.getElementById("message");

    itemnameError.innerHTML = "";
    categoryError.innerHTML = "";
    descriptionError.innerHTML = "";
    datelostError.innerHTML = "";
    locationError.innerHTML = "";
    imageError.innerHTML = "";
    message.innerHTML = "";

    if (itemname == "" && category == "" && description == "" &&
        datelost == "" && location == "" && image == "") {

        message.style.color = "red";
        message.innerHTML = "All fields must be filled out";
        return;
    }

    function validateItemName() {
        if (itemname == "") {
            itemnameError.innerHTML = "Item name is required";
            itemnameError.style.color = "red";
        }
        else if (!/^[A-Za-z ]+$/.test(itemname)) {
            itemnameError.innerHTML = "Item name should contain only letters";
            itemnameError.style.color = "red";
        }
    }

    function validateCategory() {
        if (category == "") {
            categoryError.innerHTML = "Please select a category";
            categoryError.style.color = "red";
        }
    }

    function validateDescription() {
        if (description == "") {
            descriptionError.innerHTML = "Description is required";
            descriptionError.style.color = "red";
        }
    }

    function validateDateLost() {
        if (datelost == "") {
            datelostError.innerHTML = "Date lost is required";
            datelostError.style.color = "red";
        }
    }

    function validateLocation() {
        if (location == "") {
            locationError.innerHTML = "Location lost is required";
            locationError.style.color = "red";
        }
    }

    function validateImage() {
        if (image == "") {
            imageError.innerHTML = "Image is required";
            imageError.style.color = "red";
        }
    }

    validateItemName();
    validateCategory();
    validateDescription();
    validateDateLost();
    validateLocation();
    validateImage();

    if (
        itemname == "" || !/^[A-Za-z ]+$/.test(itemname) ||
        category == "" ||
        description == "" ||
        datelost == "" ||
        location == "" ||
        image == ""
    ) {
        message.style.color = "red";
        message.innerHTML = "Please correct the errors above";
    }
    else {
        const formData = new FormData(form);
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "../control/report_lost.php", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                itemnameError.innerHTML = data.itemnameErr || "";
                categoryError.innerHTML = data.categoryErr || "";
                descriptionError.innerHTML = data.descriptionErr || "";
                datelostError.innerHTML = data.datelostErr || "";
                locationError.innerHTML = data.locationErr || "";
                imageError.innerHTML = data.imageErr || "";
                message.innerHTML = data.message || "";
            } else {
                message.style.color = "red";
                message.innerHTML = "Error " + xhr.status;
            }
        };
        xhr.onerror = function() {
            message.style.color = "red";
            message.innerHTML = "Request failed";
        };
        xhr.send(formData);
    }

});