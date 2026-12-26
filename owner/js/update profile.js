const editBtns = document.querySelectorAll("button[type='button']");

editBtns[0].addEventListener("click", function() {
    document.getElementById("fname").disabled = false;
});

editBtns[1].addEventListener("click", function() {
    document.getElementById("email").disabled = false;
});

editBtns[2].addEventListener("click", function() {
    document.getElementById("pn").disabled = false;
});

editBtns[3].addEventListener("click", function() {
    document.getElementById("country").disabled = false;
});

editBtns[4].addEventListener("click", function() {
    document.getElementById("city").disabled = false;
});

editBtns[5].addEventListener("click", function() {
    document.getElementById("pp").disabled = false;
});

editBtns[6].addEventListener("click", function() {
    document.getElementById("pass").disabled = false;
    document.getElementById("conpass").disabled = false;
});

const form = document.getElementById("updateForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const fnameInput = document.getElementById("fname");
    const emailInput = document.getElementById("email");
    const pnInput = document.getElementById("pn");
    const countryInput = document.getElementById("country");
    const cityInput = document.getElementById("city");
    const ppInput = document.getElementById("pp");
    const passInput = document.getElementById("pass");
    const conpassInput = document.getElementById("conpass");

    const fname = fnameInput.value.trim();
    const email = emailInput.value.trim();
    const pn = pnInput.value.trim();
    const country = countryInput.value;
    const city = cityInput.value.trim();
    const pp = ppInput.value;
    const pass = passInput.value;
    const conpass = conpassInput.value;

    const fnameError = document.getElementById("fnameError");
    const emailError = document.getElementById("emailError");
    const pnError = document.getElementById("pnError");
    const countryError = document.getElementById("countryError");
    const cityError = document.getElementById("cityError");
    const ppError = document.getElementById("ppError");
    const passError = document.getElementById("passError");
    const conpassError = document.getElementById("conpassError");
    const message = document.getElementById("message");

    fnameError.innerHTML = "";
    emailError.innerHTML = "";
    pnError.innerHTML = "";
    countryError.innerHTML = "";
    cityError.innerHTML = "";
    ppError.innerHTML = "";
    passError.innerHTML = "";
    conpassError.innerHTML = "";
    message.innerHTML = "";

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
        if (pp != "" && !/\.(jpg|jpeg|png)$/i.test(pp)) {
            ppError.innerHTML = "Only JPG, JPEG or PNG files are allowed";
            ppError.style.color = "red";
        }
    }

    function validatePassword() {
        if (pass != "") {
            if (pass.length < 6) {
                passError.innerHTML = "Password must contain at least 6 characters";
                passError.style.color = "red";
            }
            else if (!/[0-9]/.test(pass)) {
                passError.innerHTML = "Password must contain at least one number";
                passError.style.color = "red";
            }
        }
    }

    function validateConfirmPassword() {
        if (pass != "" || conpass != "") {
            if (conpass == "") {
                conpassError.innerHTML = "Confirm password is required";
                conpassError.style.color = "red";
            }
            else if (pass !== conpass) {
                conpassError.innerHTML = "Passwords do not match";
                conpassError.style.color = "red";
            }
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

    if (
        fname == "" || !/^[A-Za-z ]+$/.test(fname) ||
        email == "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ||
        pn == "" || !/^[0-9]+$/.test(pn) || !/^01[3-9]\d{8}$/.test(pn) ||
        country == "" ||
        city == "" || !/^[A-Za-z ]+$/.test(city) ||
        (pp != "" && !/\.(jpg|jpeg|png)$/i.test(pp)) ||
        (pass != "" && (pass.length < 6 || !/[0-9]/.test(pass))) ||
        ((pass != "" || conpass != "") && (conpass == "" || pass !== conpass))
    ) {
        message.style.color = "red";
        message.innerHTML = "Please correct the errors above";
    }
    else {
        fnameInput.disabled = false;
        emailInput.disabled = false;
        pnInput.disabled = false;
        countryInput.disabled = false;
        cityInput.disabled = false;
        ppInput.disabled = false;
        passInput.disabled = false;
        conpassInput.disabled = false;
        form.submit();
    }

});