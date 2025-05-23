<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Banca Marco Polo Home Page">
    <meta name="author" content="Riccardo Klompenhouwer">
    <meta name="author" content="Giuseppe d'Amato">
    <meta name="keywords" content="Banca Marco Polo, BMP, Banca Marco Polo Registrazione Page, BMP Registrazione Page">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marco Polo Bank</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="Stili.css" type="text/css">
    <link rel="icon" href="BMPIcon3.ico">
    <script type="application/Javascript" src="Javascript__registrazione.js"></script>
</head>
<body>
    <div id="blueBackground__loginAndReg">
        <div id="whiteBackground__loginAndReg">
            <a href="HomePage.html">
                <picture>
                    <source srcset="BMPLogo.png" alt="Logo Banca Marco Polo" width="241" media="(min-width:751px)">
                    <img src="BMPLogosmall.png" alt="Logo Banca Marco Polo" width="150">
                </picture>
            </a>
        </div>
    </div>
    
    <div id="greyBar__loginAndReg"></div>

    <div id="langButton" style="top:20px;left:33.33%;z-index:1;">
        <button class="btn btn-primary no-border-left-radius" onclick="mostraLingue()">
            Change Language:
        </button>
        <div>
            <a href="Registrazione.html">Italiano</a>
            <a href="#">English (UK)</a>
        </div>
    </div>

    <span style="position:absolute;"></span>

    <div id="mainPage__reg">
        <h2>Registration</h2><br><br>
        <p>Already a customer? <a href="Login_eng.html">Log in here</a></p>
        <span style="font-size:12px;">
            All fields marked with an asterisk
            <span style="color:red">*</span> are mandatory.
        </span>
        <hr>

<?php
function alert($msg) {
    echo '<script>alert(\''.$msg.'\');</script>';
    exit;
}

function validate($postdatum, $errorMessage, $regexp = "/.*/") {

    /*La variabile regexp ha il valore default sopra perché voglio che sia una variabilie opzionale.
    Non tutti dati POST hanno un regexp contro il quale devono essere confrontati.*/
    
    if (trim($postdatum)==="") {
        alert($errorMessage);
        
    /* La funzione trim() rimuove gli spazi bianchi (e altri caratteri) all'inizio e alla
    fine di una stringa. Serve per evitare input vuoti o con soli spazi.*/

    } else {
        if (!preg_match($regexp, $postdatum)) {
            alert($errorMessage . ' correctly');
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Personal Information
    validate($_POST["Nome_cliente"], "First name was not entered", "/\w+/");

    validate($_POST["Cognome_cliente"], "Last name was not entered", "/\w+/");

    validate($_POST["DOB_cliente"], "Date of birth was not entered");

    validate($_POST["POB_cliente"], "Place of birth was not entered");

    validate($_POST["CF_cliente"], "Tax code was not entered", "/[A-Z]{6}[0-9]{2}[A-L]((?<=[ACEGHJL])([0-2][1-9]|10|20|3[01])|(?<=[DFIK])([0-2][1-9]|10|20|30)|(?<=B)([0-1][1-9]|10|2[0-8]))[A-Z][0-9]{3}[A-Z]/");

    validate($_POST["Nazion_cliente"], "Nationality was not entered", "/\w+/");

    validate($_POST["Cittadinanza_cliente"], "Citizenship was not entered", "/\w+/");

    // 2. Contact Information
    validate($_POST["Residenza_cliente"], 'Residential address was not entered', "/[A-Za-z ,0-9]+/");

    validate($_POST["CAP_cliente"], "Postal code was not entered", "/[0-9]{5}/");

    validate($_POST["Città_cliente"], "City was not entered", "/\w+/");

    validate($_POST["Provincia_cliente"], "Province was not entered", "/\w+/");

    validate($_POST["Regione_cliente"], "Region was not entered", "/\w+/");

    validate($_POST["Tel_cliente"], "Phone number was not entered", "/^[^A-Za-z\n]+$/");

    if (trim($_POST["Email_cliente"]) === "") {
        alert('Email was not entered');
    } else {
        if (!filter_var($_POST["Email_cliente"], FILTER_VALIDATE_EMAIL)) {
            alert('Email was not entered correctly');
        }
    }

    // 3. Identity Document
    validate($_POST["TipoDoc_cliente"], "Document type was not selected");

    validate($_POST["NumDoc_cliente"], "Document number was not entered", "/^[0-9 ]+$/");

    validate($_POST["DataRilascioDoc_cliente"], "Document issue date was not entered");

    validate($_POST["DataScadDoc_cliente"], "Document expiry date was not entered");

    validate($_POST["EnteEmittenteDoc_cliente"], "Issuing authority was not entered", "/[A-Za-z, 0-9]+/");

    validate($_FILES["UploadDoc_cliente"]["name"], "Document was not uploaded");

    // 4. Situazione Lavorativa
    validate($_POST["Occupazione_cliente"], "Occupation was not entered");

    validate($_POST["RAL_cliente"], "Gross Annual Income was not entered");

    // 5. Consensi
    validate($_POST["accetta_termine"], "You have not accepted the Terms and Conditions");

    validate($_POST["accetta_privacy"], "You have not consented to the Processing of personal data");


    // 6. Account
    validate($_POST["PersonalID_cliente"], "Personal-ID was not entered", "/^[0-9]{10}$/");

    validate($_POST["Password_cliente"], "Password was not entered");

    // Fine validazione — dati validi


    $uploadDir = "uploads/";
    $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB

    $file = $_FILES["UploadDoc_cliente"];

    if ($file["error"] !== UPLOAD_ERR_OK) {
        alert("Error during file upload.");
    }

    // Check file size
    if ($file["size"] > $maxFileSize) {
        alert("The file is too large. Maximum 5MB allowed.");
    }

    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file["tmp_name"]);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedMimeTypes)) {
        alert("Unsupported file type. Only PDF, JPG and PNG are allowed");
    }

    // Sanitize and rename the file
    $originalName = basename($file["name"]);
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $uniqueName = uniqid("doc_", true) . "." . $extension;
    $targetPath = $uploadDir . $uniqueName;

    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Move the file
    if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
        alert("Error saving the file on the server.");
    }


    //Connessione al database
    $conn = new mysqli('localhost', 'root', '', 'user_registration');

    if ($conn->connect_error) {
        die("Connection failed: ".$conn->connect_error);
    }

    $postdata = [];

    foreach ($_POST as $ind => $val) {
        $postdata[$ind] = $val;
    }

    $postdata["Password_cliente"] = password_hash($postdata["Password_cliente"], PASSWORD_DEFAULT);

    $columns = implode(", ", array_keys($postdata)); 
    $placeholders = str_repeat("?, ", count($postdata) - 1) . "?";
    $sql = "INSERT INTO users ($columns) VALUES ($placeholders)";

    $stmt = $conn->prepare($sql);

    $typeStr = '';
    $values = [];
    foreach ($postdata as $key => $value) {
        $typeStr .= 's';  
        $values[] = $value;
    }

    $stmt->bind_param($typeStr, ...$values);

    if ($stmt->execute()) {
        $nome_cliente = urlencode($postdata["Nome_cliente"]);
        $cognome_cliente = urlencode($postdata["Cognome_cliente"]);
        header("Location: HomePage.html?success=true&nome=$nome_cliente&cognome=$cognome_cliente");
        exit;
    } else {
        alert("There was an error: " . $stmt->error);
    }
}

?>

        <form action="Registrazione_eng.php" accept-charset="UTF-8" method="post" target="_self"
        enctype="multipart/form-data">

            <!-- 1. Personal Information -->
            <fieldset>
                <legend>Personal Information</legend>

                <label for="Nome_cliente">Name:<span style="color:red">*</span></label>
                <input id="Nome_cliente" type="text" name="Nome_cliente" required pattern="^[A-Za-z]+$"
                value="<?php if (!empty($_POST['Nome_cliente'])) echo $_POST['Nome_cliente']; ?>">

                <label for="Cognome_cliente">Surname:<span style="color:red">*</span></label>
                <input id="Cognome_cliente" type="text" name="Cognome_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Cognome_cliente'])) echo $_POST['Cognome_cliente']; ?>">

                <label for="DOB_cliente">Date of Birth:<span style="color:red">*</span></label>
                <input id="DOB_cliente" type="date" name="DOB_cliente" required
                value="<?php if (!empty($_POST['DOB_cliente'])) echo $_POST['DOB_cliente']; ?>">

                <label for="POB_cliente">Place of Birth:<span style="color:red">*</span></label>
                <input id="POB_cliente" type="text" name="POB_cliente" required
                value="<?php if (!empty($_POST['POB_cliente'])) echo $_POST['POB_cliente']; ?>">

                <label for="CF_cliente">Tax Code:<span style="color:red">*</span></label>
                <input id="CF_cliente" type="text" name="CF_cliente" required pattern="[A-Z]{6}[0-9]{2}[A-L]((?<=[ACEGHJL])([0-2][1-9]|10|20|3[01])|(?<=[DFIK])([0-2][1-9]|10|20|30)|(?<=B)([0-1][1-9]|10|2[0-8]))[A-Z][0-9]{3}[A-Z]"
                value="<?php if (!empty($_POST['CF_cliente'])) echo $_POST['CF_cliente']; ?>">

                <label for="Genere_cliente">Gender:</label>
                <select id="Genere_cliente" name="Genere_cliente">
                    <option value="" hidden <?php if (empty($_POST['Genere_cliente'])) echo 'selected'; ?>>--Select--</option>
                    <option value="maschio" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'maschio') echo 'selected'; ?>>Male</option>
                    <option value="femmina" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'femmina') echo 'selected'; ?>>Female</option>
                    <option value="non_binario" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'non_binario') echo 'selected'; ?>>Non-binary</option>
                    <option value="altro" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'altro') echo 'selected'; ?>>Other</option>
                    <option value="preferisco_non_dirlo" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'preferisco_non_dirlo') echo 'selected'; ?>>Prefer not to say</option>
                </select>

                <label for="Nazion_cliente">Nationality:<span style="color:red">*</span></label>
                <input id="Nazion_cliente" type="text" name="Nazion_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Nazion_cliente'])) echo $_POST['Nazion_cliente']; ?>">

                <label for="Cittadinanza_cliente">Citizenship:<span style="color:red">*</span></label>
                <input id="Cittadinanza_cliente" type="text" name="Cittadinanza_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Cittadinanza_cliente'])) echo $_POST['Cittadinanza_cliente']; ?>">
            </fieldset>
            <hr>

            <!-- 2. Address and Contacts -->
            <fieldset>
                <legend>Address and Contacts</legend>

                <label for="Residenza_cliente">Address:<span style="color:red">*</span></label>
                <input id="Residenza_cliente" type="text" name="Residenza_cliente" required pattern="[A-Za-z ,0-9]+"
                value="<?php if (!empty($_POST['Residenza_cliente'])) echo $_POST['Residenza_cliente']; ?>">

                <label for="CAP_cliente">Postal Code:<span style="color:red">*</span></label>
                <input id="CAP_cliente" type="text" name="CAP_cliente" required pattern="[0-9]{5}"
                value="<?php if (!empty($_POST['CAP_cliente'])) echo $_POST['CAP_cliente']; ?>">

                <label for="Città_cliente">City: <span style="color:red">*</span></label>
                <input id="Città_cliente" type="text" name="Città_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Città_cliente'])) echo $_POST['Città_cliente']; ?>">

                <label for="Provincia_cliente">Province:<span style="color:red">*</span></label>
                <input id="Provincia_cliente" type="text" name="Provincia_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Provincia_cliente'])) echo $_POST['Provincia_cliente']; ?>">

                <label for="Regione_cliente">Region:<span style="color:red">*</span></label>
                <input id="Regione_cliente" type="text" name="Regione_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Regione_cliente'])) echo $_POST['Regione_cliente']; ?>">

                <label for="Tel_cliente">Phone:<span style="color:red">*</span></label>
                <input id="Tel_cliente" type="tel" name="Tel_cliente" required pattern="^[^A-Za-z\n]+$"
                value="<?php if (!empty($_POST['Tel_cliente'])) echo $_POST['Tel_cliente']; ?>">

                <label for="Email_cliente">Email:<span style="color:red">*</span></label>
                <input id="Email_cliente" type="email" name="Email_cliente" required pattern="^[A-Za-z.0-9]+@[A-Za-z.0-9]+\.[a-z]{2,}$"
                value="<?php if (!empty($_POST['Email_cliente'])) echo $_POST['Email_cliente']; ?>">
            </fieldset>
            <hr>

            <!-- 3. Documento d'identità -->
            <fieldset>
                <legend>Identity Document</legend>

                <label for="TipoDoc_cliente">Document Type:<span style="color:red">*</span></label>
                <select id="TipoDoc_cliente" name="TipoDoc_cliente" required>
                    <option value="" hidden <?php if (empty($_POST['TipoDoc_cliente'])) echo 'selected'; ?>>--Select--</option>
                    <option value="carta_identita" <?php if (isset($_POST['TipoDoc_cliente']) && $_POST['TipoDoc_cliente'] == 'carta_identita') echo 'selected'; ?>>ID Card</option>
                    <option value="passaporto" <?php if (isset($_POST['TipoDoc_cliente']) && $_POST['TipoDoc_cliente'] == 'passaporto') echo 'selected'; ?>>Passport</option>
                    <option value="patente" <?php if (isset($_POST['TipoDoc_cliente']) && $_POST['TipoDoc_cliente'] == 'patente') echo 'selected'; ?>>Driver's License</option>
                </select>

                <label for="NumDoc_cliente">Document Number:<span style="color:red">*</span></label>
                <input id="NumDoc_cliente" type="text" name="NumDoc_cliente" required pattern="^[0-9 ]+$"
                value="<?php if (!empty($_POST['NumDoc_cliente'])) echo $_POST['NumDoc_cliente']; ?>">

                <label for="DataRilascioDoc_cliente">Issue Date:<span style="color:red">*</span></label>
                <input id="DataRilascioDoc_cliente" type="date" name="DataRilascioDoc_cliente" required
                value="<?php if (!empty($_POST['DataRilascioDoc_cliente'])) echo $_POST['DataRilascioDoc_cliente']; ?>">

                <label for="DataScadDoc_cliente">Expiration Date:<span style="color:red">*</span></label>
                <input id="DataScadDoc_cliente" type="date" name="DataScadDoc_cliente" required
                value="<?php if (!empty($_POST['DataScadDoc_cliente'])) echo $_POST['DataScadDoc_cliente']; ?>">

                <label for="EnteEmittenteDoc_cliente">Issuing Authority: <span style="color:red">*</span></label>
                <input id="EnteEmittenteDoc_cliente" type="text" name="EnteEmittenteDoc_cliente" required pattern="[A-Za-zàèìòùéÈÉÌÍÒÓÙÚÀÁ, ]+"
                value="<?php if (!empty($_POST['EnteEmittenteDoc_cliente'])) echo $_POST['EnteEmittenteDoc_cliente']; ?>">

                <label for="UploadDoc_cliente">Upload Document: <span style="color:red">*</span></label>
                <button class="btn btn-primary" id="btn_UploadDoc_cliente" type="button"
                onclick="document.getElementById('UploadDoc_cliente').click()">Choose File</button>
                <input id="UploadDoc_cliente" type="file" style="display:none;"
                name="UploadDoc_cliente" accept=".pdf,.jpg,.png" required>
            </fieldset>
            <hr>

            <!-- 4. Situazione lavorativa -->
            <fieldset>
                <legend>Employment Situation</legend>

                <label for="Occupazione_cliente">Occupation:<span style="color:red">*</span></label>
                <select id="Occupazione_cliente" name="Occupazione_cliente" required>
                    <option value="" hidden <?php if (empty($_POST['Occupazione_cliente'])) echo 'selected'; ?>>--Select--</option>
                    <option value="studente" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'studente') echo 'selected'; ?>>Student</option>
                    <option value="dipendente" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'dipendente') echo 'selected'; ?>>Employee</option>
                    <option value="autonomo" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'autonomo') echo 'selected'; ?>>Self-employed</option>
                    <option value="disoccupato" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'disoccupato') echo 'selected'; ?>>Unemployed</option>
                    <option value="pensionato" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'pensionato') echo 'selected'; ?>>Retired</option>
                </select>

                <label for="Professione_cliente">Profession:</label>
                <input id="Professione_cliente" type="text" name="Professione_cliente" pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Professione_cliente'])) echo $_POST['Professione_cliente']; ?>">

                <label for="SettLavorativo_cliente">Industry:</label>
                <input id="SettLavorativo_cliente" type="text" name="SettLavorativo_cliente" pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['SettLavorativo_cliente'])) echo $_POST['SettLavorativo_cliente']; ?>">

                <label for="NomeAzienda_cliente">Company Name:</label>
                <input id="NomeAzienda_cliente" type="text" name="NomeAzienda_cliente" pattern="[A-Za-z, 0-9]+"
                value="<?php if (!empty($_POST['NomeAzienda_cliente'])) echo $_POST['NomeAzienda_cliente']; ?>">

                <label for="RAL_cliente">Gross Annual Income:<span style="color:red">*</span></label>
                <select id="RAL_cliente" name="RAL_cliente" required>
                    <option value="" hidden <?php if (empty($_POST['RAL_cliente'])) echo 'selected'; ?>>--Select--</option>
                    <option value="0-15000" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '0-15000') echo 'selected'; ?>>0 - 15.000 €</option>
                    <option value="15000-30000" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '15000-30000') echo 'selected'; ?>>15.000 - 30.000 €</option>
                    <option value="30000-50000" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '30000-50000') echo 'selected'; ?>>30.000 - 50.000 €</option>
                    <option value="50000+" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '50000+') echo 'selected'; ?>>Over 50.000 €</option>
                </select>

                <label for="FinalitàConto_cliente">Account Purpose:</label>
                <select id="FinalitàConto_cliente" name="FinalitàConto_cliente">
                    <option value="" hidden <?php if (empty($_POST['FinalitàConto_cliente'])) echo 'selected'; ?>>--Select--</option>
                    <option value="stipendio" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'stipendio') echo 'selected'; ?>>Salary Deposits</option>
                    <option value="risparmio" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'risparmio') echo 'selected'; ?>>Savings</option>
                    <option value="investimenti" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'investimenti') echo 'selected'; ?>>Investment</option>
                    <option value="altro" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'altro') echo 'selected'; ?>>Other</option>
                </select>
            </fieldset>
            <hr>

            <!-- 5. Consensi -->
            <div>
                <legend>Consents</legend>

                <input type="checkbox" name="accetta_termine" required
                <?php if (isset($_POST['accetta_termine'])) echo 'checked'; ?>>
                <span>
                    I accept <a href="Termini_e_condizioni_eng.html">the terms and conditions</a><span style="color:red">*</span>
                </span>

                <input type="checkbox" name="accetta_privacy" required
                <?php if (isset($_POST['accetta_privacy'])) echo 'checked'; ?>>
                <span>
                    I consent to the processing of my personal data in accordance with the 
                    <a href="Privacy_policy_eng.html">Privacy Policy</a> <span style="color:red">*</span>
                </span>

                <input type="checkbox" name="marketing_optin"
                <?php if (isset($_POST['marketing_optin'])) echo 'checked'; ?>>
                <span>
                    I agree to receive promotional communications
                </span>
            </div>
            <hr>

            <!-- 6. Creazione Account -->
            <fieldset>
                <legend>Account</legend>
                <label for="PersonalID_cliente" onmouseenter="DescrPersID1()" onmouseleave="DescrPersID2()">
                    Personal-ID (10 digits) <span style="color:red">*</span>:
                </label>
                <input id="PersonalID_cliente" name="PersonalID_cliente" type="text" pattern="^[0-9]{10}$" required
                value="<?php if(!empty($_POST["PersonalID_cliente"])) {echo $_POST["PersonalID_cliente"];} ?>">
                <label for="Password_cliente">Password <span style="color:red">*</span>:</label>
                <input id="Password_cliente" name="Password_cliente" type="password" pattern="^.{8,}$" required>
            </fieldset><hr>

            <button type="submit" class="btn btn-primary" style="border:none">Register</button>
        </form>

        <br>
        <p>Already a customer? <a href="Login_eng.html">Login here</a></p>
    </div>

    <span id="fileName_UploadDoc_cliente"
    style="position:absolute;font-size:10px;color:rgb(127,127,127);"></span>
    <!--Questo span è il nome del file caricato dall'utente. Appare sotto il bottone
    con id="btn_UploadDoc_cliente"-->

    <div id="descr_PersonalID_cliente"
    style="position:absolute;color:black;background-color:white;border:1px solid black;font-size:12px;
    display:none;">
        The Personal-ID is a 10-digit number that you will use to access your account later. 
        It is an identifier for your account.
    </div>
    <!--Questo div appare sotto l'etichetta 'Personal-ID' quando l'utente ci va sopra con il mouse.-->
    
</body>