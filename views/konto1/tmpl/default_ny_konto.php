<?php
defined('_JEXEC') or die;


//use Joomla\CMS\Factory;
//  Factory::getApplication();

use Joomla\CMS\Factory as JFactory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;

// Oppsett  for style og javascripts:

$wa = JFactory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/konto.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/konto.js',
    [],
    ['defer' => true]
);
$model = $this->getModel('konto');
$kontotyper = $model->kontotyper();
$kontoer = $model->kontoer();



?>

<form action="">
    <table>
        <tr>
            <th>Kontonr </th>
            <td><input type="text" name="" id=""></td>

        </tr>
        <tr>
            <th>Navn </th>
            <td><input type="text" name="" id=""></td>

        </tr>
        <tr>
            <th> <label for="regn-type">Kontotype:</label> </th>
            <td>
                <?php if ($kontotyper) {
                    echo '   <select class="sel1" name="kontotype" onclick="ny1()" id="kontotype">';
                    for ($i = 0; $i < count($kontotyper); $i++)
                        echo ' <option  class="sel1" value=' . $kontotyper[$i]->kontotype . '>' . $kontotyper[$i]->kontotype . '</option>  ';

                    echo ' <option value="ny">Ny</option> </select>';
                } else
                    echo '<input type="text" name="" id="ny2"  onchange="lny()">';
                ?>

            </td>
            <td><input type="text" name="" id="ny2" hidden onchange="lny()"></td>
        </tr>
        <tr>
            <th>ResBal </th>
            <td>
                <select class="sel1" name="resbal" id="resbal">
                    <option value="ja">Resultat</option>
                    <option value="nei">Balanse</option>
                </select>
        </tr>
    </table>
</form>


<style>
    th {

        text-align: right;
        padding-right: 10px;
        color: black;
        width: 100px;
    }


    .sel1 {
        width: 180px;
        background-color: white;
        border: 1px solid #a85f5f;
        height: 32px;
    }
</style>

<script>
    function ny1() {
        let kontotype = document.getElementById("kontotype").value;
        console.log("Ny kontotype", document.getElementById("kontotype").value);
        if (kontotype === "ny") {
            document.getElementById("ny2").hidden = false;
            document.getElementById("ny2").focus();
        } else {
            document.getElementById("ny2").hidden = true;
        }
    }

    function test() {
        console.log("Test");
    }
</script>