
function validateSignup(){
  let l_name = document.getElementById("lastname").value;
  if(doneFName && doneLName && doneEmail && donePass && doneCPass && donePhone){
    document.getElementById("submit-btn").disabled=false;

  }
}
let donePass = false;
let doneCPass = false;
let doneEmail = false;
let donePhone = false;
let  doneFName = false;
let  doneLName = false;
function onblurFName(){
  let f_name = document.getElementById("firstname").value;
  if(f_name.length < 3){
    document.getElementById('firstname-response').innerHTML="Input Valid First Name";
  }
  else{
    document.getElementById('firstname-response').innerHTML="";
    doneFName = true;
  }

}
function onblurLName(){
  let l_name = document.getElementById("lastname").value;
  if(l_name.length < 3){
    document.getElementById('lastname-response').innerHTML="Input Valid Last Name";
  }
  else{
    document.getElementById('lastname-response').innerHTML="";
    doneLName = true;
  }

}
function onblurEmail(){
    let email = document.getElementById("email").value;
    if (email==""){
      document.getElementById("email-response").innerHTML="Field cannot be empty";
    }
    else if(email.indexOf('@')==-1||email.indexOf('.')==-1){
      document.getElementById("email-response").innerHTML="Input a valid email";
    }
    else{
      document.getElementById("email-response").innerHTML="";
      doneEmail = true;
      validateSignup();
    }
  }
  function onblurPass(){
    let pass = document.getElementById('password').value;
    if (pass == "" || pass.length < 4) {
      document.getElementById("password-response").innerHTML="Password Cannot Be Less than 4 digits";

    } else {
      document.getElementById("password-response").innerHTML="";
      donePass = true;
      validateSignup();
    }
  }
  function onblurCPass(){
    let pass = document.getElementById('password').value;
    let cpass = document.getElementById('cpassword').value;
    if(pass==""){
      document.getElementById('cpassword-response').innerHTML= "Fill In the Passsword Field";
    }
    else if(cpass!=pass){
      document.getElementById('cpassword-response').innerHTML= "Passwords Don't Match";
    }
    else{
      document.getElementById('cpassword-response').innerHTML= "";
      doneCPass = true;
      validateSignup();

    }
  }
  function onblurPhone(){
    let phoneNumber = document.getElementById('phone-number').value;

    if (phoneNumber.length < 10) {
      document.getElementById('phone-number-response').innerHTML= "Phone Number cannot be less than 10 digits";
    } else {
      document.getElementById('phone-number-response').innerHTML= "";
      donePhone = true;
      validateSignup();

    }
  }
  function passwordView(){
    let x = document.getElementById('password');
    let y = document.getElementById('toggle-password');
    if(x.type === 'password'){
      x.type = 'text';
      y.classList.replace('fa-eye-slash', 'fa-eye');
    }
    else{
      x.type = 'password';
      y.classList.replace('fa-eye', 'fa-eye-slash');
    }
  }
  function passwordCView(){
    let x = document.getElementById('cpassword');
    let y = document.getElementById('toggle-cpassword');
    if(x.type === 'password'){
      x.type = 'text';
      y.classList.replace('fa-eye-slash', 'fa-eye');
    }
    else{
      x.type = 'password';
      y.classList.replace('fa-eye', 'fa-eye-slash');
    }
  }