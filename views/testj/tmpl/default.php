




<h1><?php echo $this->msg; ?></h1>
<?php

use Joomla\CMS\Factory;
// $document = $app->getDocument();
// $wa = $document->getWebAssetManager();
// use Joomla\CMS\WebAsset\WebAssetManager;


$wa = Factory::getApplication()
    ->getDocument()
    ->getWebAssetManager();

$wa->useScript('jquery');

// $wa->registerAndUseStyle(
//     'com_regn.testj',
//     'components/com_regn/css/testj.css'
// );

$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/testj.js',
    [],
    ['defer' => true]
);



$user = JFactory::getUser();
$username = $user->username;
if ($username)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';
?>
<?php

?>

<form action="">
    <table>
        <tr>
            <td><input type="text" onclick="test()" name="3" id="3"></td>
        </tr>
    </table>
</form>
<?php
?>




