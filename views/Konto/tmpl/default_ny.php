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



$wa = Factory::getApplication()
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



?>


<h1>
  <?php echo $this->msg; ?>
</h1>

<?php
// Simple PHP tabs demo: tab links + tab content panels.
// Tabs can be defined in PHP and rendered, or extended to come from a database.

$tabs = [
    'overview' => [
        'label'   => 'Oversikt',
        'heading' => 'Oversikt',
        'body'    => '<p>Her er en kort oversikt over prosjektet. Innholdet kan komme fra en database i stedet for en array.</p>',
    ],
    'details' => [
        'label'   => 'Detaljer',
        'heading' => 'Detaljer',
        'body'    => '<ul><li>Første punkt</li><li>Andre punkt</li><li>Tredje punkt</li></ul>',
    ],
    'settings' => [
        'label'   => 'Innstillinger',
        'heading' => 'Innstillinger',
        'body'    => '<p>Konfigurasjonsalternativer vises her.</p>',
    ],
    'help' => [
        'label'   => 'Hjelp',
        'heading' => 'Hjelp',
        'body'    => '<p>Trenger du hjelp? Ta kontakt med <a href="mailto:support@example.com">support</a>.</p>',
    ],
];

// Work out which tab is active: ?tab=... or the first tab by default.
$requested = isset($_GET['tab']) ? $_GET['tab'] : '';
$active = array_key_exists($requested, $tabs) ? $requested : array_key_first($tabs);

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Faner</title>
<style>
    :root {
        --border: #d8dee6;
        --accent: #2563eb;
        --muted:  #6b7280;
    }
    * { box-sizing: border-box; }
    body {
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        margin: 0;
        padding: 2rem;
        background: #f7f8fa;
        color: #111827;
        line-height: 1.5;
    }
    .wrap { max-width: 720px; margin: 0 auto; }

    .tabs__links {
        display: flex;
        flex-wrap: wrap;
        gap: .25rem;
        border-bottom: 1px solid var(--border);
    }
    .tablink {
        appearance: none;
        border: 1px solid transparent;
        border-bottom: none;
        background: transparent;
        padding: .6rem 1rem;
        font: inherit;
        color: var(--muted);
        cursor: pointer;
        border-radius: 8px 8px 0 0;
        margin-bottom: -1px;
        text-decoration: none;
        display: inline-block;
    }
    .tablink:hover { color: #111827; background: #eef1f6; }
    .tablink[aria-selected="true"],
    .tablink.active {
        background: #fff;
        color: var(--accent);
        border-color: var(--border);
        font-weight: 600;
    }

    .tabs__content {
        background: #fff;
        border: 1px solid var(--border);
        border-top: none;
        border-radius: 0 0 8px 8px;
        padding: 1.25rem;
    }
    .tabpanel { display: none; }
    .tabpanel.active { display: block; }
    .tabpanel h2 { margin-top: 0; font-size: 1.15rem; }
</style>
</head>
<body>
<div class="wrap">

    <!-- Tab links -->
    <nav class="tabs__links" role="tablist" aria-label="Faner">
        <?php foreach ($tabs as $id => $tab): ?>
            <a
                class="tablink<?= $id === $active ? ' active' : '' ?>"
                id="tablink-<?= e($id) ?>"
                href="?tab=<?= e($id) ?>"
                role="tab"
                data-tab="<?= e($id) ?>"
                aria-controls="tabpanel-<?= e($id) ?>"
                aria-selected="<?= $id === $active ? 'true' : 'false' ?>"
            ><?= e($tab['label']) ?></a>
        <?php endforeach; ?>
    </nav>

    <!-- Tab content -->
    <div class="tabs__content">
        <?php foreach ($tabs as $id => $tab): ?>
            <section
                class="tabpanel<?= $id === $active ? ' active' : '' ?>"
                id="tabpanel-<?= e($id) ?>"
                role="tabpanel"
                aria-labelledby="tablink-<?= e($id) ?>"
            >
                <h2><?= e($tab['heading']) ?></h2>
                <?= $tab['body'] /* trusted HTML — escape if it comes from users */ ?>
            </section>
        <?php endforeach; ?>
    </div>

</div>

<script>
// Progressive enhancement: switch tabs instantly, keep the URL in sync.
document.querySelectorAll('.tablink').forEach(function (link) {
    link.addEventListener('click', function (event) {
        event.preventDefault();

        var target = link.dataset.tab;

        document.querySelectorAll('.tablink').forEach(function (l) {
            var on = l === link;
            l.classList.toggle('active', on);
            l.setAttribute('aria-selected', on ? 'true' : 'false');
        });

        document.querySelectorAll('.tabpanel').forEach(function (panel) {
            panel.classList.toggle('active', panel.id === 'tabpanel-' + target);
        });

        // Update the address bar without a page reload.
        if (window.history && window.history.pushState) {
            window.history.pushState({ tab: target }, '', '?tab=' + encodeURIComponent(target));
        }
    });
});
</script>
</body>
</html>
