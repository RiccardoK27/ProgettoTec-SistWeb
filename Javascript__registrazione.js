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

function DescrPersID1() {
    const PersIDDescr = document.getElementById("descr_PersonalID_cliente");
    PersIDDescr.style.display = "block";
}

function DescrPersID2() {
    const PersIDDescr = document.getElementById("descr_PersonalID_cliente");
    PersIDDescr.style.display = "none";
}

window.onload = function() {
    const fileInput = document.getElementById("UploadDoc_cliente");
    const fileBtn = document.getElementById("btn_UploadDoc_cliente");
    const fileName = document.getElementById("fileName_UploadDoc_cliente");
    
    let fileLeft = fileBtn.getBoundingClientRect().x;
    let fileTop = fileBtn.getBoundingClientRect().bottom + window.scrollY;
    fileName.style.left = fileLeft + "px";
    fileName.style.top = fileTop + "px";
    fileInput.addEventListener("change", () => {
        if (fileInput.files.length > 0) {
            fileName.style.color = "rgb(127,127,127)";
            fileName.innerHTML = fileInput.files[0].name;
        }
    });

    const form = document.forms[0];
    function validateUploadDoc(e) {
        if (fileInput.files.length == 0) {
            e.preventDefault();
            fileName.style.color = "red";
            fileName.innerHTML = "Caricare documento d'identità";
            fileBtn.focus();
        };
    }
    form.addEventListener("submit", validateUploadDoc);

    const PersIDLabel = document.querySelector('label[for="PersonalID_cliente"]');
    const PersIDDescr = document.getElementById("descr_PersonalID_cliente");
    let PersLeft = PersIDLabel.getBoundingClientRect().x;
    let PersTop = PersIDLabel.getBoundingClientRect().bottom + window.scrollY;
    let PersWidth = getComputedStyle(PersIDLabel).width;
    PersIDDescr.style.left = PersLeft + "px";
    PersIDDescr.style.top = PersTop + "px";
    PersIDDescr.style.width = PersWidth;

//Per disabilitare validazione lato client (ai fini di fare una prova della validazione lato server):

    /*setTimeout(()=>{
    form.removeEventListener("submit", validateUploadDoc);

    const List = document.querySelectorAll("[required]");
    for (var i=0;i<List.length;i++) {
        List[i].required = false
    };
    const L2ist = document.querySelectorAll("[pattern]");
    for (var j=0;j<L2ist.length;j++) {
        L2ist[j].pattern=".*";
    };
    },1000);*/


//Fine disabilitazione validazione lato client.
    
    const greyBar = document.getElementById("greyBar__loginAndReg");
    const langButton = document.getElementById("langButton");
    const mainPage = document.getElementById("mainPage__reg");

    if (window.innerWidth < 480) {

        let gBLString = getComputedStyle(greyBar).getPropertyValue("left");
        let greyBarLeft = Number(gBLString.substring(0,gBLString.length-2));
        let lBWString = getComputedStyle(langButton).getPropertyValue("width");
        let langButtonWidth = Number(lBWString.substring(0,lBWString.length-2));
        let L = greyBarLeft - langButtonWidth;
        langButton.style.left = L + "px";

        langButton.children[0].classList.remove("no-border-left-radius");
        langButton.children[0].classList.add("no-border-right-radius");

    } else {

        if (window.innerWidth < 751) {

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
    const mainPage = document.getElementById("mainPage__reg");

    const fileBtn = document.getElementById("btn_UploadDoc_cliente");
    const fileName = document.getElementById("fileName_UploadDoc_cliente");
    
    let fileLeft = fileBtn.getBoundingClientRect().x;
    let fileTop = fileBtn.getBoundingClientRect().bottom + window.scrollY;
    fileName.style.left = fileLeft + "px";
    fileName.style.top = fileTop + "px";

    const PersIDLabel = document.querySelector('label[for="PersonalID_cliente"]');
    const PersIDDescr = document.getElementById("descr_PersonalID_cliente");
    let PersLeft = PersIDLabel.getBoundingClientRect().x;
    let PersTop = PersIDLabel.getBoundingClientRect().bottom + window.scrollY;
    let PersWidth = getComputedStyle(PersIDLabel).width;
    PersIDDescr.style.left = PersLeft + "px";
    PersIDDescr.style.top = PersTop + "px";
    PersIDDescr.style.width = PersWidth;

    if (window.innerWidth < 480) {

        let gBLString = getComputedStyle(greyBar).getPropertyValue("left");
        let greyBarLeft = Number(gBLString.substring(0,gBLString.length-2));
        let lBWString = getComputedStyle(langButton).getPropertyValue("width");
        let langButtonWidth = Number(lBWString.substring(0,lBWString.length-2));
        let L = greyBarLeft - langButtonWidth;
        langButton.style.left = L + "px";

        langButton.children[0].classList.remove("no-border-left-radius");
        langButton.children[0].classList.add("no-border-right-radius");

    } else {

        if (window.innerWidth < 751) {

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

            let L3 = window.innerWidth*0.3333 + 5;
            mainPage.style.left = L3+"px";

            langButton.style.left = "33.33%";

            langButton.children[0].classList.add("no-border-left-radius");
            langButton.children[0].classList.remove("no-border-right-radius");

        };
    };
}