function printerror(Id, Msg) {
    document.getElementById(Id).innerHTML = Msg;
}

function validform() {
    let name = document.FORM.name.value.trim();
    let email = document.FORM.email.value.trim();
    let pnumber = document.FORM.number.value.trim();
    let file = document.FORM.file.value.trim();




    let name_error = email_error = pnumber_error = img_error = true;



    //    ===================== name validation ============================
    if (name == "") {
        printerror("name_error", "This field is mandatory");

    }
    else {
        var regex = /^[a-zA-Z\s]+$/;
        if (regex.test(name) === false) {
            printerror("name_error", "enter valid character");

        }
        else if (name.length <= 2) {
            printerror("name_error", "enter full name");

        }
        else if (name.length >= 20) {
            printerror("name_error", "name not valid");

        }
        else {
            printerror("name_error", "");
            name_error = false;

        }

    }



    // ====================== e-mail validation ================================


    if (email == "") {
        printerror("email_error", "This field is mandatory");
    }
    else {
        var regress = /^\S+@\S+\.\S+$/;

        if (regress.test(email) === false) {
            printerror("email_error", "enter valid email address")
        }
        else {
            printerror("email_error", "")
            email_error = false;
        }

    }



    // ====================== phonenumber validation========================

    if (pnumber == "") {
        printerror("pnumber_error", "This field is mandatory")
    }
    else {
        var regex = /^[1-9]\d{9}$/;
        if (regex.test(pnumber) === false) {
            printerror("pnumber_error", "phonenumber must be of 10 digits")
        }
        else {
            printerror("pnumber_error", "")
            pnumber_error = false;
        }
    }
    if (file == "") {
        printerror("img_error", "image not selected")
    }
    else {
        printerror("img_error", "")
        img_error = false;
    }

    if ((name_error || email_error || pnumber_error || img_error) == true) {
        return false;
    }

}



















  


