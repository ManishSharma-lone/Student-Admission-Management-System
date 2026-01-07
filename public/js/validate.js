function validate(e) {
    let error = false;
    let form = document.getElementById("studentForm");

    let name = form.elements["name"].value;
    let dob = form.elements["dob"].value;
    let gender = form.elements["gender"].value;
    let classValue = form.elements["class"].value;
    let pname = form.elements["pname"].value;
    let mobile = form.elements["mobile"].value;
    let email = form.elements["email"].value;
    let address = form.elements["address"].value;
    let pschool = form.elements["pschool"].value;
    let admission_date = form.elements["admission_date"].value; 

    let nameError = document.getElementById("nameerror");
    let dobError = document.getElementById("doberror");
    let genderError = document.getElementById("gendererror");
    let classError = document.getElementById("classerror");
    let pnameError = document.getElementById("pnameerror");
    let mobileError = document.getElementById("mobileerror");
    let emailError = document.getElementById("emailerror");
    let addressError = document.getElementById("addresserror");
    let pschoolError = document.getElementById("pschoolerror"); 
    let admissionError = document.getElementById("admissionerror");


    if (name === "") {
        nameError.innerHTML = "Full name is required";
        error = true;
    } else {
        nameError.innerHTML = "";
    }

    let maxDate = new Date();
    let minDate = new Date("1970-01-01");
    let givenDate = new Date(dob);
    if (dob === "") {
        dobError.innerHTML = "Date of birth is required";
        error = true;
    } else if (givenDate > maxDate || givenDate < minDate) {
        dobError.innerHTML = "Please enter a valid DOB";
        error = true;
    } else {
        dobError.innerHTML = "";
    }

    if (!gender) {
        genderError.innerHTML = "Gender is required";
        error = true;
    } else {
        genderError.innerHTML = "";
    }

    if (classValue === "") {
        classError.innerHTML = "Class is required";
        error = true;
    } else {
        classError.innerHTML = "";
    }

    if (pname === "") {
        pnameError.innerHTML = "Parent name is required";
        error = true;
    } else {
        pnameError.innerHTML = "";
    }

    let mobRegx = /^[6-9][0-9]{9}$/;
    if (mobile === "") {
        mobileError.innerHTML = "Mobile number is required";
        error = true;
    } else if (!mobRegx.test(mobile)) {
        mobileError.innerHTML = "Please enter valid 10 digit mobile number";
        error = true;
    } else {
        mobileError.innerHTML = "";
    }

    let emailRegx = /^[a-z0-9_\.]{3,}@[a-z0-9\.]{3,15}\.[a-z]{2,5}$/;
    if (email === "") {
        emailError.innerHTML = "Email is required";
        error = true;
    } else if (!emailRegx.test(email)) {
        emailError.innerHTML = "Please enter a valid email";
        error = true;
    } else {
        emailError.innerHTML = "";
    }

    if (address === "") {
        addressError.innerHTML = "Address is required";
        error = true;
    } else {
        addressError.innerHTML = "";
    }

    if (pschool === "") {
        pschoolError.innerHTML = "Previous school is required";
        error = true;
    } else {
        pschoolError.innerHTML = "";
    }

    if (admission_date === "") {
        admissionError.innerHTML = "Admission date is required";
        error = true;
    } else {
        admissionError.innerHTML = "";
    }

    if (error) {
        e.preventDefault();
        return false;
    }

    return true;
}
