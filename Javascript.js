function showSideMenu() {
    document.getElementById("sideMenu").style.display = "flex";
    document.getElementById("translucentBackground").style.display = "initial";

    /*Il seguente codice serve a posizionare i sottolineamenti animati dei bottoni
    "Chi Siamo", "Personal", "Aziende" in modo corretto. In pratica, il codice cambia il
    valore delle seguenti variabili CSS:
    "--larghezza1"
    "--sinistra1"
    "--sotto1"
    "--larghezza2"
    "--sinistra2"
    "--sotto2"
    "--larghezza3"
    "--sinistra3"
    "--sotto3".
    */

    const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
    const ChiSiamo_btnSide = ChiSiamo_btns[1];
    let W1 = ChiSiamo_btnSide.getBoundingClientRect().width;
    ChiSiamo_btnSide.style.setProperty("--larghezza1", W1+"px");
    let X1 = ChiSiamo_btnSide.getBoundingClientRect().x;
    ChiSiamo_btnSide.style.setProperty("--sinistra1", X1+"px");
    let Y1 = ChiSiamo_btnSide.getBoundingClientRect().bottom;
    ChiSiamo_btnSide.style.setProperty("--sotto1", Y1+"px");

    const Personal_btns = document.getElementsByClassName("Personal_btn");
    const Personal_btnSide = Personal_btns[1];
    let W2 = Personal_btnSide.getBoundingClientRect().width;
    Personal_btnSide.style.setProperty("--larghezza2", W2+"px");
    let X2 = Personal_btnSide.getBoundingClientRect().x;
    Personal_btnSide.style.setProperty("--sinistra2", X2+"px");
    let Y2 = Personal_btnSide.getBoundingClientRect().bottom;
    Personal_btnSide.style.setProperty("--sotto2", Y2+"px");

    const Aziende_btns = document.getElementsByClassName("Aziende_btn");
    const Aziende_btnSide = Aziende_btns[1];
    let W3 = Aziende_btnSide.getBoundingClientRect().width;
    Aziende_btnSide.style.setProperty("--larghezza3", W3+"px");
    let X3 = Aziende_btnSide.getBoundingClientRect().x;
    Aziende_btnSide.style.setProperty("--sinistra3", X3+"px");
    let Y3 = Aziende_btnSide.getBoundingClientRect().bottom;
    Aziende_btnSide.style.setProperty("--sotto3", Y3+"px");

    /*è finito il codice che tratta la posizione dei sottolineamenti animati
    dei bottoni "Chi Siamo", "Personal", "Aziende" quando il viewport width
    è inferiore a 750px.*/
};

function collapseSideMenu() {
    document.getElementById("sideMenu").style.display = "none";
    document.getElementById("translucentBackground").style.display = "none";
};

function mostraLingue() {
    const langDiv = document.getElementById("langButton");

    const langButton = langDiv.children[0];
    langButton.classList.toggle("no-border-bottom-radius");

    const languagesMenu = langDiv.children[1];
    const display = getComputedStyle(languagesMenu).display;
    if (display == "none") {
        languagesMenu.style.display = "block";
    } else {
        languagesMenu.style.display = "none";
    };

};

// Function to get the value of a query string parameter by name.
// Used to alert the successful registration of user.
function getQueryParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

/* Se non erro, il codice nella seguente funzione callback viene eseguito solo _dopo_
che sono state caricate tutte le risorse HTML, CSS & Javascript (se non specificato
altrimenti).*/

window.onload = function() {

// Check if the "success" parameter is in the query string; welcomes register user with alert.
    if (getQueryParameter("success") === "true") {
        const nome = getQueryParameter("nome");
        const cognome = getQueryParameter("cognome");
        alert("Registrazione avvenuta con successo per "+nome+" "+cognome+"!");
    }
    if (getQueryParameter("success") === "truee") {
    const nome = getQueryParameter("nome");
    const cognome = getQueryParameter("cognome");
    alert("Login avvenuto con successo per "+nome+" "+cognome+"!");
    }

    //Imposta la giusta larghezza per le immagini in questione.
    if (document.querySelectorAll('img[src="Homepage.png"]').length > 0) {
    document.querySelector('img[src="Homepage.png"]').width = document.documentElement.clientWidth;
    }
    if (document.querySelectorAll('img[src="Bancomat.png"]').length > 0) {
    document.querySelector('img[src="Bancomat.png"]').width = document.documentElement.clientWidth;
    }
    if (document.querySelectorAll('img[src="Chi siamo.png"]').length > 0) {
    document.querySelector('img[src="Chi siamo.png"]').width = document.documentElement.clientWidth;
    }
    if (document.querySelectorAll('img[src="Banner azienda.png"]').length > 0) {
    document.querySelector('img[src="Banner azienda.png"]').width = document.documentElement.clientWidth;
    }

    if (window.innerWidth <= 750) {

        setTimeout(()=>{
            let S = document.getElementById("logo").getBoundingClientRect().x;
            document.getElementById("whiteBackground").style.left = S+"px";
        },50);
    
        /*Il seguente codice serve a posizionare i sottolineamenti animati dei bottoni
        "Chi Siamo", "Personal", "Aziende" in modo corretto. In pratica, il codice cambia il
        valore delle seguenti variabili CSS:
        "--larghezza1"
        "--sinistra1"
        "--sotto1"
        "--larghezza2"
        "--sinistra2"
        "--sotto2"
        "--larghezza3"
        "--sinistra3"
        "--sotto3".
        */

        const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
        const ChiSiamo_btnSide = ChiSiamo_btns[1];
        let W1 = ChiSiamo_btnSide.getBoundingClientRect().width;
        ChiSiamo_btnSide.style.setProperty("--larghezza1", W1+"px");
        let X1 = ChiSiamo_btnSide.getBoundingClientRect().x;
        ChiSiamo_btnSide.style.setProperty("--sinistra1", X1+"px");
        let Y1 = ChiSiamo_btnSide.getBoundingClientRect().bottom;
        ChiSiamo_btnSide.style.setProperty("--sotto1", Y1+"px");

        const Personal_btns = document.getElementsByClassName("Personal_btn");
        const Personal_btnSide = Personal_btns[1];
        let W2 = Personal_btnSide.getBoundingClientRect().width;
        Personal_btnSide.style.setProperty("--larghezza2", W2+"px");
        let X2 = Personal_btnSide.getBoundingClientRect().x;
        Personal_btnSide.style.setProperty("--sinistra2", X2+"px");
        let Y2 = Personal_btnSide.getBoundingClientRect().bottom;
        Personal_btnSide.style.setProperty("--sotto2", Y2+"px");

        const Aziende_btns = document.getElementsByClassName("Aziende_btn");
        const Aziende_btnSide = Aziende_btns[1];
        let W3 = Aziende_btnSide.getBoundingClientRect().width;
        Aziende_btnSide.style.setProperty("--larghezza3", W3+"px");
        let X3 = Aziende_btnSide.getBoundingClientRect().x;
        Aziende_btnSide.style.setProperty("--sinistra3", X3+"px");
        let Y3 = Aziende_btnSide.getBoundingClientRect().bottom;
        Aziende_btnSide.style.setProperty("--sotto3", Y3+"px");

        /*è finito il codice che tratta la posizione dei sottolineamenti animati
        dei bottoni "Chi Siamo", "Personal", "Aziende" quando il viewport width
        è inferiore a 750px.*/

        } else {

            document.getElementById("whiteBackground").style.left = 0+"px";

            const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
            const ChiSiamo_btnNav = ChiSiamo_btns[0];
            let W1 = ChiSiamo_btnNav.getBoundingClientRect().width;
            ChiSiamo_btnNav.style.setProperty("--larghezza1", W1+"px");
            let X1 = ChiSiamo_btnNav.getBoundingClientRect().x;
            ChiSiamo_btnNav.style.setProperty("--sinistra1", X1+"px");
            let Y1 = ChiSiamo_btnNav.getBoundingClientRect().bottom;
            ChiSiamo_btnNav.style.setProperty("--sotto1", Y1+"px");

            const Personal_btns = document.getElementsByClassName("Personal_btn");
            const Personal_btnNav = Personal_btns[0];
            let W2 = Personal_btnNav.getBoundingClientRect().width;
            Personal_btnNav.style.setProperty("--larghezza2", W2+"px");
            let X2 = Personal_btnNav.getBoundingClientRect().x;
            Personal_btnNav.style.setProperty("--sinistra2", X2+"px");
            let Y2 = Personal_btnNav.getBoundingClientRect().bottom;
            Personal_btnNav.style.setProperty("--sotto2", Y2+"px");

            const Aziende_btns = document.getElementsByClassName("Aziende_btn");
            const Aziende_btnNav = Aziende_btns[0];
            let W3 = Aziende_btnNav.getBoundingClientRect().width;
            Aziende_btnNav.style.setProperty("--larghezza3", W3+"px");
            let X3 = Aziende_btnNav.getBoundingClientRect().x;
            Aziende_btnNav.style.setProperty("--sinistra3", X3+"px");
            let Y3 = Aziende_btnNav.getBoundingClientRect().bottom;
            Aziende_btnNav.style.setProperty("--sotto3", Y3+"px");

    }

}


/*Il seguente codice viene parsato appena l'utente scrolla.*/

window.onscroll = function() {

    /*Qui rendiamo la barra di navigazione 'sticky' (La proprietà:valore CSS position:sticky
    non l'ho usata perché è più difficile cambiare il suo posizionamento come lo volevo io).*/

    const navMenu = document.getElementById("navigationBar");
    const greyBar = document.getElementById("greyBar");
    const langButton = document.getElementById("langButton");
    if (window.pageYOffset < 10) {
        navMenu.style.position = "absolute";
        navMenu.style.top = "10px";
    }
    else {
        navMenu.style.position = "fixed";
        navMenu.style.top = "0px";
    };
    if (window.pageYOffset < 20) {
        greyBar.style.position = "absolute";
        greyBar.style.top = "100px";
        langButton.style.position = "absolute";
        langButton.style.top = "105px";
    }
    else {
        greyBar.style.position = "fixed";
        greyBar.style.top = "79px";
        langButton.style.position = "fixed";
        langButton.style.top = "84px";
    };    

    if (window.innerWidth <= 750) {
    
        /*Il seguente codice serve a posizionare i sottolineamenti animati dei bottoni
        "Chi Siamo", "Personal", "Aziende" in modo corretto. In pratica, il codice cambia il
        valore delle seguenti variabili CSS:
        "--larghezza1"
        "--sinistra1"
        "--sotto1"
        "--larghezza2"
        "--sinistra2"
        "--sotto2"
        "--larghezza3"
        "--sinistra3"
        "--sotto3".
        */

        const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
        const ChiSiamo_btnSide = ChiSiamo_btns[1];
        let W1 = ChiSiamo_btnSide.getBoundingClientRect().width;
        ChiSiamo_btnSide.style.setProperty("--larghezza1", W1+"px")
        let X1 = ChiSiamo_btnSide.getBoundingClientRect().x;
        ChiSiamo_btnSide.style.setProperty("--sinistra1", X1+"px");
        let Y1 = ChiSiamo_btnSide.getBoundingClientRect().bottom;
        ChiSiamo_btnSide.style.setProperty("--sotto1", Y1+"px");

        const Personal_btns = document.getElementsByClassName("Personal_btn");
        const Personal_btnSide = Personal_btns[1];
        let W2 = Personal_btnSide.getBoundingClientRect().width;
        Personal_btnSide.style.setProperty("--larghezza2", W2+"px");
        let X2 = Personal_btnSide.getBoundingClientRect().x;
        Personal_btnSide.style.setProperty("--sinistra2", X2+"px");
        let Y2 = Personal_btnSide.getBoundingClientRect().bottom;
        Personal_btnSide.style.setProperty("--sotto2", Y2+"px");

        const Aziende_btns = document.getElementsByClassName("Aziende_btn");
        const Aziende_btnSide = Aziende_btns[1];
        let W3 = Aziende_btnSide.getBoundingClientRect().width;
        Aziende_btnSide.style.setProperty("--larghezza3", W3+"px");
        let X3 = Aziende_btnSide.getBoundingClientRect().x;
        Aziende_btnSide.style.setProperty("--sinistra3", X3+"px");
        let Y3 = Aziende_btnSide.getBoundingClientRect().bottom;
        Aziende_btnSide.style.setProperty("--sotto3", Y3+"px");

        /*è finito il codice che tratta la posizione dei sottolineamenti animati
        dei bottoni "Chi Siamo", "Personal", "Aziende" quando il viewport width
        è inferiore a 750px.*/

        } else {

            const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
            const ChiSiamo_btnNav = ChiSiamo_btns[0];
            let W1 = ChiSiamo_btnNav.getBoundingClientRect().width;
            ChiSiamo_btnNav.style.setProperty("--larghezza1", W1+"px")
            let X1 = ChiSiamo_btnNav.getBoundingClientRect().x;
            ChiSiamo_btnNav.style.setProperty("--sinistra1", X1+"px");
            let Y1 = ChiSiamo_btnNav.getBoundingClientRect().bottom;
            ChiSiamo_btnNav.style.setProperty("--sotto1", Y1+"px");

            const Personal_btns = document.getElementsByClassName("Personal_btn");
            const Personal_btnNav = Personal_btns[0];
            let W2 = Personal_btnNav.getBoundingClientRect().width;
            Personal_btnNav.style.setProperty("--larghezza2", W2+"px");
            let X2 = Personal_btnNav.getBoundingClientRect().x;
            Personal_btnNav.style.setProperty("--sinistra2", X2+"px");
            let Y2 = Personal_btnNav.getBoundingClientRect().bottom;
            Personal_btnNav.style.setProperty("--sotto2", Y2+"px");

            const Aziende_btns = document.getElementsByClassName("Aziende_btn");
            const Aziende_btnNav = Aziende_btns[0];
            let W3 = Aziende_btnNav.getBoundingClientRect().width;
            Aziende_btnNav.style.setProperty("--larghezza3", W3+"px");
            let X3 = Aziende_btnNav.getBoundingClientRect().x;
            Aziende_btnNav.style.setProperty("--sinistra3", X3+"px");
            let Y3 = Aziende_btnNav.getBoundingClientRect().bottom;
            Aziende_btnNav.style.setProperty("--sotto3", Y3+"px");

    }

}


/*Il seguente codice viene parsato appena il viewport cambia dimensioni.*/

window.onresize = function() {

    if (document.querySelectorAll('img[src="Homepage.png"]').length > 0) {
    document.querySelector('img[src="Homepage.png"]').width = document.documentElement.clientWidth;
    }
    if (document.querySelectorAll('img[src="Bancomat.png"]').length > 0) {
    document.querySelector('img[src="Bancomat.png"]').width = document.documentElement.clientWidth;
    }
    if (document.querySelectorAll('img[src="Chi siamo.png"]').length > 0) {
    document.querySelector('img[src="Chi siamo.png"]').width = document.documentElement.clientWidth;
    }
    if (document.querySelectorAll('img[src="Banner azienda.png"]').length > 0) {
    document.querySelector('img[src="Banner azienda.png"]').width = document.documentElement.clientWidth;
    }

    if (window.innerWidth <= 750) {

        setTimeout(()=>{
            let S = document.getElementById("logo").getBoundingClientRect().x;
            document.getElementById("whiteBackground").style.left = S+"px";
        },50);
    
        /*Il seguente codice serve a posizionare i sottolineamenti animati dei bottoni
        "Chi Siamo", "Personal", "Aziende" in modo corretto. In pratica, il codice cambia il
        valore delle seguenti variabili CSS:
        "--larghezza1"
        "--sinistra1"
        "--sotto1"
        "--larghezza2"
        "--sinistra2"
        "--sotto2"
        "--larghezza3"
        "--sinistra3"
        "--sotto3".
        */

        const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
        const ChiSiamo_btnSide = ChiSiamo_btns[1];
        let W1 = ChiSiamo_btnSide.getBoundingClientRect().width;
        ChiSiamo_btnSide.style.setProperty("--larghezza1", W1+"px");
        let X1 = ChiSiamo_btnSide.getBoundingClientRect().x;
        ChiSiamo_btnSide.style.setProperty("--sinistra1", X1+"px");
        let Y1 = ChiSiamo_btnSide.getBoundingClientRect().bottom;
        ChiSiamo_btnSide.style.setProperty("--sotto1", Y1+"px");

        const Personal_btns = document.getElementsByClassName("Personal_btn");
        const Personal_btnSide = Personal_btns[1];
        let W2 = Personal_btnSide.getBoundingClientRect().width;
        Personal_btnSide.style.setProperty("--larghezza2", W2+"px");
        let X2 = Personal_btnSide.getBoundingClientRect().x;
        Personal_btnSide.style.setProperty("--sinistra2", X2+"px");
        let Y2 = Personal_btnSide.getBoundingClientRect().bottom;
        Personal_btnSide.style.setProperty("--sotto2", Y2+"px");

        const Aziende_btns = document.getElementsByClassName("Aziende_btn");
        const Aziende_btnSide = Aziende_btns[1];
        let W3 = Aziende_btnSide.getBoundingClientRect().width;
        Aziende_btnSide.style.setProperty("--larghezza3", W3+"px");
        let X3 = Aziende_btnSide.getBoundingClientRect().x;
        Aziende_btnSide.style.setProperty("--sinistra3", X3+"px");
        let Y3 = Aziende_btnSide.getBoundingClientRect().bottom;
        Aziende_btnSide.style.setProperty("--sotto3", Y3+"px");

        /*è finito il codice che tratta la posizione dei sottolineamenti animati
        dei bottoni "Chi Siamo", "Personal", "Aziende" quando il viewport width
        è inferiore a 750px.*/

        } else {

            document.getElementById("whiteBackground").style.left = 0+"px";

            const ChiSiamo_btns = document.getElementsByClassName("ChiSiamo_btn");
            const ChiSiamo_btnNav = ChiSiamo_btns[0];
            let W1 = ChiSiamo_btnNav.getBoundingClientRect().width;
            ChiSiamo_btnNav.style.setProperty("--larghezza1", W1+"px");
            let X1 = ChiSiamo_btnNav.getBoundingClientRect().x;
            ChiSiamo_btnNav.style.setProperty("--sinistra1", X1+"px");
            let Y1 = ChiSiamo_btnNav.getBoundingClientRect().bottom;
            ChiSiamo_btnNav.style.setProperty("--sotto1", Y1+"px");

            const Personal_btns = document.getElementsByClassName("Personal_btn");
            const Personal_btnNav = Personal_btns[0];
            let W2 = Personal_btnNav.getBoundingClientRect().width;
            Personal_btnNav.style.setProperty("--larghezza2", W2+"px");
            let X2 = Personal_btnNav.getBoundingClientRect().x;
            Personal_btnNav.style.setProperty("--sinistra2", X2+"px");
            let Y2 = Personal_btnNav.getBoundingClientRect().bottom;
            Personal_btnNav.style.setProperty("--sotto2", Y2+"px");

            const Aziende_btns = document.getElementsByClassName("Aziende_btn");
            const Aziende_btnNav = Aziende_btns[0];
            let W3 = Aziende_btnNav.getBoundingClientRect().width;
            Aziende_btnNav.style.setProperty("--larghezza3", W3+"px");
            let X3 = Aziende_btnNav.getBoundingClientRect().x;
            Aziende_btnNav.style.setProperty("--sinistra3", X3+"px");
            let Y3 = Aziende_btnNav.getBoundingClientRect().bottom;
            Aziende_btnNav.style.setProperty("--sotto3", Y3+"px");

    }

}