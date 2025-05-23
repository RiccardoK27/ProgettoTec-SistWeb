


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

window.onload = function() {
    const greyBar = document.getElementById("greyBar__loginAndReg");
    const langButton = document.getElementById("langButton");
    const mainPage = document.getElementById("mainPage__login");

    if (window.innerWidth < 480) {

        /*NON SERVONO PIÙ, ma gli teniamo in caso:
        const textInput = document.getElementById("Personal-ID");
        const textInput2 = document.getElementById("Password");
        textInput.style.width = "179px";
        textInput2.style.width = "179px";*/

        /*greyBar.style.left = "160px";

        mainPage.style.left = "165px";*/

        let gBLString = getComputedStyle(greyBar).getPropertyValue("left");
        let greyBarLeft = Number(gBLString.substring(0,gBLString.length-2));
        let lBWString = getComputedStyle(langButton).getPropertyValue("width");
        let langButtonWidth = Number(lBWString.substring(0,lBWString.length-2));
        let L = greyBarLeft - langButtonWidth;
        langButton.style.left = L + "px";

        langButton.children[0].classList.remove("no-border-left-radius");
        langButton.children[0].classList.add("no-border-right-radius");

    } else {
        
        /*const textInput = document.getElementById("Personal-ID");
        const textInput2 = document.getElementById("Password");
        textInput.style.width = "auto";
        textInput2.style.width = "auto";*/

        if (window.innerWidth < 751) {

            /*greyBar.style.left = "33.33%";*/

            let L1 = window.innerWidth*0.3333 + 5;
            mainPage.style.left = L1+"px";

            let gBLString = getComputedStyle(greyBar).getPropertyValue("left");
            let greyBarLeft = Number(gBLString.substring(0,gBLString.length-2));
            let lBWString = getComputedStyle(langButton).getPropertyValue("width");
            let langButtonWidth = Number(lBWString.substring(0,lBWString.length-2));
            let L2 = greyBarLeft - langButtonWidth;
            langButton.style.left = L2 + "px";

            langButton.children[0].classList.remove("no-border-left-radius");
            langButton.children[0].classList.add("no-border-right-radius");

        } else {

            /*greyBar.style.left = "33.33%";*/

            let L3 = window.innerWidth*0.3333 + 5;
            mainPage.style.left = L3+"px";

            langButton.style.left = "33.33%";

            langButton.children[0].classList.add("no-border-left-radius");
            langButton.children[0].classList.remove("no-border-right-radius");

        };
    };
};

window.onresize = function() {
    const greyBar = document.getElementById("greyBar__loginAndReg");
    const langButton = document.getElementById("langButton");
    const mainPage = document.getElementById("mainPage__login");

    if (window.innerWidth < 480) {

        /*const textInput = document.getElementById("Personal-ID");
        const textInput2 = document.getElementById("Password");
        textInput.style.width = "179px";
        textInput2.style.width = "179px";

        greyBar.style.left = "160px";

        mainPage.style.left = "165px";*/

        let gBLString = getComputedStyle(greyBar).getPropertyValue("left");
        let greyBarLeft = Number(gBLString.substring(0,gBLString.length-2));
        let lBWString = getComputedStyle(langButton).getPropertyValue("width");
        let langButtonWidth = Number(lBWString.substring(0,lBWString.length-2));
        let L = greyBarLeft - langButtonWidth;
        langButton.style.left = L + "px";

        langButton.children[0].classList.remove("no-border-left-radius");
        langButton.children[0].classList.add("no-border-right-radius");

    } else {
        
        /*const textInput = document.getElementById("Personal-ID");
        const textInput2 = document.getElementById("Password");
        textInput.style.width = "auto";
        textInput2.style.width = "auto";*/

        if (window.innerWidth < 751) {

            /*greyBar.style.left = "33.33%";*/

            let L1 = window.innerWidth*0.3333 + 5;
            mainPage.style.left = L1+"px";

            let gBLString = getComputedStyle(greyBar).getPropertyValue("left");
            let greyBarLeft = Number(gBLString.substring(0,gBLString.length-2));
            let lBWString = getComputedStyle(langButton).getPropertyValue("width");
            let langButtonWidth = Number(lBWString.substring(0,lBWString.length-2));
            let L2 = greyBarLeft - langButtonWidth;
            langButton.style.left = L2 + "px";
            
            langButton.children[0].classList.remove("no-border-left-radius");
            langButton.children[0].classList.add("no-border-right-radius");

        } else {

            /*greyBar.style.left = "33.33%";*/

            let L3 = window.innerWidth*0.3333 + 5;
            mainPage.style.left = L3+"px";

            langButton.style.left = "33.33%";

            langButton.children[0].classList.add("no-border-left-radius");
            langButton.children[0].classList.remove("no-border-right-radius");

        };
    };
}