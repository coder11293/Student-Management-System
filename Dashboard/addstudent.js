function printerror(Id, Msg) {
    document.getElementById(Id).innerHTML = Msg;
}

function validform() {
    let name = document.FORM.name.value.trim();
    let gname = document.FORM.g_name.value.trim();
    let email = document.FORM.email.value.trim();
    let pnumber = document.FORM.p_number.value.trim();
    let add1 = document.FORM.address.value.trim();
    let dob12 = document.FORM.dob.value.trim();
    let class12 = document.FORM.class.value.trim();
   

    



    let name_error = gname_error = email_error = pnumber_error = add1_error = dob_error = class_error  = true;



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


    //======================gudardian number =====================//
    if (gname == "") {
        printerror("gname_error", "This field is mandatory");

    }
    else {
        var regex = /^[a-zA-Z\s]+$/;
        if (regex.test(gname) === false) {
            printerror("gname_error", "enter valid character");

        }
        else if (gname.length <= 2) {
            printerror("gname_error", "enter full name");

        }
        else if (gname.length >= 20) {
            printerror("gname_error", "name not valid");

        }
        else {
            printerror("gname_error", "");
            gname_error = false;

        }

    }



    // ====================== e-mail validation ================================


    if (email == "") {
        printerror("email_error", "This field is mandatory")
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







    //=========================address=================

    if (add1 == "") {
        printerror("add1_error", "This field is mandatory")
    }

   else if (add1 <= 5) {
        printerror("add1_error", "address should be more than 5 character")

    }
    else {
        printerror("add1_error", "")
        add1_error = false;
    }


    //=======================================Date of birth============================/////

    if (dob12 == "") {
        printerror("dob_error", "This field is mandatory")
    }
    else {
        printerror("dob_error", "")
        dob_error = false;
    }
       ///==================class====================================================
    if (class12 == "") {
        printerror("class_error", "This field is mandatory")
    }
    else {
        printerror("class_error", "")
        class_error = false;
    }







////////////gender////////////////

  

    if ((name_error || gname_error  || email_error || pnumber_error || add1_error ||dob_error || class_error  ) == true)
     {
        return false;
    }

}









