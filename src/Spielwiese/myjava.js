var request = new XMLHttpRequest();
function requestData(){
    request.open("GET", "json.php");
    request.onreadystatechange = processdata;
    request.send();

}
function processdata() {
    if (request.readyState == 4) {
        console.log("Status-Code: ", request.status);
        if (request.status == 200 || request.status == 0) {
            if (request.responseText != null) {
                console.log("Antwort von server: ", request.responseText);

                var obj = JSON.parse(request.responseText);

                var ausgabe = document.getElementById("ausgabe");
                ausgabe.innerHTML = "";

                var nameP = document.createElement("p");
                nameP.textContent = "Name: " + obj.name;
                ausgabe.appendChild(nameP);

                var alterP = document.createElement("p");
                alterP.textContent = "Alter: " + obj.alter;
                ausgabe.appendChild(alterP);

            } else {
                console.error("Dokument ist leer");
            }
        } else {
            console.error("Übertragung fehlgeschlagen");
        }
    }
}
