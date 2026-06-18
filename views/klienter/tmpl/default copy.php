<style>
	th {

		margin-right: 10px;
		margin-left: 10px;
		padding: 10px 10px;
	}

	td {

		margin-right: 10px;
		margin-left: 10px;
		padding: 10px 10px;
	}

	.td1 {
		text-align: right;
		border: none;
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
//echo phpinfo();

defined('_JEXEC') or die('Restricted access');
echo '<h1>Klienter</h1>';

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
//	echo $this->loadTemplate('reg'); 
$session = Factory::getSession();
//$allSessionData = $session->all();


$model = $this->getModel('klienter');
$databaser=$model->scann_klientbaser();
$model->oppdater_klienter($databaser);
$klienter=$model->klienter();

?>
<form action="">
		<table>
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
		</table>
	</form>
<?php



















//$model->grant();
// $model1 = $this->getModel('RegnModelKonto');

// // $model1 = new  RegnModelResultat;

// $perioderstart = $model1->kontoer();













$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

$firma = $model->firma(); //henter fra firmaregisteret på klientdatabasen
// if (!$firma)
// 	$$user->authProvider = $model->opprett_klient($username);  // oppretter firmaregisteret hvis det ikke finnes	
// else
// 	// må sjekke om klienten virkelig finnes i klientregistert og database:
$klient = $model->hent_klient1($user->authProvider);   // henter klientdata  fra klientdatabase hvis klienten finnes
// $klienter = $model->klienter();
// if (!$klient)  // slette databasedef hvis klienten ikke finnes
// 	$klient = $model->opprett_klient_klient($user);
// //	$user->authProvider = null;
// // sjekke om firmaregistert finnes i databasen





if ($name)
	echo '<h5>Klient: ' . $user->name . '<br></h5>';
else {
	$model->scann_klienter();
	echo '<a href="https://example.com"><button>Go to Example</button></a>';
}
if ($username) {
	if (($user->authProvider)) { //} && ($firma)) {
		$session->set('klient', $username);
		if ($user->authProvider[0] == "r")
			echo $this->loadTemplate('firma');
		else if ($user->authProvider[0] == "X")
			echo $this->loadTemplate('reg');
		else if ($user->authProvider[0] == "$")
			echo $this->loadTemplate('balanse');
	} else {
		$database = $model->opprett_klient($username);
		$database = "X" . $database;  // indikerer at det er en ny klient som må initialiseres	
		$user->authProvider = $database;
		$model->oppdater_user($user);
		echo $this->loadTemplate('reg');
		// 	$fil = $model->hent_filnavn();
		// 	if ($fil)
		// 		$model->hent_mal($database, $fil);

		// 	$session->set('klient', $username);
		// 	echo $this->loadTemplate('reg');  // dette siftes ut med initialiseringsprosedyre
		// 	//	echo $this->loadTemplate('reg');  // dette siftes ut med initialiseringsprosedyre
	}
} else {
	$session->clear('klient');
	if ($klienter)
	klientrap($klienter);
}
// // echo $this->loadTemplate('firma');
function klientrap($klienter)
{
?>
	<form action="">
		<table>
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
		</table>
	</form>


<?php
}
