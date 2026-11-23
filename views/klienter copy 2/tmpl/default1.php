<!DOCTYPE html>
<html lang="nb">

<head>
	<meta charset="UTF-8">
	<title>Min Registrering</title>
</head>

<script>
	function aktiver_btn(btnid, mode) {
		mode = !mode;
		console.log("aktiver_btn", btnid, mode);
		document.getElementById(btnid).disabled = mode;
		console.log("aktiver_btn", btnid, mode);
	}
</script>



<?php
//echo phpinfo();

defined('_JEXEC') or die('Restricted access');
echo '<h1>Klienter</h1>';

use Joomla\CMS\Factory;
// use Joomla\CMS\Router\Route;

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

global $model;
$model = $this->getModel('klienter');
//$firma = $model->hent_firma();






$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

// if (isset($_GET['chk'])) {
// 	$id = $_GET["chk"];
// 
?><script>
	// 		slett_klient('.$id.')
	// 	
</script><?php
			// 			}


			if ($username) {
				if (isset($_GET['file']))
				// if ($_GET['file'] == 'kontosetup')
				{
					$retfile = $_GET['file'];
					// $firma->kontomal = $retfile;
					// $model->oppdater_firma($firma);
				}

				$url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
				// echo $url;

				$input = Factory::getApplication()->input;
				$layout = $input->getCmd('layout');

				// if ($layout === 'kontoplan') {

				// 	echo $this->loadTemplate('kontoplan');
				// 	return;
				// } else{


				if (isset($_GET['layout'])) {
					if ($_GET['layout'] == 'regnskapsmal')
						echo $this->loadTemplate('regnskapsmal');
					else if ($_GET['layout'] == 'kontomal')
						echo $this->loadTemplate('kontomal');
					else if ($_GET['layout'] == 'kontoplan')
						echo $this->loadTemplate('kontoplan');
					else if ($_GET['layout'] == 'kontosetup')
						echo $this->loadTemplate('kontosetup');
					else if ($_GET['layout'] == 'rapport')
						echo $this->loadTemplate('rapport');

					return;
				}

				echo '<h3>Klient: ' . $username . '</h3>';

				$fil = 'fil.txt';
				$firma = $model->hent_firma();
				// $kl = kontomaler();
				if ($firma) {
					if ($firma->kontoplan == '')
						$kontoplan = 'Ikke valgt';
					else
						$kontoplan = $firma->kontoplan;
					//kontomaler();
				}




				echo '		<script>
			aktiver_btn("bt1", false);
			aktiver_btn("bt2", false);
			aktiver_btn("bt3", true);
			aktiver_btn("bt4", false);
			aktiver_btn("bt5", true);
		</script>';
			}
			function kontomaler()
			{
				$dir = "C:\\csv\\kontomaler";

				$files = scandir($dir);
				//	array_unshift($files, "#Velg mal#");
				return $files;
			}


			function liste1()
			{

				include 'import.php';   //$importfolder

				//    $dir = "c:/sql/klientmaler";
				$dir = $importfolder;
				echo 'importfiler: ' . $importfolder . '|' . $dir . ' <br>';
				$files = scandir($dir);
				array_unshift($files, "#Velg mal#");
				return $files;

			?>

	<form action="" method="get">
		<table>
			<tr>
				<!-- <td><input type="button" value="Velg regnskapsmal" onclick="regnskapsmal()"></td>
			<td><input type="button" value="Velg kontomal" onclick="kontomal()"></td>
			<td><input type="button" value="Lag kontplan" onclick="lagKontplan()"></td> -->

				<td><input class="txt" type="text" name="" value="Valgt regnskapsmal:"></td>
				<td><select name="" id="regnskapsmal" onchange="ny_regnskapsmal2()">
						<?php
						foreach (liste() as $file) {
							if ($file != '.' && $file != '..') {
								echo '<option value="' . $file . '"';
								if ($firma && $firma->regnskapsmal == $file) {
									echo ' selected';
								}
								echo '>' . $file . '</option>';
							}
						} ?>
					</select></td>
				<td><button type="button" id="bt1" onclick="regnskapsmal1()">Opprett</button></td>
				<td>Velg først en regnskapsmal</td>
			</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="Kontomal:"></td>
				<td><select name="" id="kontomal" onchange="ny_kontomal()">
						<?php
						foreach (kontomaler() as $file) {
							if ($file != '.' && $file != '..') {
								echo '<option value="' . $file . '"';
								if ($firma && $firma->kontomal == $file) {
									echo ' selected';
								}
								echo '>' . $file . '</option>';
							}
						} ?>
					</select></td>

				<td><button type="button" id="bt2" onclick="kontomal1('opprett')">Opprett</button></td>
				<td><button type="button" id="bt1" onclick="kontomal1('red')">Rediger</button></td>
			</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="kontoplan:"></td>
				<td><input type="text" name="" value="<?php echo $kontoplan ?>"></td>
				<td><button type="button" id="bt3" onclick="kontoplan()">Rediger</button></td>
			</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="Rediger rapportmaler:"></td>
				<td><input type="text" name="" value="<?php echo $kontoplan ?>"></td>
				<td><button type="button" id="bt4" onclick="red_rapport()">Rediger</button></td>
			</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="Firmaoplysninger:"></td>
				<td><input type="text" name="" value="Ikke valgt"></td>
				<td><button type="button" id="bt5" onclick="lagKontplan()">Rediger</button></td>
			</tr>

		</table>
	</form>

	<?php

				//setter status på knapper
				if ($firma) {
					if ($firma->regnskapsmal) {

	?>
			<script>
				aktiver_btn("bt1", true);
				aktiver_btn("bt2", false);
			</script>
		<?php
					}
					if ($firma->kontomal) {


		?>
			<script>
				aktiver_btn("bt1", false);
				aktiver_btn("bt2", true);
				aktiver_btn("bt3", false);
			</script>
		<?php
					}

					if ($firma->kontoplan) {


						echo '
		<script>
			aktiver_btn("bt1", false);
			aktiver_btn("bt2", false);
			aktiver_btn("bt3", true);
			aktiver_btn("bt4", true);
		</script>';
					}
				} else {

					$klienter = $model->klienter();

		?>

		<form action="" method="get">
			<button type="button" onclick="slett_klient(' . $klient->folder_name . ')">Velg funksjon</button>
			<table>
				<tr>
					<th>Velg</th>
					<th>Firma</th>
					<th>Telefon</th>
					<th>E-post</th>
					<th>Kontaktperson</th>
					<th>Database</th>
					<th>Brukernavn</th>
					<th>Passord</th>
					<th>Kontomal</th>
					<th>Ant Poster</th>
					<th>Ant timer</th>
				</tr>

		<?php
					foreach ($klienter as $klient) {

						echo '
<tr>
<td><input type="checkbox" name="chk" id="' . $klient->folder_name . 'chk"></td>
	<td>' . $klient->firma . '</td>
	<td>' . $klient->telefon . '</td>
	<td>' . $klient->epost . '</td>
	<td>' . $klient->kontaktperson . '</td>
	<td>' . $klient->folder_name . '</td>
	<td>' . $klient->brukernavn . '</td>
	<td>' . $klient->passord . '</td>
	<td>' . $klient->ktomal . '</td>
	<td>' . $klient->antallhist . '</td>
</tr>';
					}
				}
				echo '</table></form>';
			}
		?>
		<style>
			button:disabled {
				background-color: #ccc;
				color: #666;
				cursor: not-allowed;
				opacity: 0.6;
				border: 1px solid #999;
			}

			.txt {
				background-color: white;
				border: none;
				padding: 5px;
				width: 200px;
				text-align: right;
			}
		</style>