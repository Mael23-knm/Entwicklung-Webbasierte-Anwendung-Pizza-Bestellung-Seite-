"use strict";

window.addEventListener("load", ()=>{
    init();
    polling();
});

var request  = new XMLHttpRequest();


function polling(){
    window.setInterval(requestData,2000);
}

function requestData(){
    request.open("GET", "KundenStatus.php");// URL für HTTP-GET
    request.onreadystatechange = processData; // callback zuordnen 
    request.send(null); //  request abschicken 
}
function processData(){
    if(request.readyState === 4){
        if(request.status === 200) {
             if(request.responseText != null)
                 process(request.responseText);
             else console.error("Dokument ist leer");
        }
         else console.error("Uebertragung fehlgeschlagen");
    }else;
}
function process(data) {
    // Beispiel: Einfach in die Konsole schreiben
    console.log("Serverantwort:", data);

    // Du kannst die Antwort auch als JSON parsen und anzeigen:
    try {
        const statusData = JSON.parse(data);
        // Hier z. B. DOM aktualisieren:
        // document.getElementById("statusfeld").textContent = statusData.status;
    } catch (e) {
        console.error("Ungültiges JSON:", data);
    }
}


function init() {
    const warenkorb = document.querySelector("select[name='selectedPizzas[]']");
    const gesamtpreisAnzeige = document.getElementById("totalPrice");
    const bestellButton = document.querySelector("input[type='submit']");
    const adresseInput = document.querySelector("input[name='adresse']");
    const loeschenButton = document.getElementById("removeSelected");
    const alleLoeschenButton = document.querySelector("input[type='reset']");
    const pizzaBilder = document.querySelectorAll("#pizzaMenu img");

    let gesamtpreis = 0;

    pizzaBilder.forEach(bild => {
        bild.addEventListener("click", () => pizzaHinzufuegen(bild));
    });

    loeschenButton.addEventListener("click", () => ausgewählteLoeschen());
    alleLoeschenButton.addEventListener("click", () => allesLoeschen());
    adresseInput.addEventListener("input", pruefeBestellButton);
    document.querySelector("form").addEventListener("submit", () => alleAuswählen());

    pruefeBestellButton();

    function pizzaHinzufuegen(bild) {
        const name = bild.dataset.pizzaName;
        const preis = parseFloat(bild.dataset.pizzaPrice);
        const id = bild.id;

        const option = document.createElement("option");
        option.textContent = `${name} - ${preis.toFixed(2)} €`;
        option.value = id;
        option.dataset.preis = preis;

        warenkorb.appendChild(option);

        gesamtpreis += preis;
        aktualisiereGesamtpreis();
        pruefeBestellButton();
    }

    function ausgewählteLoeschen() {
        Array.from(warenkorb.selectedOptions).forEach(opt => {
            gesamtpreis -= parseFloat(opt.dataset.preis);
            warenkorb.removeChild(opt);
        });
        aktualisiereGesamtpreis();
        pruefeBestellButton();
    }

    function allesLoeschen() {
        Array.from(warenkorb.options).forEach(opt => {
            gesamtpreis -= parseFloat(opt.dataset.preis);
        });
        warenkorb.innerHTML = "";
        aktualisiereGesamtpreis();
        pruefeBestellButton();
    }

    function aktualisiereGesamtpreis() {
        gesamtpreisAnzeige.textContent = `${gesamtpreis.toFixed(2)} €`;
        document.getElementById("hiddenTotalPrice").value = gesamtpreis.toFixed(2);
    }

    function pruefeBestellButton() {
        const adresse = adresseInput.value.trim();
        bestellButton.disabled = warenkorb.options.length === 0 || adresse === "";
    }

    function alleAuswählen() {
        Array.from(warenkorb.options).forEach(opt => opt.selected = true);
    }
}
