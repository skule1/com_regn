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

/*
loadResult() : single value from one resourcebundle_get_error_code
loadRow() : Single record use index id   (returns an indexed array from a single record in the table:)
loadAssoc() : Single record  use fieldname      (returns an associated array from a single record in the table:)
loadObject() : php object (loadObject returns a PHP object from a single record in the table:)
loadColumn() : all records from a singel coloumn (returns an indexed array from a single column in the table:)
loadColumn($index)  : all records from multiple records (returns an indexed array from a single column in the table:)
loadRowList() :     (returns an indexed array of indexed arrays from the table records returned by the query:)
loadAssocList()  :  (returns an indexed array of associated arrays from the table records returned by the query:)
loadAssocList($key) :  (returns an associated array - indexed on 'key' - of associated arrays from the table records returned by the query:)
loadAssocList($key, $column) :  ( returns an associative array, indexed on 'key', of values from the column named 'column' returned by the query:)
loadObjectList()  :  (returns an indexed array of PHP objects from the table records returned by the query:)
loadObjectList($key) :  (returns an associated array - indexed on 'key' - of objects from the table records returned by the query:)
https://docs.joomla.org/Special:MyLanguage/Selecting_data_using_JDatabase 
*/



use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;


// $wa = JFactory::getApplication()
//     ->getDocument()
//     ->getWebAssetManager();
// $wa->useScript('jquery');
// $wa->registerAndUseStyle(
//     'com_regn.style',
//     'components/com_regn/css/registrering.css'
// );

$wa = Factory::getApplication()
  ->getDocument()
  ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/registrering.css'
);

$wa->registerAndUseScript(
  'com_regn.script',
  'components/com_regn/js/konto.js',
  [],
  ['defer' => true]
);

// echo $this->loadTemplate('kontoliste');

if (isset($_GET["linje"]))
  echo $this->loadTemplate('kontoliste');
?>


<h1>
  <?php echo $this->msg; ?>
</h1>


<style>
  /* body {
    font-family: Arial, sans-serif;
  }

  .tab {
    overflow: hidden;
    border: 1px solid #ccc;
    background-color: #f1f1f1;
  }

  .tab button {
    background-color: inherit;
    float: left;
    border: none;
    outline: none;
    cursor: pointer;
    padding: 14px 16px;
    font-size: 16px;
  }

  .tab button:hover {
    background-color: #ddd;
  }

  .tab button.active {
    background-color: #ccc;
  }

  .tabcontent {
    display: none;
    padding: 15px;
    border: 1px solid #ccc;
    border-top: none;
  } */
</style>

<php
  echo 'ttt<br>' ;
  <script>
  function openTab(evt, tabName) {
  var i, tabcontent, tablinks;

  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display="none" ;
    }

    tablinks=document.getElementsByClassName("tablink");
    for (i=0; i < tablinks.length; i++) {
    tablinks[i].classList.remove("active");
    }

    document.getElementById(tabName).style.display="block" ;
    evt.currentTarget.classList.add("active");
    }

    window.onload=function() {
    document.getElementById("defaultTab").click();
    };
    </script>
    <?php
    if (isset($_GET["funk"])) {
      if ($_GET["funk"] == "budsjett") {
        echo $this->loadTemplate('budsjett');
      }
      return;
    }


    ?>

    <form method="post" action="submit.php">

      <div class="tab">

        <button type="button" class="tablink" id="defaultTab"
          onclick="openTab(event,'bevegelser')">
          Bevegelser
        </button>

        <button type="button" class="tablink"
          onclick="openTab(event,'kontoliste')">
          kontoliste
        </button>

        <button type="button" class="tablink"
          onclick="openTab(event,'budsjett')">
          Budsjett
        </button>

        <button type="button" class="tablink"
          onclick="openTab(event,'export')">
          Eksport
        </button>

     
        <button class="tablink" onclick="openTab(event, 'sok')">Søk</button>
        <button class="tablink" onclick="openTab(event, 'Kontoliste')">Rapportlinjer</button>
        <button class="tablink" onclick="openTab(event, 'Kontoinfo')">Kontoinfo</button>
        <button class="tablink" onclick="openTab(event, 'Saldoliste')">Saldoliste</button>
        <button class="tablink" onclick="openTab(event, 'Sporring')">Kunder</button>
        <button class="tablink" onclick="openTab(event, 'Rapporter')">Leverandører</button>

      </div>



    </form>


    <div id="bevegelser" class="tabcontent">
      <?php
      echo $this->loadTemplate('bevegelser');
      ?>

    </div>

    <div id="kontoliste" class="tabcontent">
      <?php
      echo $this->loadTemplate('kontoliste');
      ?>

    </div>
    <div id="budsjett" class="tabcontent">
      <?php echo $this->loadTemplate('budsjett'); ?>
    </div>