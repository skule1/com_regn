//alert("script klienter");


function red_rapport() {
    console.log("red_rapporter");
    window.location.href = "/index.php?option=com_regn&view=klienter&layout=default_rapport";
}


function lag_kontoreg() {
    console.log("red_rapporter");
    window.location.href = "/index.php?option=com_regn&view=klienter&layout=rapport";
}



//alert("alert");

function regnskapsmal1() {
    const fil = document.getElementById('regnskapsmal').value;
    console.log("regnskapsmal", fil);
    // window.location.href = '<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=regnskapsmal&file=")); ?>' + encodeURIComponent(fil);
    // window.location.href = '<?php echo json_encode(Route::_("index.php?option=com_regn&view=klienter&layout=regnskapsmal")); ?>';
    // window.location.href = <?php echo json_encode( Route::_('index.php?option=com_regn&view=klienter&layout=regnskapsmal')); ?>;
    window.location.href = "/index.php?option=com_regn&view=klienter&layout=kontomal&file=" + fil;
}

function kontomal1() {
    console.log("kontomal1");
    const fil = document.getElementById('kontomal').value;
    // window.location.href = '<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=kontomal&file=")); ?>' + encodeURIComponent(fil);
    window.location.href = "/index.php?option=com_regn&view=klienter&layout=kontomal&file=" + fil;
}

function kontoplan() {
    console.log("lagKontplan");

    // window.location.href = "<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=lagKontplan")); ?>";
    window.location.href = "/index.php?option=com_regn&view=klienter&layout=kontoplan";

}


function kontosetup() {
    console.log("kontosetup");
    let fil = 'test';
    window.location.href = '<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=kontosetup&file=")); ?>' + encodeURIComponent(fil);
}


function ny_regnskapsmal() {
    aktiver_btn("bt1", false);
}

function ny_kontomal() {
    console.log("ny_kontomal");
    aktiver_btn("bt2", false);
}

async function achk() {

    var chk = document.getElementById('xchk');
    var sv = 1;
    if (chk.checked)
        sv = 1;
    else
        sv = 0;
    // alert("achk " + sv);
    console.log("achk2 ", chk);

    await $.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=klienter.achk",
        data: ({
            chk: sv
        }),
        cache: false,
        success: function (tekst) {
            console.log("success", tekst);
            // window.location.href + "&achk=" + tekst;;
            // //  console.log("Redirecting to achk=" + tekst);
            // document.getElementById('myForm').submit();
            // window.location.reload();

            const url = new URL(window.location.href);
            url.searchParams.set('chk', tekst);
            window.location.href = url.toString();
        }



    })
}



async function oppd(a) {
    const checkbox = document.getElementById(a + 'chk');
    const chk = checkbox.checked ? checkbox.value : null;
    // let kto1 = document.getElementById(a + '0').value;
    let kto = document.getElementById(a + '2').value;
    let ktonr = document.getElementById(a + '4').value;
    let navn = document.getElementById(a + '5').value;
    let klasse = document.getElementById(a + '6').value;
    // let saldo = document.getElementById(a + 'saldo').value;
    let saldo = document.getElementById(a + 'saldo')?.value ?? null;
    if (chk)
        console.log("oppd", a, 'on', kto, navn, klasse, saldo);
    else
        console.log("oppd", a, 'off', kto, navn, klasse, saldo);
    await $.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=klienter.oppd",
        data: ({
            chk: chk,
            // kto1: kto,
            // kto: ktonr,
            // navn: navn,
            // klasse: klasse,
            // saldo: saldo

            k1: kto,
            k2: saldo,
            k3: ktonr,
            k4: navn,
            k5: klasse,

        }),
        cache: false,
        success: function (tekst) {
            console.log("success", tekst);
        },



    })
}



function altemp(template) {
    console.log('altemp ' + template);
    const url = "index.php?option=com_regn&view=konto&layout=default_" + template + " &ktonr=" + document.getElementById("kto").value;
    console.log('url ', url);
    window.location.href = url;
}

// function ktoselect3() {
//   const selectedKto = document.getElementById("kto").value;
//   console.log('Selected Kto: ' + selectedKto);
//   // Lag en URL for å sende den valgte Ktonr til serveren
//   const url = "index.php?option=com_regn&view=konto&layout=default_bevegelser&ktonr=" + selectedKto;
//   console.log('URL for redirection: ' + url);
//   // Omdiriger til den nye URL-en
//   window.location.href = url;
// }

// function arselect1() {
//   const arselect = document.getElementById("arselect").value;
//   // alert('Selected Ar: ' + arselect);
//   console.log('Selected Ar: ' + arselect);
//   // Lag en URL for å sende den valgte Ktonr til serveren
//   const url = "index.php?option=com_regn&view=konto&layout=default&arselect=" + document.getElementById("arselect").value + "&regnskapsar=" + arselect;
//   console.log('URL for redirection: ' + url);
//   // Omdiriger til den nye URL-en
//   window.location.href = url;
// }


function arselect2() {
    console.log('arselect2 ');
    const url = new URL(window.location);
    url.searchParams.set("regnskapsar", document.getElementById("ar").value);
    //url.searchParams.set("sort", "name");

    window.history.replaceState({}, "", url);
    window.location.reload();
}

async function ar1() {
    const ar = document.getElementById("ar").value;
    console.log("ar", ar);
    await $.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=klienter.ar",
        data: ({
            ar: ar
        }),
        cache: true,
        success: function (tekst) {
            console.log("rett", tekst)
        },
        error: console.log("feil")
    })
}


async function sok12() {
    var search = document.getElementById("search").value;
    var kategori = document.getElementById("kategori").value;
    console.log("søk1: " + search + ", Kategori: " + kategori); // Log the search parameters for debugging
    await $.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=klienter.sok",
        data: ({
            sok: search,
            kategori: kategori
        }),
        cache: false,
        success: function (tekst) {
            console.log("success", tekst);

        }
    })
}

function xchk() {

    console.log("xchk");
}


function button() {

    console.log("button");
    var img = '<form name="regnmal" action="" method="GET"><table><tr><td><label for="car">Velg regnskapsmal:</label>' +
        '<select id="car" name="car">  <option value="volvo">Volvo</option>  <option value="bmw">BMW</option>  <option value="audi">Audi</option></select>' +
        '<button type="submit" >Subm</button></tr></td></table></form>';
    document.getElementById("ny").innerHTML = img;
}


function ktoselect2() {

    const ktonr = document.getElementById("kto").value;
    console.log('ktoselect2 ', ktonr);
    const url = new URL(window.location);
    url.searchParams.set("ktonr", document.getElementById("kto").value);
    //url.searchParams.set("sort", "name");

    window.history.replaceState({}, "", url);
    window.location.reload();
}


function perselect2() {
    console.log('perselect2 ');
    const url = new URL(window.location);
    url.searchParams.set("periode", document.getElementById("periode").value);

    //url.searchParams.set("sort", "name");
    window.history.replaceState({}, "", url);
    window.location.reload();

}

function antallselect() {
    console.log('antallselect ');
    const url = new URL(window.location);
    url.searchParams.set("antall", document.getElementById("antall").value);

    //url.searchParams.set("sort", "name");
    window.history.replaceState({}, "", url);
    window.location.reload();

}


function sok1() {
    var search = document.getElementById("search").value;
    var kategori = document.getElementById("kategori").value;
    if (kategori === "belop intervall") {
        document.getElementById("til").hidden = false;
        document.getElementById("til1").hidden = false;
        document.getElementById("fra").hidden = false;
        document.getElementById("fra1").hidden = false;
        document.getElementById("kategori").value = "belop intervall";
    }
    // else {
    //   document.getElementById("til").hidden = true;
    //   document.getElementById("til1").hidden = true;
    //   document.getElementById("fra").hidden = true;
    //   document.getElementById("fra1").hidden = true;
    // }
    // document.getElementById("til").hidden = false;
    // document.getElementById("til1").hidden = false;
    // document.getElementById("fra").hidden = false;
    // document.getElementById("fra1").hidden = false;  



    console.log("søk1: " + search + ", Kategori: " + kategori); // Log the search parameters for debugging
    const url = new URL(window.location);
    url.searchParams.set("search", document.getElementById("search").value);
    url.searchParams.set("kategori", document.getElementById("kategori").value);
    //url.searchParams.set("sort", "name");
    window.history.replaceState({}, "", url);
    window.location.reload();

}


function funksjonsubmit() {

    console.log("test funksjonsubmitst");
    window.location.href = "?funk=true";
    console.log("Redirecting to funk=true");
    document.getElementById('myForm').submit();
}

function klassesubmit() {
    console.log("klassesubmit");
    document.getElementById('myForm').submit();
}

async function lag_konti() {
    console.log("lag_konti");
    await $.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=klienter.lag_konti",
        cache: false,
        success: function (tekst) {
            console.log("success", tekst);
            document.getElementById('myForm').submit();
        }
    })
}








