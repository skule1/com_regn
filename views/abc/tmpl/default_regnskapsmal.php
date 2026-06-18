aa

<?php
defined('_JEXEC') or die('Restricted access');


use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;
global $model;
$model = $this->getModel('abc');


// if (isset($_POST["oppd"])) {
//     echo $_POST["oppd"] . '<br>';
//     behandle_mal();
// }


if (isset($_POST["oppd"])) {
    behandle_mal($user); // oppdaterer klientbase med klientinfo, oppdater master/admin om det samme
    // $model->oppdater_user($user);
    echo $this->loadTemplate('kontoplan');
    return; // Stop executing the rest of 'special.php'
}
// $bruker=$model->hent_klient2($username);
// if ($bruker) {
// echo "<script>alert('Bruker er allerede opprettet');</script>";
// $app = \Joomla\CMS\Factory::getApplication();
// $template = $app->getTemplate(true);
// $app->setTemplate($template->template);
// return;

// }
$database = $model->opprett_klient($user);  // opprett databasemappe for klient
while (!$database[0]== "r") 
    $database = substr($database, 1);
$database = "X" . $database;  // indikerer at det er en ny klient som må initialiseres	
$user->authProvider = $database;
$model->oppdater_user($user);  // oppdaterer user i joomla og firma i klienten
include 'import.php';   //$importfolder

//    $dir = "c:/sql/klientmaler";
$dir = $importfolder;
//echo 'importfiler: ' . $importfolder . '|' . $dir . ' <br>';
$files = scandir($dir);
$list = [];
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        $list[] = $file;
    }
}
$database = "X" . $database;  // indikerer at det er en ny klient som må initialiseres	
$user->authProvider = $database;
$model->oppdater_user($user);  // oppdaterer user i joomla og firma i klienten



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
            <td colspan="2"><input type="submit" class="btn" name="oppd" value="Opprett ny mal">&nbsp;&nbsp; <input
                    type="submit" class="btn" disabled name="neste" value="Ingen endring, fortsett.."></td>
            </tr>
        </table>
    </form>
</div>

<?php
function behandle_mal($user)  //henter regnskapsmal og legger dt til klienten
{
    global $model;
    // $user = JFactory::getUser();
    $username = $user->username;

    $fil = $_POST["malfil"];
    if ($user->authProvider[0] == "X")
        $database = substr($user->authProvider, 1);
    else
        $database = $user->authProvider;
    //$model->ttt();
    $model->hent_mal($database, $fil); // henter regnskapsmal og legger dt til klienten
    if ($user->authProvider[0] == "X")
        $user->authProvider[0] = "$";  // skifter status
    else if ($user->authProvider[0] == "r")
        $user->authProvider = "$" . $user->authProvider;
    $model->oppdater_user($user); //oppdaterer firma i klient og userinfo i user (admin)

}
?>