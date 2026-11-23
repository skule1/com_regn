<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2005 - 2019 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');
include 'fc.php';


?>


<style>
  tabler {
    background-color: #f2f2f2;
    border: 0px solid black;
  }

  thr {
    background-color: #fa9797ff;
    /* border: 1px solid black;*/
  }

  ::-webkit-textfield-decoration-container {
    padding-right: 10px;


  }

  .dropdown {
    position: relative;
    display: inline-block;
    width: 250px;
    background: transparent;
  }

  .dropdown button {
    width: 100%;
    cursor: pointer;
    border: 1px solid #999;
    text-align: center;
  }

  .divst {

    border-width: 0ch;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: gray;
    min-width: 100%;
    border: 1px solid #999;
    max-height: 500px;
    overflow-y: auto;
    z-index: 1;
  }

  .dropdown-content label {
    display: block;
    padding: 8px;
    cursor: pointer;

    background-color: white;
  }

  .dropdown-content label:hover {
    background: #f1f1f1;
  }
</style>



}
<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
  function f_valg() {
    console.log("f_valg");
    document.getElementById("myForm").submit();
  }




  function toggleDropdown10() {
    const dropdown = document.getElementById("checkboxes");
    console.log("toggleDropdown", dropdown);
    dropdown.style.display =
      dropdown.style.display === "block" ? "none" : "block";
    console.log(dropdown.style.display)
    if (dropdown.style.display === "none") {
      document.getElementById("myForm").submit();
    }
  }
</script>

<h1>
  <?php echo $this->msg; ?>
</h1>

<?php

$wa = JFactory::getApplication()
  ->getDocument()
  ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/saldo.css'
);
$wa->registerAndUseScript(
  'com_regn.script',
  'components/com_regn/js/saldo.js',
  [],
  ['defer' => true]
);
$user = JFactory::getUser();
$name = $user->name;
if ($name)
  echo '<h5>Klient: ' . $user->name . '<br></h5>';

//include 'style.css';

$model = $this->getModel('saldoliste');
$database = $model->get_database();
$regnskapsar = $model->firma()->regnskapsar;
$regnskapsarliste = $model->regnskapsarliste();
$firma = $model->firma();
$mode = 'saldo';
$fnkmode = "alle";

if (isset($_GET['arstall'])) {

  $regnskapsar = $_GET['arstall'];
  // echo 'årstall: '.$regsnkapsar,'<br>';
  // //   $periodenavn = $_GET['periodenavn'];
  // $firma->regnskapsar = $regnskapsar;
  //   $firma->periode = $periodenavn; 
  // $model->oppdater_firma($firma);
  if (isset($_GET["mode"]))
    $mode = $_GET["mode"];
  //echo 'mode: ' . $mode . '<br>';
  $fnkmode = $_GET["fnk"];
  //echo 'fnkmode:  ' . $fnkmode . '<br>';
}


// if (isset($GET["mode"]))
//   $mode = $_Get["mode"];
// echo 'mode: ' . $mode . '<br>';

if ((($_SERVER["REQUEST_METHOD"]) == "GET")) {
  if (isset($_GET['arstall']))
    $regnskapsar = $_GET["arstall"];
}


$nf = new \NumberFormatter('nb_NO', \NumberFormatter::CURRENCY);
$nf->setTextAttribute(\NumberFormatter::CURRENCY_CODE, 'NOK');
$nf->setSymbol(NumberFormatter::CURRENCY_SYMBOL, '');
$nf->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, 0);
// echo $nf->format(1);

//echo 'årstall: '.$arstall.'<br>';
?>
<form method="GET" id="myForm" action="<?php echo $_SERVER['PHP_SELF']; ?>">
  Regnskapsår:
  <!--select name="valgt_ar"-->
  <select id="ar" Name="arstall" Size="Number_of_options" onchange="(f_valg())" value="<?php echo $arstall ?>"
    onchange="f_valg()">
    <?php
    foreach ($regnskapsarliste as $ar) {
      // $ar = $ar['regnskapsar'];
      if ($ar == $regnskapsar)
        echo '<option value=' . $ar . ' selected>' . $ar . '</option>';
      else
        echo '<option value=' . $ar . '>' . $ar . '</option>';
    }
    echo '</select>';
    ?>


    <label for="fnk">Funksjon: </label>
    <select id="fnk" name="fnk" onchange="modevalg()">
      <option value="alle" <?php if ($fnkmode == "alle")
                              echo ' selected' ?>>Alle</option>
      <option value="balanse" <?php if ($fnkmode == "balanse")
                                echo ' selected' ?>>Balanse</option>
      <option value="resultat" <?php if ($fnkmode == "resultat")
                                  echo ' selected' ?>>Resultat</option>
    </select>
    <div class="dropdown">
      <button type="button" onclick="toggleDropdown10()">
        <?php

        if (isset($_GET['items'])) {
          $items = $_GET['items'];
          if (in_array(1, $items))
            echo "Nullsaldo ";
          if (in_array(2, $items))
            echo "Endringer ";
        } else
          echo 'Velg funksjoner';
        ?>
      </button>

      <div id="checkboxes" class="dropdown-content">
        <label>
          <input type="checkbox" name="saldo" value="1">

          Vise konti uten saldobeløp
        </label>


        <label>
          <input type="radio" name="valg" value="3">
          Vise kun endringer
        </label>
        <label>
          <input type="radio" name="valg" value="4">
          Vise saldo
        </label>
      </div>
    </div>

    <?php



    //echo 'årstall1: '.$arstall.'<br>';
    // if ($regnskapsar != "Alle")
    $saldoliste = $model->saldoliste($regnskapsar);
    //echo 'årstall2: '.$arstall.'<br>';



    echo '<br><br><form><table  border="1" >';
    ?>
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <ul>
        <li>
            <span class="folder"> folder</span>
            <ul class="nested">
                <li class="file-html"> index.html</li>
                <li class="file-html"> service.html</li>
                <li>
                    <span class="folder"> Database files</span>
                    <ul class="nested">
                        <li class="chart"> .csv</li>
                        <li class="chart"> products.tsv</li>
                        <li>
                            <span class="folder"> public Keys</span>
                            <ul class="nested">
                                <li class="key"> private.txt</li>
                                <li class="key"> public.txt</li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <span class="folder"> images</span>
                    <ul class="nested">
                        <li class="img"> user.jpg</li>
                        <li class="img"> profile.png</li>
                    </ul>

                </li>
            </ul>
        <li>
            <span class="folder"> css</span>
            <ul class="nested">
                <li class="file-css"> style.,min.css</li>
                <li class="file-css"> style.css</li>
            </ul>

        </li>

    </ul>
    <script>
        const folders = document.querySelectorAll('.folder');
        for (const folder of folders) {
            folder.onclick = () => {
                folder.classList.toggle('active');
                const target_list = folder.nextElementSibling;
                target_list.style.maxHeight = target_list.style.maxHeight ? null : '100vh';
            }
        }
    </script>
</body>

</html>
    </select>
    </form>


