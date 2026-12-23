function validateRegistration() {
    var fields = [
        [
            'fullname',
            'fullnameErr',
            (v) => /^[A-Za-z][A-Za-z .\'-]{2,99}$/.test(v),
            'Enter a valid full name (at least 3 characters).',
        ],
        [
            'email',
            'emailErr',
            (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v),
            'Enter a valid email address.',
        ],
        [
            'number',
            'numberErr',
            (v) => /^[0-9]{11}$/.test(v),
            'Phone number must contain exactly 11 digits.',
        ],
        [
            'employeeid',
            'employeeidErr',
            (v) => /^[A-Za-z0-9-]{2,60}$/.test(v),
            'Employee ID must contain 2-60 letters, numbers or hyphens.',
        ],
        [
            'orgname',
            'orgnameErr',
            (v) => v.length > 0 && v.length <= 150,
            'Organization name is required.',
        ],
        [
            'orgtype',
            'orgtypeErr',
            (v) => ['school', 'college', 'university'].includes(v),
            'Choose an organization type.',
        ],
        [
            'designation',
            'designationErr',
            (v) => v.length > 0 && v.length <= 100,
            'Designation is required.',
        ],
        [
            'orgaddress',
            'orgaddressErr',
            (v) => v.length > 0 && v.length <= 1000,
            'Organization address is required.',
        ],
    ];
    var valid = true;
    fields.forEach(function (rule) {
        var field = document.getElementById(rule[0]);
        var value = field.value.trim();
        var error = document.getElementById(rule[1]);
        error.textContent = rule[2](value) ? '' : rule[3];
        if (error.textContent) valid = false;
    });
    var file = document.getElementById('document');
    var fileError = document.getElementById('documentErr');
    if (!file.files.length) {
        fileError.textContent = 'Authorization document is required.';
        valid = false;
    } else {
        var f = file.files[0];
        if (
            !['application/pdf', 'image/jpeg', 'image/png'].includes(f.type) ||
            f.size > 5 * 1024 * 1024
        ) {
            fileError.textContent = 'Choose a PDF, JPG or PNG file up to 5 MB.';
            valid = false;
        } else fileError.textContent = '';
    }
    var pass = document.getElementById('pass').value;
    var confirm = document.getElementById('cpass').value;
    document.getElementById('passErr').textContent =
        pass.length < 8 || !/[0-9]/.test(pass)
            ? 'Password must contain at least 8 characters and one number.'
            : '';
    document.getElementById('cpassErr').textContent =
        confirm !== pass || confirm === '' ? 'Passwords must match.' : '';
    if (
        document.getElementById('passErr').textContent ||
        document.getElementById('cpassErr').textContent
    )
        valid = false;
    document.getElementById('rdErr').textContent = document.getElementById('rd')
        .checked
        ? ''
        : 'You must agree to the terms and conditions.';
    if (document.getElementById('rdErr').textContent) valid = false;
    return valid;
}
