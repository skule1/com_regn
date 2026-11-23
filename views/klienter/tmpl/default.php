<!DOCTYPE html>
<html lang="nb">

<head>
	<meta charset="UTF-8">
	<title>Min Registrering</title>
</head>

<script>
	function aktiverbtn(btnid, mode) {
		mode = !mode;
		console.log("aktiver_btn", btnid, mode);
		// document.getElementById(btnid).disabled = mode;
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
// $session = Factory::getSession();
//$allSessionData = $session->all();



$wa = Factory::getApplication()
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
		if ($firma->kontomal == '')
			$kontomal = 'Ikke valgt';
		else
			$kontomal = $firma->kontomal;
		//kontomaler();
	}

	echo '		<script>
			aktiverbtn ("bt1", false);
			aktiverbtn ("bt2", false);
			aktiverbtn ("bt3", true);
			aktiverbtn ("bt4", false);
			aktiverbtn ("bt5", true);
		</script>';
?>

	<form action="" method="get">
		<table>
			<tr>
				<!-- <td><input type="button" value="Velg regnskapsmal" onclick="regnskapsmal()"></td>
			<td><input type="button" value="Velg kontomal" onclick="kontomal()"></td>
			<td><input type="button" value="Lag kontplan" onclick="lagKontplan()"></td> -->

				<td><input class="txt" type="text" name="" value="Valgt regnskapsmal:"></td>
				<td><select style="width:200px" name="" id="regnskapsmal" onchange="ny_regnskapsmal()">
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
				<!-- <td><button type="button" disabled style="background-color:blue;   font-weight: bold; color: white; border: none; " id="bt1" onclick="regnskapsmal2()" > Opprett</button></td> -->
				<td><button type="button" disabled  id="bt0" onclick="regnskapsmal2()" > Opprett</button></td>
				<td>Velg først en regnskapsmal</td>
			</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="Kontomal:"></td>
				<td><select style="width:200px" name="" id="kontomal" onchange="aktiverkontomalknapp()">   /*onchange aktiviser opprett.knapp*/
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

				<td><button type="button" id="bt2" onclick="kontomal1('opprett')"
				<?php if ((!$firma || $firma->kontomal) ) echo ' disabled'; ?>
				 >Opprett</button></td>
				<td><button type="button" id="bt1" onclick="kontomal1('rediger')" 
					<?php if (!$firma || !$firma->kontomal) echo ' disabled'; ?>		
				>Rediger</button></td>
			</tr>
			 <tr>
					<td><input class="txt" type="text" name="" value="kontoplan:"></td>
					<td><input type="text" name="" value="<?php echo $kontoplan ?>"></td>
					<td><button type="button" id="bt3" onclick="kontoplan()"
					<?php if (!$firma || !$firma->kontomal) echo ' disabled'; ?>
					 >Rediger</button></td>
				</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="Rediger rapportmaler:"></td>
				<td><input type="text" name="" value="<?php echo $kontoplan ?>"></td>
				<td><button type="button" id="bt4" onclick="red_rapport()" disabled>Rediger</button></td>
			</tr>
			<tr>
				<td><input class="txt" type="text" name="" value="Firmaoplysninger:"></td>
				<td><input type="text" name="" value="Ikke valgt"></td>
				<td><button type="button" id="bt5" onclick="lagKontplan()" disabled>Rediger</button></td>
			</tr>

		</table>
	</form>

	<?php





	// 			//setter status på knapper
	if ($firma) {
		if ($firma->regnskapsmal) {

	?>
			<script>
				("bt1", true);
				aktiverbtn("bt2", false);
			</script>
		<?php

		}
		if ($firma->kontomal) {


		?>
			<script>
				aktiverbtn("bt1", false);
				aktiverbtn("bt2", true);
				aktiverbtn("bt3", false);
			</script>
	<?php
		}

		if ($firma->kontomal) {


			echo '
		<script>
			aktiverbtn ("bt1", false);
			aktiverbtn ("bt2", false);
			aktiverbtn ("bt3", true);
			aktiverbtn ("bt4", true);
		</script>';
		}
	}
} else {
	/*
	if (isset($_GET["id"]))
		echo '<script>slett_klient("' . $_GET["id"] . '")</script>';
	*/
	?>

	<form action="" method="get">
		<!-- <button type="button" onclick="slett_klient( <?php echo $klient->folder_name; ?>)">Velg funksjon</button> -->
		<button type="button"
			onclick='slett_klient("reg100001")'>
			Velg funksjon
		</button>
		<table>
			<tr>
				<th width="50px">Velg</th>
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
		$klienter = $model->klienter();
		foreach ($klienter as $klient) {

			echo '
<tr>
<td><input type="checkbox"  style="width: 50px; text-align: right;" name="chk" id="' . $klient->folder_name . 'chk"></td>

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
		echo '
		</table>
	</form>';
	}
	function kontomaler()
	{
		$dir = "C:\\csv\\kontomaler";

		$files = scandir($dir);
		array_unshift($files, "&lt;Velg mal&gt;");
		return $files;
	}



	function liste()
	{
		include 'import.php';   //$importfolder

		//    $dir = "c:/sql/klientmaler";
		$dir = $importfolder;
		echo 'importfiler: ' . $importfolder . '|' . $dir . ' <br>';
		$files = scandir($dir);
		array_unshift($files,"&lt;Velg mal&gt;");
		return $files;
	}
		?>