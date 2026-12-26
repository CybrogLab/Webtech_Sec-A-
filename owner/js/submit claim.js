const form = document.getElementById("claimForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const itemid = document.getElementById("itemid").value.trim();
    const proof = document.getElementById("proof").value;
    const information = document.getElementById("information").value.trim();

    const itemidError = document.getElementById("itemidError");
    const proofError = document.getElementById("proofError");
    const informationError = document.getElementById("informationError");
    const message = document.getElementById("message");

    itemidError.innerHTML = "";
    proofError.innerHTML = "";
    informationError.innerHTML = "";
    message.innerHTML = "";

    if (itemid == "" && proof == "" && information == "") {

        message.style.color = "red";
        message.innerHTML = "All fields must be filled out";
        return;
    }

    function validateItemName() {
        if (itemid == "") {
            itemidError.innerHTML = "Found item name is required";
            itemidError.style.color = "red";
        }
        else if (!/^[A-Za-z ]+$/.test(itemid)) {
            itemidError.innerHTML = "Found item name should contain only letters";
            itemidError.style.color = "red";
        }
    }

    function validateProof() {
        if (proof == "") {
            proofError.innerHTML = "Proof of ownership is required";
            proofError.style.color = "red";
        }
    }

    function validateInformation() {
        if (information == "") {
            informationError.innerHTML = "Additional information is required";
            informationError.style.color = "red";
        }
    }

    validateItemName();
    validateProof();
    validateInformation();

    if (
        itemid == "" || !/^[A-Za-z ]+$/.test(itemid) ||
        proof == "" ||
        information == ""
    ) {
        message.style.color = "red";
        message.innerHTML = "Please correct the errors above";
    }
    else {
        message.style.color = "green";
        message.innerHTML = "Claim Submitted Successfully!";
    }

});