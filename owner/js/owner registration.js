const form = document.getElementById("ownerForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const fname = document.getElementById("fname").value.trim();
    const email = document.getElementById("email").value.trim();
    const pn = document.getElementById("pn").value.trim();
    const country = document.getElementById("country").value;
    const city = document.getElementById("city").value.trim();
    const pp = document.getElementById("pp").value;
    const pass = document.getElementById("pass").value;
    const conpass = document.getElementById("conpass").value;
    const tc = document.getElementById("tc").checked;

    const fnameError = document.getElementById("fnameError");
    const emailError = document.getElementById("emailError");
    const pnError = document.getElementById("pnError");
    const countryError = document.getElementById("countryError");
    const cityError = document.getElementById("cityError");
    const ppError = document.getElementById("ppError");
    const passError = document.getElementById("passError");
    const conpassError = document.getElementById("conpassError");
    const tcError = document.getElementById("tcError");
    const message = document.getElementById("message");

    fnameError.innerHTML = "";
    emailError.innerHTML = "";
    pnError.innerHTML = "";
    countryError.innerHTML = "";
    cityError.innerHTML = "";
    ppError.innerHTML = "";
    passError.innerHTML = "";
    conpassError.innerHTML = "";
    tcError.innerHTML = "";
    message.innerHTML = "";

    if (fname == "" && email == "" && pn == "" &&
        country == "" && city == "" && pp == "" &&
        pass == "" && conpass == "" && tc == false) {

        message.style.color = "red";
        message.innerHTML = "All fields must be filled out";
        return;
    }

    function validateName() {
        if (fname == "") {
            fnameError.innerHTML = "Full name is required";
            fnameError.style.color = "red";
        }
        else if (!/^[A-Za-z ]+$/.test(fname)) {
            fnameError.innerHTML = "Name should contain only letters";
            fnameError.style.color = "red";
        }
    }

    function validateEmail() {
        if (email == "") {
            emailError.innerHTML = "Email address is required";
            emailError.style.color = "red";
        }
        else if (!email.includes("@")) {
            emailError.innerHTML = "Email must contain @ symbol";
            emailError.style.color = "red";
        }
        else if (!email.includes(".")) {
            emailError.innerHTML = "Email must contain dot (.)";
            emailError.style.color = "red";
        }
        else if (email.indexOf(".") < email.indexOf("@")) {
            emailError.innerHTML = "Dot cannot be before @ symbol";
            emailError.style.color = "red";
        }
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            emailError.innerHTML = "Enter a valid email address";
            emailError.style.color = "red";
        }
    }

    function validatePhone() {
        if (pn == "") {
            pnError.innerHTML = "Phone number is required";
            pnError.style.color = "red";
        }
        else if (!/^[0-9]+$/.test(pn)) {
            pnError.innerHTML = "Phone number should contain only numbers";
            pnError.style.color = "red";
        }
        else if (!/^01[3-9]\d{8}$/.test(pn)) {
            pnError.innerHTML = "Enter a valid 11 digit phone number";
            pnError.style.color = "red";
        }
    }

    function validateCountry() {
        if (country == "") {
            countryError.innerHTML = "Please select your country";
            countryError.style.color = "red";
        }
    }

    function validateCity() {
        if (city == "") {
            cityError.innerHTML = "City is required";
            cityError.style.color = "red";
        }
        else if (!/^[A-Za-z ]+$/.test(city)) {
            cityError.innerHTML = "City should contain only letters";
            cityError.style.color = "red";
        }
    }

    function validateProfilePic() {
        if (pp == "") {
            ppError.innerHTML = "Profile picture is required";
            ppError.style.color = "red";
        }
        else if (!/\.(jpg|jpeg|png)$/i.test(pp)) {
            ppError.innerHTML = "Only JPG, JPEG or PNG files are allowed";
            ppError.style.color = "red";
        }
    }

    function validatePassword() {
        if (pass == "") {
            passError.innerHTML = "Password is required";
            passError.style.color = "red";
        }
        else if (pass.length < 6) {
            passError.innerHTML = "Password must contain at least 6 characters";
            passError.style.color = "red";
        }
        else if (!/[0-9]/.test(pass)) {
            passError.innerHTML = "Password must contain at least one number";
            passError.style.color = "red";
        }
    }

    function validateConfirmPassword() {
        if (conpass == "") {
            conpassError.innerHTML = "Confirm password is required";
            conpassError.style.color = "red";
        }
        else if (pass !== conpass) {
            conpassError.innerHTML = "Passwords do not match";
            conpassError.style.color = "red";
        }
    }

    function validateTerms() {
        if (tc == false) {
            tcError.innerHTML = "You must agree to the terms and conditions";
            tcError.style.color = "red";
        }
    }

    validateName();
    validateEmail();
    validatePhone();
    validateCountry();
    validateCity();
    validateProfilePic();
    validatePassword();
    validateConfirmPassword();
    validateTerms();

    if (
        fname == "" || !/^[A-Za-z ]+$/.test(fname) ||
        email == "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ||
        pn == "" || !/^01[3-9]\d{8}$/.test(pn) ||
        country == "" ||
        city == "" || !/^[A-Za-z ]+$/.test(city) ||
        pp == "" || !/\.(jpg|jpeg|png)$/i.test(pp) ||
        pass == "" || pass.length < 6 || !/[0-9]/.test(pass) ||
        conpass == "" || pass !== conpass ||
        tc == false
    ) {
        message.style.color = "red";
        message.innerHTML = "Please correct the errors above";
    }
    else {
        message.style.color = "green";
        message.innerHTML = "Registration Successful!";
    }

});