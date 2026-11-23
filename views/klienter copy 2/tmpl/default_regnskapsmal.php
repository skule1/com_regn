<?php
echo 'regnskapsmal<br>';

global $model;
$model = $this->getModel('klienter');

if (isset($_GET['file'])) {
    $fil = $_GET['file'];
    //$svar = $model->hent_csv_kontomal($csvfil_liste);
    $user = JFactory::getUser();
    $username = $user->username;

    // $fil = $_POST["malfil"];
    if ($user->authProvider == '') {
        $database = $model->opprett_klient($username);
        $user->authProvider = $database;
    } else
        $database =   $user->authProvider;
    // if ($user->authProvider[0] == "X")
    //     $database = substr($user->authProvider, 1);
    // // else
    // //     $database = $user->authProvider;
    // if ($database[0]  != "r")   $database = substr($database, 1);
    $res = $model->hent_mal($database, $fil); // henter regnskapsmal og legger dt til klienten
    // if ($user->authProvider[0] == "X")
    //     $user->authProvider[0] = "$";  // skifter status
    // else if ($user->authProvider[0] == "r")
    //     $user->authProvider = "$" . $user->authProvider;
    $model->oppdater_user($user); //oppdaterer firma i klient og userinfo i user (admin)
    $firma = $model->hent_firma($database);
    $firma->regnskapsmal = $fil;
    $firma->folder_name = $database;
    $model->oppdater_firma($firma);
    echo 'regnskapsmalen ' . $database . ' er opprettet<br>';
    // echo $this->loadTemplate('');
    // echo $this->loadTemplate('kontomal');
    // $this->setLayout('default');
    // echo $this->loadTemplate();   // loads default.php
?>
    <script>
        window.location.href = "/index.php?option=com_regn&view=klienter";
    </script>
<?php
}
