

    <form action="" method="POST">
        <table>
            <tr>
                <td><input  class="nykto" type="submit" name="regnskapsmal" value="regnskapsmal"></td>
                <td><button  type="submit" name="kontoplan" value="kontoplan">kontoplan</td>
                <td><input class="btn1" type="submit" name="saldo" value="saldo" ></td>
                <td><input class="btn1" type="submit" name="budsjett" value="budsjett" ></td>
                <td><input class="btn1" type="submit" name="firma" value="firma" ></td>
                <td><button class="btn1" type="button" name="firma" value="firma" ></td>
            </tr>
        </table>
    </form>
    <br>


<select name="velg" id="">Velg oppdatering
    <option value="trans">Transaksjonsregister </option>
    <option value="hist">Historikk</option>

</select>
<?php
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;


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


$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;
$model = $this->getModel('abc');
$regnskapsar =   $model->ar(); // date("Y");
$poster = $model->hent_poster('ktomal', 'Alle', 'Valgte');
$model->opprett_trans($poster);
$model->opprett_saldoliste($poster,$regnskapsar);
//$model->lag_kontoplan($poster);
$model->kopier_kto();
$model->lag_ny_kto($poster);
if ($user->authProvider[0]!="r")
    $user->authProvider=substr($user->authProvider,1);
$model->oppdater_user($user);

//går til budsjett
    echo $this->loadTemplate('budsjett');

    return;
