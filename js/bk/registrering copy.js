
function list_art4() {
    alert("testtest4");
}


var slettknapp_id = 0;


//var WshShell = new ActiveXObject("WScript.Shell");
//var value = WshShell.RegRead("HKEY_CURRENT_USER\\SOFTWARE\\Skule Sormo\\regnIV\\regnskapsar");
//alert("regnskapsar " + value);
//alert(1);
list_art1();
// alert(2);
document.getElementById(1).focus();
//  alert(3);
//console.log("start list_art");

//f_hent_siste_trans();
//  document.getElementById("p1").innerHTML = "New text!";

//    const element = document.getElementById("jsonobj");
//  element.innerHTML = "The New JavaScript Heading";

function offs(mode) {
    console.log("offs:", mode);
    let startpos = "<?php echo $startpos; ?>"
    let startpnt = '';
    if (mode = 'sist')
        startpnt = '-1'
    else if (mode = 'forst')
        startpnt = '0'
    else if (mode = 'prev')
        startpnt = sessionStorage.getItem("startpnt");
    else if (mode = 'next')
        startpnt = sessionStorage.getItem("startpnt");

    console.log("offs getItem:", startpnt, startpos);
    // alert("ff");
    document.getElementById("myForm").submit();


    //   const params = new URLSearchParams(window.location.search);

    //   console.log("params:",params);





    // //   const url = `nextpage.php?name=${encodeURIComponent(startpos)}`;
    // //   console.log("url:",url);

    //  // window.location.href = url; // Redirect with GET parameter





    // if ($mode=='first')
    //         // #__regn_bilagsarter?  return;
    //         jQuery.ajax({
    //             type: "POST",
    //             url: "index.php?option=com_regn&task=registrering.regblock",
    //             data: ({
    //                 mode: mode
    //             }),
    //             cache: false,
    //             success: function (response) {
    //                 //                    console.log(response);
    //                 document.getElementById("btn_slett").disabled = true;
    //                 document.getElementById("myForm").submit();
    //                 location.reload();
    //                 //      alert("Siste post ble slettet.");
    //             }
    //         });
}

function f_ref(v) {

    document.getElementById("btn_slett").disabled = false;
    //     console.log('f_ref ref ' + v);
    slettknapp_id = v;
}

function slett() {
    //    const id = await idclick();
    //console.log("slett1 " + slettknapp_id);

    // #__regn_bilagsarter?  return;
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.slett",
        data: ({
            id: slettknapp_id
        }),
        cache: false,
        success: function (response) {
            //                    console.log(response);
            document.getElementById("btn_slett").disabled = true;
            location.reload();
            //      alert("Siste post ble slettet.");
        }
    });

}

function sjekk_bokstaver(inp) {
    var b = true;
    if (inp.length < 3)
        return false;
    b = inp[0].toLowerCase() != inp[0].toUpperCase();
    b = inp[1].toLowerCase() != inp[1].toUpperCase();
    b = inp[2].toLowerCase() != inp[2].toUpperCase();

    return b;
}

function endre_ar() {
    console.log("endre_ar ");
    let ar = document.getElementById("valg_ar").value;
    document.cookie = "regnskapsar=" + ar;
    const currentUrl = window.location.href;
    let pos = currentUrl.indexOf("&regnskapsar");
    if (pos == -1) {
        //           console.log('url: ' + currentUrl + "&regnskapsar=" + ar);
        location.replace(currentUrl + "&regnskapsar=" + ar)
    } else {
        //           console.log(currentUrl.substring(0, i));
        location.replace(currentUrl + "&regnskapsar=" + ar)
    }


    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.endre_ar",
        data: ({
            ar: ar
        }),
        cache: false,
        success: function (tekst) {
            //                  console.log('updatefield tekst: ' + tekst);
            // location.reload();
            window.location.reload(true);

        }
    })

}

function f_modus(i) {
    const currentUrl = window.location.href;
    //    console.log(currentUrl + "  modus: " + i);
    let pos = currentUrl.indexOf("&modus");
    let modus = document.getElementById("modus").value;
    //   console.log('pos: ' + pos + '  modus: ' + modus);
    if (pos == -1) {
        //      console.log('url: ' + currentUrl + "&modus=" + modus);
        location.replace(currentUrl + "&modus=" + modus);
    } else {
        //      console.log(currentUrl.substring(0, i));
        location.replace(currentUrl + "&modus=" + modus)
    }

}

function updatefield1(id1) {
    console.log("updatefield1 " + id1);




}

function updatefield(id1) {
    //  location.reload();
    //  return
    console.log("updatefield: ", id1);
    //  document.getElementById("button"+id1).style.display =  "none"  ;//      "inline-block";
    document.getElementById("button" + id1).style.display = "none";
    ref = id1;
    //     var ref = document.getElementById(id1).value;
    var bilagsart = document.getElementById('bilagsart' + id1).value;
    //   var bilag = document.getElementById('bilag' + id1).value;
    var dato = document.getElementById('dato' + id1).value;
    var debet = document.getElementById('debet' + id1).value;
    var kredit = document.getElementById('kredit' + id1).value;
    var belop = document.getElementById('belop' + id1).value;
    var tekst1 = document.getElementById('tekst' + id1).value;
    console.log(bilagsart);
    console.log(dato);
    console.log(debet);
    console.log(kredit);

    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.updatefield",
        //     url: "/components/com_regn/views/Registrering/tmpl/update.php",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        data: ({
            mode: "updatefield",
            ref: ref,
            //           bilag: bilag,
            bilagsart: bilagsart,
            dato: dato,
            debet: debet,
            kredit: kredit,
            belop: belop.replace(',', '.'),
            tekst: tekst1
        }),
        cache: false,
        success: function (tekst) {
            //                  console.log('updatefield tekst: ' + tekst);
            //   location.reload();
        }
    })
    //  window.location.reload();
}

function belop(mode) {
    var kto = document.getElementById(5).value;
    var dato = document.getElementById(id_dato).value;
    var ent = event.key;
    var b = false;
    console.log("belop: " + kto + ' ent: ' + ent + ' dato: ' + dato + ' modus: ' + mode);

    //  kto = kto + ent;
    //       console.log('belop1: ' + kto + ' substring: ' + kto.substring(0, 3));
    if (sjekk_bokstaver(kto.substring(0, 3))) mode = 'valuta';
    else mode = 'standard';
    //if (ent == 'Enter')
    //       console.log('belop2: ' + kto+ ' (kto.length == 3): '+(kto.length == 3)+' sjekk_bokstaver(kto):'+sjekk_bokstaver(kto)
    //      +' ((kto.length == 3) &&  sjekk_bokstaver(kto)): '+((kto.length == 3) &&  sjekk_bokstaver(kto)));
    b = ((kto.length == 3) && sjekk_bokstaver(kto.substring(0, 3)))
    if (b == true) {
        //          console.log('belop3: ' + kto.substring(0, 3).toUpperCase());
        kto = kto.substring(0, 3).toUpperCase(); // + kto.substring(5);
        fra = kto.substring(0, 3).toUpperCase(); // + kto.substring(5);
        //           console.log('fra ' + fra);
        document.getElementById(5).value = kto + ' ';

    }

    if (ent != 'Enter')
        kto = kto + ent;
    var bel1 = kto.substring(4);
    var bel = 100;
    /*
              var bel= <?php $fra = '+fra+';
                        echo currency($fra, 'NOK'); ?>;//kto.substring(4);
    //    console.log('belop3a: ' + bel + ' : ' + bel1);
    bel = bel * bel1;
         //   console.log('belop3b: ' + bel);
                           */
    //   console.log(kto + ' ent: ' + ent + ' mode: ' + mode);
    if (ent == 'Enter') {
        if (mode == 'valuta') {
            //       console.log('retur videre..');
            //bel1=bel1.replace(',','.');
            jQuery.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "currency",
                    inn: fra,
                    ut: 'NOK',
                    belop: bel1.replace(',', '.')
                }),
                cache: false,
                success: function (tekst) {
                    //    console.log('tekst currency: ' + tekst + " kto: " + kto);
                    bel = tekst;
                    document.getElementById(5).value = bel; //.replace('.',',');
                    //    console.log('enter');
                    console.log('belop7: ' + bel);
                    bel = bel.replace(".", ",");
                    //  document.getElementById(5).value=bel;
                    //  document.getElementById(5).value=kto.substring(4);
                    document.getElementById("val").value = kto;
                    document.getElementById("val").style.textAlign = "right";
                }
            });
        }
        document.getElementById(5).style.textAlign = "right";
        document.getElementById(id_tekst).focus();
        //console.log(document.getElementById(5).value);
    }

}

function f_hent_siste_trans(diff) {
    //      console.log("f_hent_siste_trans");
    jQuery.ajax({
        type: "POST",
        url: "/components/com_regn/views/Registrering/tmpl/update.php",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        data: ({
            mode: "sistetrans"
        }),
        cache: false,
        success: function (tekst) {
            //console.log(tekst);
            let obj4 = JSON.parse(tekst);
            // console.log(tekst);
            // console.log(obj4[0]);
            // console.log(obj4[0].debet);
            document.getElementById("2").value = obj4[0].Dato;
            //document.getElementById("3").value=obj4[0].debet;
            document.getElementById("4").value = obj4[0].kredit;
            document.getElementById("5").value = obj4[0].belop;
            document.getElementById("6").value = obj4[0].tekst;
            document.getElementById("4").focus();
        }
    })
}

// f_hent_siste_trans();

async function hent_kto1(kto, i) { // henter ktoinfo ved  å klikke på liste
    console.log('hent_kto1', kto, i);
    var dato = document.getElementById(id_dato).value;
    console.log('dato1 |', dato, '|');
    dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    const date = new Date(dato);
    const year = date.getFullYear();
    const month = date.getMonth() + 1;

    if (dato > '')
        dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
    console.log('dato2 ', dato, month, date);
    var eventkey = event.key;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    // console.log("debet hent_kto1  " + i + ' : ' + kto + ' : ' + dato + ' enterkey: ' + eventkey);
    return new Promise((resolve, reject) => {
        $.ajax({
            //      jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.finn_kto",
            //               url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //                url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "ktoinfo",
                kto: kto,
                ar: year,
                per: month
                ///   dato: dato
            }),
            cache: false,
            success: function (tekst) {
                //         console.log('tekst hent_kto1: ' + tekst);

            }
        })

    })
}

function hent_kkto1(kto, i) {
    //         console.log("kredit hent_kkto1  " + kto + '  ' + i);
    var dato = document.getElementById("2").value;
    var dato = document.getElementById(id_dato).value;
    // console.log('dato1 ', dato);
    dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
    // console.log('dato2 ', dato);

    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });


    return new Promise((resolve, reject) => {
        $.ajax({
            //     jQuery.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "ktoinfo",
                kto: kto,
                dato: dato
            }),
            cache: false,
            success: function (tekst) {


            }
        })
    })
}

function hent_kto(arg) {
    console.log('start hent_kto');
    var dato = document.getElementById(2).value;
    dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    const date = new Date(dato);
    const year = date.getFullYear();
    const month = date.getMonth() + 1;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    console.log('dato: ', dato, year, month);
    kto = arg;
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.finn_kto",
        data: ({
            kto: kto,
            per: month,
            ar: year
        }),
        cache: false,
        success: function (tekst) {
            //     console.log('retur: |', tekst, '!');
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Tekst</th><th style="text-align:left; width:150px; ">Info</th></tr><tr>';
            if (tekst) {
                obj2 = JSON.parse(tekst);
                if (isJsonArray(tekst)) {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr +
                        ')" ></td></tr>';
                } else {
                    let disp = obj2.budsjett - obj2.belop;
                    //          document.getElementById("id_debet").value=obj2.Ktonr;

                    console.log(1, obj2.Ktonr);
                    disp = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(disp);
                    const budsjett = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(obj2.budsjett);
                    const hittil = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(obj2.hittil);

                    // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                    //     budsjett + '</td></tr>' +
                    //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                    //     hittil + '</td></td>' +
                    //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                    //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                    if (obj2.brukt_periode)
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                            '</td></tr>' +
                            //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                            '</td></tr></table>';
                    else
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>';

                }
                gg = gg + '</table>';
                document.getElementById("db").innerHTML = gg;
            }
        }
    })

    console.log('start2 hent_kto');
    //       ElementById(4).value;
    //   console.log('kredit: ', k);
    if (document.getElementById(id_kredit).value == '')
        finn_kkto(0);
    console.log('start3 hent_kto');
    document.getElementById(id_debet).value = kto;
    document.getElementById(id_kredit).focus();
}

function hent_kkto(arg) {
    console.log('start hent_kto');
    var dato = document.getElementById(2).value;
    dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    const date = new Date(dato);
    const year = date.getFullYear();
    const month = date.getMonth() + 1;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    console.log('dato: ', dato, year, month);
    kto = arg;
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.finn_kto",
        data: ({
            kto: kto,
            per: month,
            ar: year
        }),
        cache: false,
        success: function (tekst) {
            //     console.log('retur: |', tekst, '!');
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Tekst</th><th style="text-align:left; width:150px; ">Info</th></tr><tr>';
            if (tekst) {
                obj2 = JSON.parse(tekst);
                if (isJsonArray(tekst)) {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr +
                        ')" ></td></tr>';
                } else {
                    let disp = obj2.budsjett - obj2.belop;
                    //          document.getElementById("id_debet").value=obj2.Ktonr;

                    console.log(1, obj2.Ktonr);
                    disp = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(disp);
                    const budsjett = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(obj2.budsjett);
                    const hittil = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(obj2.hittil);

                    // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                    //     budsjett + '</td></tr>' +
                    //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                    //     hittil + '</td></td>' +
                    //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                    //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                    if (obj2.brukt_periode)
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                            '</td></tr>' +
                            //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                            '</td></tr></table>';
                    else
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>';

                }
                gg = gg + '</table>';
                document.getElementById("kr").innerHTML = gg;
            }
        }
    })

    console.log('start2 hent_kto');
    //       ElementById(4).value;
    //   console.log('kredit: ', k);
    if (document.getElementById(id_kredit).value == '')
        finn_kkto(0);
    console.log('start3 hent_kto');
    document.getElementById(id_kredit).value = kto;
    document.getElementById(id_belop).focus();
}
