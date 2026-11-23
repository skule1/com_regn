<style>
    th {

        margin-right: 10px;
        margin-left: 10px;
        padding: 2px 2px;
    }

    td {

        margin-right: 10px;
        margin-left: 10px;
        padding: 2px 2px;
    }

    .td1 {
        width: 60px;
        text-align: right;
        padding: 0 px 10px;
    }

    input {
        text-align: right;
        border-width: 0px;
    }

    .btn {
        background-color: #2925a5ff;
        color: white;
        padding: 7px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn:hover {
        background-color: #1f0a54ff;
        color: #b4eb0fff;
        font-weight: bold;
    }
</style>

<?php
echo 'reg<br>';
global $model;
$model = $this->getModel('klienter');

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_choice'])) {
    $choice = $_POST['user_choice'];

    // Process the result based on what they clicked
    if ($choice === 'option_a') {
        $message = "Result: You selected Option A! Executing Task A...";
        behandle_mal();
    } elseif ($choice === 'option_b') {
        $message = "Result: You selected Option B! Executing Task B...";
    }
} else {
?>
    <script>
        showPopup();
    </script>
<?php
}

use Joomla\CMS\Factory;

$wa = JFactory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/klienter.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/klienter.js',
    [],
    ['defer' => true]
);




if (isset($_POST["oppd"])) {
    behandle_mal(); // oppdaterer klientbase med klientinfo, oppdater master/admin om det samme
    // $model->oppdater_user($user);

    echo $this->loadTemplate('kto');
} else if (isset($_POST["neste"]))
    echo $this->loadTemplate('kto');
else if (isset($_POST["balanse"]))
    balanse();
else
    start();

function start()
{
    // include dirname(__DIR__) . '/filename.php';
    //  include '../folder/filename.php';
    include 'import.php';   //$importfolder

    //    $dir = "c:/sql/klientmaler";
    $dir = $importfolder;
    echo 'importfiler: ' . $importfolder . '|' . $dir . ' <br>';
    $files = scandir($dir);
    $list = [];
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $list[] = $file;
        }
    }
?>
    <div style="margin: 20px 0px 0px 130px;">
        Det første du må gjøre, er å velge hvilken regnskapsmodell du ønsker å bruke<br>
        Velg fra listen av maler her:<br><br>

        <form action="" method="POST">
            <table>
                <tr>
                    <th>Mal:</th>
                    <td>
                        <select id="malfil" Name="malfil" style=" width:200px;" value>
                            <?php foreach ($files as $file)
                                if ($file != '.' && $file != '..') {
                                    echo "<option value='" . $file . "'>" . $file . "</option>";
                                } ?>
                        </select>
                    </td>
                </tr>
                <tr style="height: 20px;"> </tr>
                <tr></tr>
                <td colspan="2"><input type="submit" class="btn" name="oppd" value="Opprett ny mal">&nbsp;&nbsp; </td>
                <!-- <td colspan="2"><button onclick="showPopup()" class="btn btn-blue">Opprett ny mal</button></td> -->
                </tr>
            </table>
        </form>
    </div>
<?php
}

function behandle_mal()  //henter regnskapsmal og legger dt til klienten
{
    global $model;
    $user = JFactory::getUser();
    $username = $user->username;

    $fil = $_POST["malfil"];


?>
    <script>
        showPopup();
    </script>
<?php


    if ($user->authProvider[0] == "X")
        $database = substr($user->authProvider, 1);
    else
        $database = $user->authProvider;
    if ($database[0]  != "r")   $database = substr($database, 1);
    $model->hent_mal($database, $fil); // henter regnskapsmal og legger dt til klienten
    if ($user->authProvider[0] == "X")
        $user->authProvider[0] = "$";  // skifter status
    else if ($user->authProvider[0] == "r")
        $user->authProvider = "$" . $user->authProvider;
    $model->oppdater_user($user); //oppdaterer firma i klient og userinfo i user (admin)
}
function balanse()
{
?>
    Nå må du sette saldo på balansekonti.
    Balansekontoene hentes inn gog du må sette saldo på de enkelte kontiene. <br>
    Forskjellen mellom aktiva og passiva vil bli oppsummert mot egenkapitalen.<br><br>
<?php


    echo "balanse<br>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP Option Popup</title>
    <style1>
         2. BASIC CSS: Styles the popup to look like a modal box */
        .modal-overlay {
            display: none;
            /* Hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-box {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            font-family: Arial, sans-serif;
        }

        .btn {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-blue {
            background: #007bff;
            color: white;
        }

        .btn-green {
            background: #28a745;
            color: white;
        }

        .btn-red {
            background: red;
            color: white;
        }
    </style1>
</head>

<body>
    <!-- 
    <h2>PHP Popup Example</h2>-->

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?php echo $message; ?></p>
    <?php endif; ?>

    <button onclick="showPopup()" class="btn btn-blue">Opprett ny mal</button>

    <div id="decisionModal" class="modal-overlay">
        <div class="modal-box">
            <h3>Oppretting av nye registre</h3>
            <p>Dersom du velger dette, slettes alle data som er registrert<br>Er du sikker på at du vil gjøre dette?<br>Dette valget er irreversible og kan ikke gjøres om.</p>

            <form method="POST" action="">
                <button type="submit" name="user_choice" value="option_a" class="btn-red">Slette all data og opprett en ny regnskapsmal</button>
                <button type="submit" name="user_choice" value="option_b" class="btn-green">Avbryt og beholde eksisterende data</button>
                <br><br>
                <!-- <a href="#" onclick="hidePopup()" style="color: red; text-decoration: none;">Cancel</a> -->
            </form>
        </div>
    </div>

    <script>
        function showPopup() {
            document.getElementById('decisionModal').style.display = 'flex';
            console.log('showPopup called');
        }

        function hidePopup() {
            document.getElementById('decisionModal').style.display = 'none';
        }
    </script>

</body>

</html>