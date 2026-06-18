<html>

<body>

    <h1>
        <?php echo $this->msg; ?>
    </h1>

    <?php

    use Joomla\CMS\HTML\HTMLHelper;

    HTMLHelper::_('jquery.framework');
    defined('_JEXEC') or die;

    use Joomla\CMS\Factory;

    $wa = Factory::getApplication()->getDocument()->getWebAssetManager();

    // Register and load your CSS file
    $wa->registerAndUseStyle(
        'com_regn.styles',
        'components/com_regn/css/style.css'
    );

    $model = $this->getModel('resultat1');
    $konti = $model->konto1();
    ?>
    <form action="" name="myform">
        <table>
            <?php

            foreach ($konti as $konto) {

                // setter pilmarkør for ktonr lik gruppekode
                $ktonr = $konto->ktonr;
                if (mb_strlen($ktonr) < 4) {
                    $lbl = $konto->visn;  // leser verdi fra konfigurasjon senere. Nå er alle åpne
                    $mode = $lbl;
                    $gr = substr($ktonr, 0, 2);
                } else
                    $lbl = "&nbsp;&nbsp;&nbsp;";

                if (mb_strlen($gr) == 1) {
                    $prevgr=$gr;
                    if (($gr == substr($konto->ktonr, 0, 1) && ($mode == "v"))
                        ||   (mb_strlen($ktonr) < 4)
                    ) {

            ?>
                        <tr>
                            <td><input class="txt1" onclick="clk(<?php echo $konto->ktonr; ?>)"
                                    type="text" name="gg" id="<?php echo $konto->ktonr; ?>" value="<?php echo $lbl; ?>"></td>
                            <td class="t1"><?php echo $konto->ktonr; ?></td>
                            <td><?php echo $konto->navn; ?></td>
                            <td><?php echo $konto->type; ?></td>
                        </tr>
                    <?php } ?>
                    <?php
                } else {
                    if (($gr == substr($konto->ktonr, 0, 2) && ($mode == "v"))
                        ||   (mb_strlen($ktonr) < 4)
                    ) {

                    ?>
                        <tr>
                            <td><input class="txt1" onclick="clk(<?php echo $konto->ktonr; ?>)"
                                    type="text" name="gg" id="<?php echo $konto->ktonr; ?>" value="<?php echo $lbl; ?>"></td>
                            <td class="t1"><?php echo $konto->ktonr; ?></td>
                            <td><?php echo $konto->navn; ?></td>
                            <td><?php echo $konto->type; ?></td>
                        </tr>
                    <?php } ?>
                <?php
                }
                ?>
            <?php } ?>
        </table>
    </form>


</body>

</html>

<script>
    function clk(ktonr) {

        // alert("Hej med dig");
        let visn = document.getElementById(ktonr).value;
        console.log("Hej med dig", ktonr, visn);
        if (visn === ">")
            document.getElementById(ktonr).value = "v";
        else
            document.getElementById(ktonr).value = ">";
        visn = document.getElementById(ktonr).value;

        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=resultat1.visn()",
            data: ({
                //         mode: "oppdat_bev",
                ktonr: ktonr,
                visn: visn
            }),
            cache: false,
            success: function(tekst) {
                console.log("AJAX success:", tekst);
                // location.reload(); // Reload the page to reflect 
                window.location.reload();
                // document.getElementById('myForm').submit();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", status, error);
            }
        })
    }
</script>