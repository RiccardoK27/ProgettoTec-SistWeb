<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Banca Marco Polo Home Page">
    <meta name="author" content="Riccardo Klompenhouwer">
    <meta name="author" content="Giuseppe d'Amato">
    <meta name="keywords" content="Banca Marco Polo, BMP, Banca Marco Polo Registrazione Page, BMP Registrazione Page">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banca Marco Polo</title>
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
            Cambia Lingua:
        </button>
        <div>
            <a href="#">Italiano</a>
            <a href="#">English (UK)</a>
        </div>
    </div>

    <span style="position:absolute;"></span>

    <div id="mainPage__reg">
        <br><br>
        <h2>Registrazione</h2><br><br>
        <p>Siete già un nostro cliente? <a href="Login.html">Fate Login qui</a></p>
        <span style="font-size:12px;">
            Tutti i campi indicati con un asterisco
            <span style="color:red">*</span> sono obbligatori.
        </span>
        <hr>

<?php
function alert($msg) {
    echo '<script>alert(\''.$msg.'\');</script>';
    exit;
}

// 1. Informazioni Anagrafiche
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST["Nome_cliente"])) {
        alert("Il nome non è stato inserito");
    } else {
        if (!preg_match("/\w+/", $_POST["Nome_cliente"])) {
            alert("Il nome non è stato inserito correttamente");
        }
    }

    if (empty($_POST["Cognome_cliente"])) {
        alert("Il cognome non è stato inserito");
    } else {
        if (!preg_match("/\w+/", $_POST["Cognome_cliente"])) {
            alert("Il cognome non è stato inserito correttamente");
        }
    }

    if (empty($_POST["DOB_cliente"])) {
        alert("La data di nascita non è stata inserita");
    }

    if (empty($_POST["POB_cliente"])) {
        alert("Il luogo di nascita non è stato inserito");
    }

    if (empty($_POST["CF_cliente"])) {
        alert("Il codice fiscale non è stato inserito");
    } else {
        if (!preg_match("/[A-Z]{6}[0-9]{2}[A-L]((?<=[ACEGHJL])([0-2][1-9]|10|20|3[01])|(?<=[DFIK])([0-2][1-9]|10|20|30)|(?<=B)([0-1][1-9]|10|2[0-8]))[A-Z][0-9]{3}[A-Z]/", $_POST["CF_cliente"])) {
            alert("Il codice fiscale non è stato inserito correttamente");
        }
    }

    if (empty($_POST["Nazion_cliente"])) {
        alert("La nazionalità non è stata inserita");
    } else {
        if (!preg_match("/\w+/", $_POST["Nazion_cliente"])) {
            alert("La nazionalità non è stata inserita correttamente");
        }
    }

    if (empty($_POST["Cittadinanza_cliente"])) {
        alert("La cittadinanza non è stata inserita");
    } else {
        if (!preg_match("/\w+/", $_POST["Cittadinanza_cliente"])) {
            alert("La cittadinanza non è stata inserita correttamente");
        }
    }

    // 2. Contatti
    if (empty($_POST["Residenza_cliente"])) {
        alert('L\\\'indirizzo di residenza non è stato inserito');
    } else {
        if (!preg_match("/[A-Za-z ,0-9]+/", $_POST["Residenza_cliente"])) {
            alert('L\\\'indirizzo di residenza non è stato inserito correttamente');
        }
    }

    if (empty($_POST["CAP_cliente"])) {
        alert("Il CAP non è stato inserito");
    } else {
        if (!preg_match("/[0-9]{5}/", $_POST["CAP_cliente"])) {
            alert("Il CAP non è stato inserito correttamente");
        }
    }

    if (empty($_POST["Città_cliente"])) {
        alert("La città non è stata inserita");
    } else {
        if (!preg_match("/\w+/", $_POST["Città_cliente"])) {
            alert("La città non è stata inserita correttamente");
        }
    }

    if (empty($_POST["Provincia_cliente"])) {
        alert("La provincia non è stata inserita");
    } else {
        if (!preg_match("/\w+/", $_POST["Provincia_cliente"])) {
            alert("La provincia non è stata inserita correttamente");
        }
    }

    if (empty($_POST["Regione_cliente"])) {
        alert("La regione non è stata inserita");
    } else {
        if (!preg_match("/\w+/", $_POST["Regione_cliente"])) {
            alert("La regione non è stata inserita correttamente");
        }
    }

    if (empty($_POST["Tel_cliente"])) {
        alert("Il numero di telefono non è stato inserito");
    } else {
        if (!preg_match("/^[^A-Za-z\n]+$/", $_POST["Tel_cliente"])) {
            alert("Il numero di telefono non è stato inserito correttamente");
        }
    }

    if (empty($_POST["Email_cliente"])) {
        alert('L\\\'email non è stata inserita');
    } else {
        if (!preg_match("/^[A-Za-z.0-9]+@[A-Za-z.0-9]+\.[a-z]{2,}$/", $_POST["Email_cliente"]) ||
            !filter_var($_POST["Email_cliente"], FILTER_VALIDATE_EMAIL)) {
            alert('L\\\'email non è stata inserita correttamente');
        }
    }

    // 3. Documento d'identità
    if (empty($_POST["TipoDoc_cliente"])) {
        alert("Il tipo di documento non è stato selezionato");
    }

    if (empty($_POST["NumDoc_cliente"])) {
        alert("Il numero del documento non è stato inserito");
    } else {
        if (!preg_match("/^[0-9 ]+$/", $_POST["NumDoc_cliente"])) {
            alert("Il numero del documento non è stato inserito correttamente");
        }
    }

    if (empty($_POST["DataRilascioDoc_cliente"])) {
        alert("La data di rilascio non è stata inserita");
    }

    if (empty($_POST["DataScadDoc_cliente"])) {
        alert("La data di scadenza non è stata inserita");
    }

    if (empty($_POST["EnteEmittenteDoc_cliente"])) {
        alert('L\\\'ente emittente non è stato inserito');
    } else {
        if (!preg_match("/[A-Za-z, 0-9]+/", $_POST["EnteEmittenteDoc_cliente"])) {
            alert('L\\\'ente emittente non è stato inserito correttamente');
        }
    }

    if (empty($_FILES["UploadDoc_cliente"]["name"])) {
        alert("Il documento non è stato caricato");
    }

    // 4. Situazione Lavorativa
    if (empty($_POST["Occupazione_cliente"])) {
        alert('L\\\'occupazione non è stata selezionata');
    }

    if (empty($_POST["RAL_cliente"])) {
        alert("Il reddito annuo lordo non è stato selezionato");
    }

    // 5. Consensi
    if (empty($_POST["accetta_termine"])) {
        alert("Non hai accettato i termini e condizioni");
    }

    if (empty($_POST["accetta_privacy"])) {
        alert("Non hai acconsentito al trattamento dei dati personali");
    }

    // 6. Account
    if (empty($_POST["PersonalID_cliente"])) {
        alert("Personal-ID non inserito");
    } else {
        if (!preg_match("/^[0-9]{10}$/", $_POST["PersonalID_cliente"])) {
            alert("Il Personal-ID non è stato inserito correttamente");
        }
    }
    if (empty($_POST["Password_cliente"])) {
        alert("Password non inserita");
    }

    // Fine validazione — dati validi

    $uploadDir = "uploads/";
    $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB

    $file = $_FILES["UploadDoc_cliente"];

    if ($file["error"] !== UPLOAD_ERR_OK) {
        alert("Errore durante l'upload del file.");
    }

    // Check file size
    if ($file["size"] > $maxFileSize) {
        alert("Il file è troppo grande. Massimo 5MB.");
    }

    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file["tmp_name"]);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedMimeTypes)) {
        alert("Tipo di file non supportato. Solo PDF, JPG e PNG.");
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
        alert("Errore nel salvataggio del file sul server.");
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
        alert("C'è stato un errore: " . $stmt->error);
    }
}

?>

        <form action="Registrazione.php" accept-charset="UTF-8" method="post" target="_self"
        enctype="multipart/form-data">
            <!-- 1. Informazioni Anagrafiche -->
            <fieldset>
                <legend>Informazioni Anagrafiche</legend>

                <label for="Nome_cliente">Nome:<span style="color:red">*</span></label>
                <input id="Nome_cliente" type="text" name="Nome_cliente" required pattern="^[A-Za-z]+$"
                value="<?php if (!empty($_POST['Nome_cliente'])) echo $_POST['Nome_cliente']; ?>">

                <label for="Cognome_cliente">Cognome:<span style="color:red">*</span></label>
                <input id="Cognome_cliente" type="text" name="Cognome_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Cognome_cliente'])) echo $_POST['Cognome_cliente']; ?>">

                <label for="DOB_cliente">Data di nascita:<span style="color:red">*</span></label>
                <input id="DOB_cliente" type="date" name="DOB_cliente" required
                value="<?php if (!empty($_POST['DOB_cliente'])) echo $_POST['DOB_cliente']; ?>">

                <label for="POB_cliente">Luogo di nascita:<span style="color:red">*</span></label>
                <input id="POB_cliente" type="text" name="POB_cliente" required
                value="<?php if (!empty($_POST['POB_cliente'])) echo $_POST['POB_cliente']; ?>">

                <label for="CF_cliente">Codice fiscale:<span style="color:red">*</span></label>
                <input id="CF_cliente" type="text" name="CF_cliente" required pattern="[A-Z]{6}[0-9]{2}[A-L]((?<=[ACEGHJL])([0-2][1-9]|10|20|3[01])|(?<=[DFIK])([0-2][1-9]|10|20|30)|(?<=B)([0-1][1-9]|10|2[0-8]))[A-Z][0-9]{3}[A-Z]"
                value="<?php if (!empty($_POST['CF_cliente'])) echo $_POST['CF_cliente']; ?>">

                <label for="Genere_cliente">Genere:</label>
                <select id="Genere_cliente" name="Genere_cliente">
                    <option value="" hidden <?php if (empty($_POST['Genere_cliente'])) echo 'selected'; ?>>--Seleziona--</option>
                    <option value="maschio" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'maschio') echo 'selected'; ?>>Maschio</option>
                    <option value="femmina" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'femmina') echo 'selected'; ?>>Femmina</option>
                    <option value="non_binario" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'non_binario') echo 'selected'; ?>>Non binario</option>
                    <option value="altro" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'altro') echo 'selected'; ?>>Altro</option>
                    <option value="preferisco_non_dirlo" <?php if (isset($_POST['Genere_cliente']) && $_POST['Genere_cliente'] == 'preferisco_non_dirlo') echo 'selected'; ?>>Preferisco non dirlo</option>
                </select>

                <label for="Nazion_cliente">Nazionalità:<span style="color:red">*</span></label>
                <input id="Nazion_cliente" type="text" name="Nazion_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Nazion_cliente'])) echo $_POST['Nazion_cliente']; ?>">

                <label for="Cittadinanza_cliente">Cittadinanza:<span style="color:red">*</span></label>
                <input id="Cittadinanza_cliente" type="text" name="Cittadinanza_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Cittadinanza_cliente'])) echo $_POST['Cittadinanza_cliente']; ?>">
            </fieldset>
            <hr>

            <!-- 2. Contatti -->
            <fieldset>
                <legend>Contatti</legend>

                <label for="Residenza_cliente">Indirizzo di residenza:<span style="color:red">*</span></label>
                <input id="Residenza_cliente" type="text" name="Residenza_cliente" required pattern="[A-Za-z ,0-9]+"
                value="<?php if (!empty($_POST['Residenza_cliente'])) echo $_POST['Residenza_cliente']; ?>">

                <label for="CAP_cliente">CAP:<span style="color:red">*</span></label>
                <input id="CAP_cliente" type="text" name="CAP_cliente" required pattern="[0-9]{5}"
                value="<?php if (!empty($_POST['CAP_cliente'])) echo $_POST['CAP_cliente']; ?>">

                <label for="Città_cliente">Città:<span style="color:red">*</span></label>
                <input id="Città_cliente" type="text" name="Città_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Città_cliente'])) echo $_POST['Città_cliente']; ?>">

                <label for="Provincia_cliente">Provincia:<span style="color:red">*</span></label>
                <input id="Provincia_cliente" type="text" name="Provincia_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Provincia_cliente'])) echo $_POST['Provincia_cliente']; ?>">

                <label for="Regione_cliente">Regione:<span style="color:red">*</span></label>
                <input id="Regione_cliente" type="text" name="Regione_cliente" required pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Regione_cliente'])) echo $_POST['Regione_cliente']; ?>">

                <label for="Tel_cliente">Numero di telefono:<span style="color:red">*</span></label>
                <input id="Tel_cliente" type="tel" name="Tel_cliente" required pattern="^[^A-Za-z\n]+$"
                value="<?php if (!empty($_POST['Tel_cliente'])) echo $_POST['Tel_cliente']; ?>">

                <label for="Email_cliente">Email:<span style="color:red">*</span></label>
                <input id="Email_cliente" type="email" name="Email_cliente" required pattern="^[A-Za-z.0-9]+@[A-Za-z.0-9]+\.[a-z]{2,}$"
                value="<?php if (!empty($_POST['Email_cliente'])) echo $_POST['Email_cliente']; ?>">
            </fieldset>
            <hr>

            <!-- 3. Documento d'identità -->
            <fieldset>
                <legend>Documento d'identità</legend>

                <label for="TipoDoc_cliente">Tipo di documento:<span style="color:red">*</span></label>
                <select id="TipoDoc_cliente" name="TipoDoc_cliente" required>
                    <option value="" hidden <?php if (empty($_POST['TipoDoc_cliente'])) echo 'selected'; ?>>--Seleziona--</option>
                    <option value="carta_identita" <?php if (isset($_POST['TipoDoc_cliente']) && $_POST['TipoDoc_cliente'] == 'carta_identita') echo 'selected'; ?>>Carta d'identità</option>
                    <option value="passaporto" <?php if (isset($_POST['TipoDoc_cliente']) && $_POST['TipoDoc_cliente'] == 'passaporto') echo 'selected'; ?>>Passaporto</option>
                    <option value="patente" <?php if (isset($_POST['TipoDoc_cliente']) && $_POST['TipoDoc_cliente'] == 'patente') echo 'selected'; ?>>Patente</option>
                </select>

                <label for="NumDoc_cliente">Numero documento:<span style="color:red">*</span></label>
                <input id="NumDoc_cliente" type="text" name="NumDoc_cliente" required pattern="^[0-9 ]+$"
                value="<?php if (!empty($_POST['NumDoc_cliente'])) echo $_POST['NumDoc_cliente']; ?>">

                <label for="DataRilascioDoc_cliente">Data di rilascio:<span style="color:red">*</span></label>
                <input id="DataRilascioDoc_cliente" type="date" name="DataRilascioDoc_cliente" required
                value="<?php if (!empty($_POST['DataRilascioDoc_cliente'])) echo $_POST['DataRilascioDoc_cliente']; ?>">

                <label for="DataScadDoc_cliente">Data di scadenza:<span style="color:red">*</span></label>
                <input id="DataScadDoc_cliente" type="date" name="DataScadDoc_cliente" required
                value="<?php if (!empty($_POST['DataScadDoc_cliente'])) echo $_POST['DataScadDoc_cliente']; ?>">

                <label for="EnteEmittenteDoc_cliente">Ente emittente:<span style="color:red">*</span></label>
                <input id="EnteEmittenteDoc_cliente" type="text" name="EnteEmittenteDoc_cliente" required pattern="[A-Za-zàèìòùéÈÉÌÍÒÓÙÚÀÁ, ]+"
                value="<?php if (!empty($_POST['EnteEmittenteDoc_cliente'])) echo $_POST['EnteEmittenteDoc_cliente']; ?>">

                <label for="UploadDoc_cliente">Carica documento:<span style="color:red">*</span></label>
                <button class="btn btn-primary" id="btn_UploadDoc_cliente" type="button"
                onclick="document.getElementById('UploadDoc_cliente').click()">Scegli file</button>
                <input id="UploadDoc_cliente" type="file" style="display:none;"
                name="UploadDoc_cliente" accept=".pdf,.jpg,.png" required>
            </fieldset>
            <hr>

            <!-- 4. Situazione lavorativa -->
            <fieldset>
                <legend>Situazione lavorativa</legend>

                <label for="Occupazione_cliente">Occupazione:<span style="color:red">*</span></label>
                <select id="Occupazione_cliente" name="Occupazione_cliente" required>
                    <option value="" hidden <?php if (empty($_POST['Occupazione_cliente'])) echo 'selected'; ?>>--Seleziona--</option>
                    <option value="studente" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'studente') echo 'selected'; ?>>Studente</option>
                    <option value="dipendente" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'dipendente') echo 'selected'; ?>>Lavoratore dipendente</option>
                    <option value="autonomo" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'autonomo') echo 'selected'; ?>>Lavoratore autonomo</option>
                    <option value="disoccupato" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'disoccupato') echo 'selected'; ?>>Disoccupato</option>
                    <option value="pensionato" <?php if (isset($_POST['Occupazione_cliente']) && $_POST['Occupazione_cliente'] == 'pensionato') echo 'selected'; ?>>Pensionato</option>
                </select>

                <label for="Professione_cliente">Professione:</label>
                <input id="Professione_cliente" type="text" name="Professione_cliente" pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['Professione_cliente'])) echo $_POST['Professione_cliente']; ?>">

                <label for="SettLavorativo_cliente">Settore lavorativo:</label>
                <input id="SettLavorativo_cliente" type="text" name="SettLavorativo_cliente" pattern="[A-Za-z]+"
                value="<?php if (!empty($_POST['SettLavorativo_cliente'])) echo $_POST['SettLavorativo_cliente']; ?>">

                <label for="NomeAzienda_cliente">Nome dell'azienda:</label>
                <input id="NomeAzienda_cliente" type="text" name="NomeAzienda_cliente" pattern="[A-Za-z, 0-9]+"
                value="<?php if (!empty($_POST['NomeAzienda_cliente'])) echo $_POST['NomeAzienda_cliente']; ?>">

                <label for="RAL_cliente">Reddito annuo lordo:<span style="color:red">*</span></label>
                <select id="RAL_cliente" name="RAL_cliente" required>
                    <option value="" hidden <?php if (empty($_POST['RAL_cliente'])) echo 'selected'; ?>>Seleziona--</option>
                    <option value="0-15000" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '0-15000') echo 'selected'; ?>>0 - 15.000 €</option>
                    <option value="15000-30000" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '15000-30000') echo 'selected'; ?>>15.000 - 30.000 €</option>
                    <option value="30000-50000" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '30000-50000') echo 'selected'; ?>>30.000 - 50.000 €</option>
                    <option value="50000+" <?php if (isset($_POST['RAL_cliente']) && $_POST['RAL_cliente'] == '50000+') echo 'selected'; ?>>Oltre 50.000 €</option>
                </select>

                <label for="FinalitàConto_cliente">Finalità del conto:</label>
                <select id="FinalitàConto_cliente" name="FinalitàConto_cliente">
                    <option value="" hidden <?php if (empty($_POST['FinalitàConto_cliente'])) echo 'selected'; ?>>--Seleziona--</option>
                    <option value="stipendio" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'stipendio') echo 'selected'; ?>>Accredito stipendio</option>
                    <option value="risparmio" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'risparmio') echo 'selected'; ?>>Risparmio</option>
                    <option value="investimenti" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'investimenti') echo 'selected'; ?>>Investimenti</option>
                    <option value="altro" <?php if (isset($_POST['FinalitàConto_cliente']) && $_POST['FinalitàConto_cliente'] == 'altro') echo 'selected'; ?>>Altro</option>
                </select>
            </fieldset>
            <hr>

            <!-- 5. Consensi -->
            <div>
                <legend>Consensi</legend>

                <input type="checkbox" name="accetta_termine" required
                <?php if (isset($_POST['accetta_termine'])) echo 'checked'; ?>>
                <span>
                    Accetto i <a href="#">termini e condizioni</a><span style="color:red">*</span>
                </span>

                <input type="checkbox" name="accetta_privacy" required
                <?php if (isset($_POST['accetta_privacy'])) echo 'checked'; ?>>
                <span>
                    Acconsento al trattamento dei miei dati personali secondo 
                    l'<a href="#">Informativa Privacy</a> <span style="color:red">*</span>
                </span>

                <input type="checkbox" name="marketing_optin"
                <?php if (isset($_POST['marketing_optin'])) echo 'checked'; ?>>
                <span>
                    Acconsento a ricevere comunicazioni promozionali
                </span>
            </div>
            <hr>

            <!--Creazione Account-->
            <fieldset>
                <legend>Account</legend>
                <label for="PersonalID_cliente" onmouseenter="DescrPersID1()" onmouseleave="DescrPersID2()">
                    Personal-ID (10 cifre) <span style="color:red">*</span>:
                </label>
                <input id="PersonalID_cliente" name="PersonalID_cliente" type="text" pattern="^[0-9]{10}$" required
                value="<?php if(!empty($_POST["PersonalID_cliente"])) {echo $_POST["PersonalID_cliente"];} ?>">
                <label for="Password_cliente">Password <span style="color:red">*</span>:</label>
                <input id="Password_cliente" name="Password_cliente" type="password" pattern="^.{8,}$" required>
            </fieldset><hr>

            <button type="submit" class="btn btn-primary" style="border:none">Registratevi</button>
        </form>

        <br>
        <p>Siete già un nostro cliente? <a href="Login.html">Fate Login qui</a></p>
    </div>

    <span id="fileName_UploadDoc_cliente"
    style="position:absolute;font-size:10px;color:rgb(127,127,127);"></span>
    <!--Questo span è il nome del file caricato dall'utente. Appare sotto il bottone
    con id="btn_UploadDoc_cliente"-->
    <div id="descr_PersonalID_cliente"
    style="position:absolute;color:black;background-color:white;border:1px solid black;font-size:12px;
    display:none;">
        Il Personal-ID è un numero di 10 cifre che vi servirà per accedere al vostro account in un
        secondo momento. È un identificativo per il vostro account.
    </div>
    <!--Questo div appare sotto l'etichetta 'Personal-ID' quando l'utente ci va sopra con il mouse.-->
    
</body>