<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h3>
        Rapporter
    </h3>

    <?php

    use Joomla\CMS\Factory;

    /** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */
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

    if (isset($_GET["rap"]))
        $rap = ($_GET["rap"]);
    else
        $rap = "Rapport1";

    $model = $this->getModel('klienter');
    $firma = $model->hent_firma();
    $rapport = $model->resmal($rap);
    ?>
    <select name="" id="rap" onchange="velg_rapport()">
        <option value="Rapport1"
            <?php if ($rap == "Rapport1") echo ' selected ' ?>>Rapport1</option>
        <option value="Rapport2"
            <?php if ($rap == "Rapport2") echo ' selected ' ?>>Rapport2</option>
        <option value="Rapport3"
            <?php if ($rap == "Rapport3") echo ' selected ' ?>>Rapport3</option>
    </select>
    <button>Eksporter</button>
    <button>Importer</button>

    <?php
    ?>
    <form action="" method="get" nargins="100 100 100 100">
        <table width="500" border="1" cellspacing="2" cellpadding="2">
            <table>
                <tabel>
                    <tr>
                        <th>Nr</th>
                        <th>ResBal</th>
                        <th>Navn</th>
                        <th>Nivå</th> 
                    </tr>
                    <?php
                    foreach ($rapport as $raplinje) {



                        echo '<tr><td><input type="text" style="width:20px;" value="' . $raplinje->nr . '"/></td><td><input type="text"  style="width:10px;" value="' . $raplinje->br . '"/></td><td><input type="text" value="' . $raplinje->tekst . '"/></td><td><input type="text" value="' . $raplinje->niva . '"/></td></tr>';
                    }
                    echo '</tabel></from>';

                    ?>
                    <style>
                        text {
                            align-items: center;

                        }
                    </style>

                    <script>
                        function velg_rapport() {
                            const rap = document.getElementById("rap").value;
                            console.log("velg_rapport", rap);
                            window.location.href = "/index.php?option=com_regn&view=klienter&layout=rapport&rap=" + rap;
                        }
                    </script>