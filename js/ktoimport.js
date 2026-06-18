


function test() {

    alert("test");
}

function valg(mode, kto) {

    if (mode != 11)
        document.getElementById("chk_" + kto).checked = true;
    console.log("kto_", kto, mode);
}


function test2() {

    console.log("test2");
    alert("test2");
}


function klassesubmit() {
    console.log("klassesubmit");
    document.getElementById('myForm').submit();
}

function ar1() {
    const ar = document.getElementById("ar").value;
    console.log("ar", ar);
    jQuery.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=ktoimport.ar",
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



function test() {

    // var x = document.getElementById("3").value;
    console.log("test ktoimport66");
    // document.getElementById("3").value = 10;

    jQuery.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=ktoimport.test",
        //     url: "/index.php?option=com_regn&task=ktoimport.test",

        //   data: ({
        //     mode: "perioder_oppdat",
        //     kto: kto1,
        //     ar: ar,
        //     valg: valg,
        //     arsbudsj: sent
        //   }),
        cache: true,
        success: function (tekst) {
            console.log("rett", tekst)
        },
        error: console.log("feil")
    })
}


function funksjonsubmit() {

    console.log("test funksjonsubmitst");
    window.location.href = "?funk=true";
    console.log("Redirecting to funk=true");
    document.getElementById('myForm').submit();
}


function oppd(a) {
    const checkbox = document.getElementById(a + 'chk');
    const chk = checkbox.checked ? checkbox.value : null;
    // let kto1 = document.getElementById(a + '0').value;
    let kto = document.getElementById(a + '1').value;
    let ktonr = document.getElementById(a + '2').value;
    let navn = document.getElementById(a + '3').value;
    let klasse = document.getElementById(a + '4').value;
    // let saldo = document.getElementById(a + 'saldo').value;
    let saldo = document.getElementById(a + 'saldo')?.value ?? null;
    if (chk)
        console.log("oppd", a, 'on', kto, navn, klasse, saldo);
    else
        console.log("oppd", a, 'off', kto, navn, klasse, saldo);
    jQuery.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=ktoimport.oppdater",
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








function nypost() {
    console.log("nypostSSSS");
    // let kto = document.getElementById('nykto1').value;
    // let navn = document.getElementById('navn1').value;
    // let klasse = document.getElementById('klasse').value;
    let kto = 'aaaaaaaa';
    let navn = 'bbbbbbbb';
    let klasse = 'ccccccccccc';

    // jQuery.ajax({

    jQuery.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=ktoimport.nypost",
        data: ({
            kto: kto,
            navn: navn,
            klasse: klasse
        }),
        cache: false,
        success: function (tekst) {
            console.log("success", tekst);
        },
        error:
            console.log("error")
        // error: function (xhr, status, error) {
        //     console.error('AJAX error');
        //     console.error('Status:', status);
        //     console.error('Error:', error);
        //     console.error('Response:', xhr.responseText);
        // }
    })
}

function submitForm(v) {
    if (v == 2) {
        window.location.href = "?hent=true";
        console.log("Redirecting to hent=true");
    }
    console.log("Button clicked: " + v);

    document.getElementById('myForm').submit();

}


function f_kontoer() {
    //  console.log("f_kontoer",per,ar);
    // const kto = document.getElementById("id_kontoer").value;
    // console.log("f_kontoer :", kto, per, ar);
    $.ajax({
        //          jQuery.ajax({
        type: "POST",
        //       url: "index.php?option=com_regn&task=resultat.kontorer",
        url: "?option=com_regn&task=ktoimport.tt",
        //arguments url: "/components/com_regn/views/Registrering/tmpl/update.php",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        // data: ({
        //     kto: kto,
        //     per: per,
        //     ar: ar
        // }),
        cache: false,
        success: function (tekst) {


        }
    })
}