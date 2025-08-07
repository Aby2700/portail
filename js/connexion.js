function controleSaisie(){
    const email = document.getElementById('email').value;
    const password  = document.getElementById('password').value;
    const erreuremail = document.getElementById('erroremail');
    const erreurpassword = document.getElementById('errorpassword');
    var valide = true;

    const emailRegex = /^[^\s@]+@ugb\.edu\.sn$/;
    

    
    if (email === "") {
        erreuremail.innerHTML = "L'adresse email ne doit pas être vide.";
        valide = false;
    } else {
        if (!emailRegex.test(email)) {
            erreuremail.innerHTML = "L'adresse email doit être au format XXXX@ugb.edu.sn.";
            valide = false;
        } else {
            erreuremail.innerHTML = ""; 
        }
    }

    
    if (password === "") {
        erreurpassword.innerHTML = "Le mot de passe ne doit pas être vide.";
        valide = false;
    } else {
         
        erreurpassword.innerHTML = "";

    }

    return valide; 
}
