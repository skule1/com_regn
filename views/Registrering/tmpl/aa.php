$wa = Factory::getApplication()
    ->getDocument()
    ->getWebAssetManager();

$wa->registerAndUseStyle(
    'com_regn.ktoimp',
    'components/com_regn/css/ktoimp.css'
);


$wa->registerAndUseScript(
    'com_regn.registrering',
    'components/com_regn/js/registrering.js',
    [],
    ['defer' => true]
);

