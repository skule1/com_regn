<!DOCTYPE html>
<html lang="nb">

<head>
	<meta charset="UTF-8">
	<title>Min Registrering</title>
</head>

<script>
	function aktiver_btn(btnid, mode) {
		document.getElementById(btnid).disabled = mode;
		console.log("aktiver_btn", btnid, mode);
	}
</script>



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

if (isset($_GET['layout'])) {
	if ($_GET['layout'] == 'regnskapsmal')
		echo $this->loadTemplate('regnskapsmal');
	else if ($_GET['layout'] == 'kontomal')
		echo $this->loadTemplate('kontomal');
	else if ($_GET['layout'] == 'lagKontplan')
		echo $this->loadTemplate('lagKontplan');
	else if ($_GET['layout'] == 'kontosetup')
		echo $this->loadTemplate('kontosetup');
	return;
}


global $model;
$model = $this->getModel('klienter');
$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;
if ($username)
	echo '<h3>Klient: ' . $username . '</h3>';

$fil = 'fil.txt';
$firma = $model->hent_firma();
$kl = kontomaler();
if ($firma) {
	if ($firma["kontoplan"] == '')
		$kontoplan = 'Ikke valgt';
	else
		$kontoplan = $firma["kontoplan"];
	//kontomaler();
}

function kontomaler()
{
	$dir = "C:\\csv\\kontomaler";

	$files = scandir($dir);
	array_unshift($files, "#Velg mal#");
	return $files;
}


function liste()
{
	include 'import.php';   //$importfolder

	//    $dir = "c:/sql/klientmaler";
	$dir = $importfolder;
	echo 'importfiler: ' . $importfolder . '|' . $dir . ' <br>';
	$files = scandir($dir);
	array_unshift($files, "#Velg mal#");
	return $files;
}
?>
<form action="" method="get">
	<table>
		<tr>
			<!-- <td><input type="button" value="Velg regnskapsmal" onclick="regnskapsmal()"></td>
			<td><input type="button" value="Velg kontomal" onclick="kontomal()"></td>
			<td><input type="button" value="Lag kontplan" onclick="lagKontplan()"></td> -->

			<td><input class="txt" type="text" name="" value="Valgt regnskapsmal:"></td>
			<td><select name="" id="regnskapsmal" onchange="ny_regnskapsmal()">
					<?php
					foreach (liste() as $file) {
						if ($file != '.' && $file != '..') {
							echo '<option value="' . $file . '"';
							if ($firma && $firma["regnskapsmal"] == $file) {
								echo ' selected';
							}
							echo '>' . $file . '</option>';
						}
					} ?>
				</select></td>
			<td><button type="button" id="bt1" onclick="regnskapsmal1()">Velg</button></td>
			<td>Velg først en regnskapsmal</td>
		</tr>
		<tr>
			<td><input class="txt" type="text" name="" value="Valgt kontomal:"></td>
			<td><select name="" id="kontomal" onchange="ny_kontomal()">
					<?php
					foreach (kontomaler() as $file) {
						if ($file != '.' && $file != '..') {
							echo '<option value="' . $file . '"';
							if ($firma && $firma["kontomal"] == $file) {
								echo ' selected';
							}
							echo '>' . $file . '</option>';
						}
					} ?>
				</select></td>

			<td><button type="button" id="bt2" disabled onclick="kontomal1()">Velg</button></td>
		</tr>
		<tr>
			<td><input class="txt" type="text" name="" value="Rediger kontoplan:"></td>
			<td><input type="text" name="" value="<?php echo $kontoplan ?>"></td>
			<td><button type="button" id="bt3" disabled onclick="lagKontplan()">Lag</button></td>
		</tr>

		<tr>
			<td><input class="txt" type="text" name="" value="Rediger kontoliste:"></td>
			<td><input type="text" name="" value="Ikke valgt"></td>
			<td><button type="button" id="bt4" disabled onclick="kontosetup()">Lag</button></td>
		</tr>
		<tr>
			<td><input class="txt" type="text" name="" value="Firmaoplysninger:"></td>
			<td><input type="text" name="" value="Ikke valgt"></td>
			<td><button type="button" id="bt5" disabled onclick="lagKontplan()">Lag</button></td>
		</tr>

	</table>
</form>
<?php
if ($firma) {
	if ($firma["regnskapsmal"]) {
?>
		<script>
			aktiver_btn("bt1", true);
			aktiver_btn("bt2", false);
		</script>
	<?php
	}
	if ($firma["kontomal"]) {
	?>
		<script>
			aktiver_btn("bt2", true);
			aktiver_btn("bt3", false);
		</script>
	<?php
	}
	if ($firma["kontoplan"]) {
	?>
		<script>
			// aktiver_btn("bt3", true);
			aktiver_btn("bt4", false);
		</script>
<?php
	}
}
?>
<script>
	
</script>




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