<?php
echo 'regnskapsmal<br>';

global $model;
$model = $this->getModel('klienter');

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



// start();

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
    echo 'regnskapsmalen '.$database.' er opprettet<br>';
}
