<!DOCTYPE html>
<html lang="nb">

<head>
	<meta charset="UTF-8">
	<title>Min Registrering</title>
</head>

<?php
//echo phpinfo();

defined('_JEXEC') or die('Restricted access');
echo '<h1>Klienter</h1>';

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
//	echo $this->loadTemplate('reg'); 
$session = Factory::getSession();
//$allSessionData = $session->all();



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



echo 'default<br>';


$model = $this->getModel('klienter');
$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

//$firma = $model->firma(); //henter fra firmaregisteret på klientdatabasen
// if (!$firma)
// 	$$user->authProvider = $model->opprett_klient($username);  // oppretter firmaregisteret hvis det ikke finnes	
// else
// 	// må sjekke om klienten virkelig finnes i klientregistert og database:
// $klient = $model->hent_klient1($user->authProvider);   // henter klientdata  fra klientdatabase hvis klienten finnes
// $klienter = $model->klienter();
// if (!$klient)  // slette databasedef hvis klienten ikke finnes
// 	$klient = $model->opprett_klient_klient($user);
// //	$user->authProvider = null;
// // sjekke om firmaregistert finnes i databasen
if (isset($_GET['achk'])) {
	echo $this->loadTemplate('kto');
	return;
}

if (isset($_GET['kontoplan'])) {
	echo $this->loadTemplate('kontoplan');
	return;
}

if (isset($_GET['ny'])) {
	echo $this->loadTemplate('ny');
	return;
}

if (isset($_GET['ny'])) {
	echo 'ny<br>';
	// $database = $model->get_database();
	if ($user->authProvider[0] != "r")
		$user->authProvider = substr($user->authProvider, 1);
	$model->oppdater_user($user);  // oppdaterer user i joomla og firma i klienten

	// $model = $this->getModel('klienter');
	$regnskapsar =   $model->ar();
	$model->oppdater_saldo($regnskapsar);
	$model->kopier_kto();
}
/*
Xregyyyy - ny klient som ikke har gjennomført registrering, ingen firmainformasjon, ingen mal, ingen database
$regyyyy - klient som har gjennomført registrering, har firmainform	, men mangler kontoplan
regyyyy - klient som har gjennomført registrering og initialisering, har mal og database	


*/


// if ($name)
// 	echo '<h5>Klient: ' . $user->name . '<br></h5>';
// else {
// 	$model->scann_klienter();
// 	echo '<a href="https://example.com"><button>Go to Example</button></a>';
// }
if ($username) {
	if (($user->authProvider)) { //} && ($firma)) {
		$session->set('klient', $username);
		if ($user->authProvider[0] == "r")
			echo $this->loadTemplate('firma');
		else if ($user->authProvider[0] == "X")
			echo $this->loadTemplate('reg');
		else if ($user->authProvider[0] == "$") // klientinfo oppdatert, fortsetter til kto
			echo $this->loadTemplate('kto');
	} else {   // henter regnskapsmal
		$database = $model->opprett_klient($username);  // opprett ny databasemappe for klient, men ingen oppdatering av user og klienter
		$database = "X" . $database;  // indikerer at det er en ny klient som må initialiseres	
		$user->authProvider = $database;
		$model->oppdater_user($user);  // oppdaterer user i joomla og firma i klienten
		echo $this->loadTemplate('reg'); // hopper over til registrering
		// 	$fil = $model->hent_filnavn();
		// 	if ($fil)
		// 		$model->hent_mal($database, $fil);

		// 	$session->set('klient', $username);
		// 	echo $this->loadTemplate('reg');  // dette siftes ut med initialiseringsprosedyre
		// 	//	echo $this->loadTemplate('reg');  // dette siftes ut med initialiseringsprosedyre
	}
} else {
	// 	$session->clear('klient');
	// 	// if ($klienter)
	// 	// klientrap($klienter);
	// 	$klienter();
	// }
	// // // echo $this->loadTemplat




	// function klienter()
	// {

	//$model = $this->getModel('klienter');
	$databaser = $model->scann_klientbaser();
	$model->oppdater_klienter($databaser);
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




	<?php
}
	?>