erytet

<?php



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
    'components/com_regn/js/abc.js',
    [],
    ['defer' => true]
);


if (isset($_POST["saldo"])) {
    echo $_POST["saldo"] . '<br>';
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

if (isset($_POST["upload"])) {
  //  echo $_POST["konto"] . '<br>';
    $filename = $_POST["csv_file"];
    echo $this->loadTemplate('kontoplan');
    return;
}
if (isset($_POST["csv_file"])) {
    $filename = $_POST["csv_file"];
    echo $this->loadTemplate('kontoplan');
}


//oppd=Opprett+ny+mal

else {


?>

    <form action="" method="POST">
        <table>
            <tr>
                <td><input  class="btn1" type="submit" name="regnskapsmal" value="regnskapsmal"></td>
                <td><button  type="submit" name="kontoplan" value="kontoplan"  >kontoplan</td>
                <td><input class="btn1" type="submit" name="saldo" value="saldo"  ></td>
                <td><input class="btn1" type="submit" name="budsjett" value="budsjett"  ></td>
                <td><input class="btn1" type="submit" name="firma" value="firma" ></td>
                <td><button class="btn1" type="button" name="firma" value="firma" ></td>
            </tr>
        </table>
    </form>
    <br>

<?php
}
?>