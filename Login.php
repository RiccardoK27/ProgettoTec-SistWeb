<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Banca Marco Polo Home Page">
    <meta name="author" content="Riccardo Klompenhouwer">
    <meta name="author" content="Giuseppe d'Amato">
    <meta name="keywords" content="Banca Marco Polo, BMP, Banca Marco Polo Login Page, BMP Login Page">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banca Marco Polo</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="Stili.css" type="text/css">
    <link rel="icon" href="BMPIcon3.ico">
    <script type="application/Javascript" src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script type="application/Javascript" src="Javascript__login.js"></script>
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
            <a href="Login_eng.html">English (UK)</a>
        </div>
    </div>

    <div id="mainPage__login">
        <h1>Login</h1>
        <form action="Login.php" method="post" accept-charset="UTF-8" target="_self">
            <label for="PersonalID_cliente">Personal ID:</label>
            <input id="PersonalID_cliente" name="PersonalID_cliente" type="text" required
            value="<?php if (!empty($_POST["Personal-ID"])) {echo $_POST["Personal-ID"];}?>">
            <label for="Password_cliente">Password:</label>
            <input id="Password_cliente" name="Password_cliente" type="password" required>
            <button type="submit" class="btn btn-primary" style="border:none">Login</button>
        </form>
        <p>Non sei ancora un nostro cliente? <a href="Registrazione.html">Registrati qui</a></p>
    </div>

<?php
function alert($msg) {
    echo '<script>alert(\''.$msg.'\');</script>';
    exit;
}

// Create database connection
$conn = new mysqli('localhost', 'root', '', 'user_registration');

// Check for connection error
if ($conn->connect_error) {
    die("La connessione non è avvenuta. Errore: " . $conn->connect_error);
}

// Get POST data
$personal_id = $_POST['PersonalID_cliente'];
$password = $_POST['Password_cliente'];

// Prepare statement to prevent SQL injection
$stmt = $conn->prepare("SELECT Password_cliente, Nome_cliente, Cognome_cliente FROM users WHERE PersonalID_cliente = ?");
$stmt->bind_param("s", $personal_id);
$stmt->execute();
$stmt->store_result();

// Check if user exists
if ($stmt->num_rows > 0) {
    $stmt->bind_result($hashed_password, $nome_cliente, $cognome_cliente);
    $stmt->fetch();

    // Verify password
    if (password_verify($password, $hashed_password)) {
        
        $nome_encoded = urlencode($nome_cliente);
        $cognome_encoded = urlencode($cognome_cliente);

        header("Location: HomePage.html?success=truee&nome=$nome_cliente&cognome=$cognome_cliente");
        exit;
    } else {
        alert("La Password immessa è errata");
    }
} else {
    alert("Personal-ID errato / inesistente");
}

// Clean up
$stmt->close();
$conn->close();
?>
    
</body>