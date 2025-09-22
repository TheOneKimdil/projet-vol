function valideform(){
    // let ch=document.getElementById("cin").value
    // let res=ch.includes("kim")
    // if (!res) {
    //     alert("inclurer kim")
    //     return false
    // }
    
    let pwd=document.getElementById("psw").value;
    
    if (pwd.length<8){
        alert("le mot de passe est inferieur a 8");
        return false;
    }
    let mail=document.getElementById("mail").value;
    let resultat=mail.includes("@");
    if (!resultat){
        alert("@ n'existe pas");
        return false;
    }
    return true;

}
function date(){
    let dj = new Date();
    let dn = document.getElementById("dnaissance").value;
    let dn1 = new Date(dn);
    let dnv = new Date(dn1.toUTCString());
    let diffD = dj.getTime() - dnv.getTime();
    let diff_year = dj.getFullYear() - dnv.getFullYear();
    alert("L'Age: " +(diffD / (1000*3600*24)));
}