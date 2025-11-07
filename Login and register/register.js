
function error(Id, Msg) {
    document.getElementById(Id).innerHTML = Msg;

}
function validateform() {
    let name = document.form.name.value.trim();
    let email = document.form.email.value.trim();
    let password = document.form.password.value.trim();
    let repassword = document.form.repassword.value.trim();

    let name_error = email_error = password_error = repassword_error = true;
    
    if (name == "") {
        error("name_error", "This field is mandatory")
    }
    else {
        let regex = /^[a-zA-Z\s]+$/;

        if (regex.test(name) === false) {
            error("name_error", "Enter the valid character")
        }
        else {
            error("name_error", "")
            name_error = false;


        }



    }
    if (email == "") {
        error("email_error", "This field is mandatory")
    }
    else {
        let regex1 = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

        if (regex1.test(email) === false) {
            error("email_error", "Enter the valid email address")
        }
        else {
            error("email_error", "")
            email_error = false;


        }



    }
    if (password == "") {
        error("password_error", "This field is mandatory")
    }
    else {


        if (password.length < 8) {
            error("password_error", "Password should be 8 or more than 8 characters")
        }
        else {
            error("password_error", "")
            password_error = false;


        }



    }
    if (repassword == "") {
        error("repassword_error", "This field is mandatory")
    }
    else {



        if (password != repassword) {

            error("repassword_error", "Password doesnot match")

        }



        else {
            error("repassword_error", "")
            repassword_error = false;


        }



    }

    if ((name_error || email_error || password_error || repassword_error) == true) {
        return false;
    }

}

