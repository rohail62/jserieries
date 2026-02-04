function signUp(){
let name = document.getElementById("name").value;
let email = document.getElementById("email").value;
let password = document.getElementById("password").value;
let emailPattern = /^[a-zA-Z0-9]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
let passwordPattern = /^[0-9]{5,10}$/;
if(name === " " || email === " " || password === ""){
    alert("Please Fill ALL The Fields")
    return false
}else if(!emailPattern.test(email)){
    alert("Please Enter a Valid Email Address")
    return false
}else if(!passwordPattern.test(password)){
    alert("Password must be 5 to 10 digits long and contain only numbers")
       return false
}else{
    return true
}

}