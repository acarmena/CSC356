function validateForm(){
    // validate at least 1 of the form inputs (likely you should validate more than 1)

    // shortcut to the form
    let form = document.frmApp;
    // shortcut to the message div
    let divMessage = document.getElementById("divMessage");
    // name the user enter
    // the trim() method removes whitespace from both ends of a string
    let fname = form.txtfirst.value.trim();
    let lname = form.txtlast.value.trim();
    let dob = form.txtDOB.value.trim();
    let academy = form.txtAns.value.trim();
    let level = form.level.value.trim();

    // keep track of whether or not the form elements pass validation
    let isValid = true;

    // if their first & last name is less than 5 characters, then the form is not valid
    if(fname.length <5){
        divMessage.innerHTML = "Please enter a name at least 5 characters long.";
        isValid = false;}
    if(lname.length <5){
        divMessage.innerHTML = "Please enter a last name at least 5 characters long.";
        isValid = false;}
    // if this is true, then the form passed validation, otherwise the user should be given a message that their input did not validation
        return isValid;}