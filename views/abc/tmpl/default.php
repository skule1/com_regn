<?php

use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;

$wa = JFactory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/abc.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/abc.js',
    [],
    ['defer' => true]
);



?>

    <form action="" method="POST">
        <table>
            <tr>
                <td><input class="btn1" type="submit" name="regnskapsmal" value="regnskapsmal"></td>
                <td><button class="btn1" type="submit" name="kontoplan" value="kontoplan">kontoplan</td>
                <td><input class="btn1" type="submit" name="saldo" value="saldo"></td>
                <td><input class="btn1" type="submit" name="budsjett" value="budsjett"></td>
                <td><input class="btn1" type="submit" name="firma" value="firma"></td>

            </tr>
        </table>
    </form>
    <br>

<?php
$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

if ($name)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';

if (isset($_POST["saldo"])) {
//    echo $_POST["saldo"] . '<br>';
    echo $this->loadTemplate('saldo');
    return;
}

if (isset($_GET["import_csv"])) {

    echo $this->loadTemplate('csv');
}


if (isset($_POST["budsjett"])) {
    echo $_POST["budsjett"] . '<br>';
    echo $this->loadTemplate('budsjett');
    return;
}

if (isset($_POST["funksjon"])) {

    $funk = $_POST["funksjon"];
    echo $this->loadTemplate('kontoplan');
    return;
}

if (isset($_POST["funksjon1"])) {

    $funk = $_POST["funksjon1"];
    echo $this->loadTemplate('saldo');
    return;
}

if (isset($_POST["funk"])) {

    $funk = $_POST["funksjon"];
    $funk1 = $_POST["funk"];
    echo $this->loadTemplate('kontoplan');
    return;
}

if (isset($_POST["kontoplan"])) {
    //echo $_POST["kontoplan"] . '<br>';
    echo $this->loadTemplate('kontoplan');
    return;
}
if (isset($_POST["budsjett"])) {
    echo $this->loadTemplate('budsjett');
    return;
}

if (isset($_GET["nykonto"])) {
    echo $this->loadTemplate('lag_konto');
    return;
}
if (isset($_POST["oppd"])) {
    echo $_POST["oppd"] . '<br>';
    echo $this->loadTemplate('regnskapsmal');
    return;
}

if (isset($_POST["regnskapsmal"])) {
    echo $_POST["regnskapsmal"] . '<br>';
    echo $this->loadTemplate('regnskapsmal');
    return;
}

if (isset($_POST["firma"])) {
    echo $this->loadTemplate('firma');
    return;
}
if (isset($_POST["upload"])) {
    //  echo $_POST["konto"] . '<br>';
    // $filename = $_POST["csv_file"];
    echo $this->loadTemplate('kontoplan');
    return;
}
if (isset($_POST["csv_file"])) {
    // $filename = $_POST["csv_file"];
    echo $this->loadTemplate('kontoplan');
    return;
}

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;
//oppd=Opprett+ny+mal
if ($username) {



} else {
    $model = $this->getModel('abc');
    $databaser = $model->scann_klientbaser();
    //$model->oppdater_klienter($databaser);
    $klienter = $model->klienter();

?>
    <form action="">
        <table>
            <tr>
                <td>
                    <button type="button" onclick="button()">Ny klient</button>
                </td>
            </tr>
            <tr>
                <th>
                    Firma
                </th>
                <th>
                    Kontaktperson
                </th>
                <th>
                    Telefon
                </th>
                <th>
                    E-post
                </th>
                <th>
                    Database
                </th>
                <th>
                    Brukernavn
                </th>
                <th>
                    Passord
                </th>
                <th>
                    Kontaktperson
                </th>
            </tr>
            </tr>
            <?php
            if ($klienter)
                foreach ($klienter as $klt) {
                    echo '<tr><td><input class="td1" type="text" value="' . $klt->firma
                        . '"</td><td><input class="td1" type="text" value="' . $klt->kontaktperson
                        . '"</td><td><input class="td1" type="text" value="' . $klt->telefon
                        . '"</td><td><input class="td1" type="text" value="' . $klt->epost
                        . '"</td><td><input class="td1" type="text" value="' . $klt->folder_name
                        . '"</td><td><input class="td1" type="text" value="' . $klt->brukernavn
                        . '"</td><td><input class="td1" type="text" value="' . $klt->passord
                        . '"</td></tr>';
                } ?>
            </tr>
            <tr>
                <td></td>
            </tr>
        </table>
        <div id="ny"></div>


    </form>

<?php
}
?>

