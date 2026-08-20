//alert("registrering.js loaded ");

console.log(sistepost);
var cons = true;

function list_art1(i) {
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;
    if (cons) console.log('list_art1A art: |' + art + '| ref: |' + ref + '|');
}

function slett() {
    console.log("slett");
    // location.reload();
    window.location.reload(true);
}

async function hent_ktoer() {
    // async function hent_art(art) {
    console.log("hent_artSS", art);
    // return 'ooooooooooooooooooooooooooo';
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.kontoer",
        cache: true,
        success: function (tekst) {
            // let gg = JSON.parse(tekst);

            gg = '<table>';
            //         // foreach ($konti as $konto)
            //         //     $gg .=  '<tr><td>' . $konto->Ktonr . '</td><td>' . $konto->Ktonavn . '</td></tr>';
            //         // $gg .= '</table>';







            //         return gg;
        }
    })
}


async function hent_art(art) {
    if (cons) console.log("hent_art", art);
    let result = '';
    // let art = art1;
    // let kontoer1 = hent_ktoer();
    //    let kontoer = hent_ktoer();
    // console.log("hent_artA:", kontoer1,);
    // if (art == '')
    //     if (cons) console.log('ingen');
    //     else {
    try {  // henter kontoliste
        result = await $.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.kontoer",
        });
    } catch (err) {
        console.error(err);
    }
    // const kontiobj = json.parse(konti);

    // try {  // henter kontoliste
    //     result = await $.ajax({
    //         type: "POST",
    //         data: ({
    //             art: art
    //         }),
    //         url: "index.php?option=com_regn&task=registrering.hentart",
    //     });
    // } catch (err) {
    //     console.error(err);
    // }

    // console.log(result);


    let gg =
        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';

    if (result) {
        const obj2 = JSON.parse(result);
        if (cons) console.log(obj2);
        if (obj2.length > 1) {
            for (let i = 0; i < obj2.length; i++) {
                gg = gg +
                    '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                    ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                    'id="' + i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';

            };
            gg = gg + '</table>';
            //        document.getElementById("db").innerHTML = gg;
            //      if (cons) console.log(gg);
            // document.getElementById("db").innerHTML = gg;
        } else {
            if (obj2.length > 0) {
                document.getElementById(3).value = obj2[0].Ktonr;
                hent_kto(obj2[0].Ktonr);
            }
        }
    }






    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.hentart",
        data: ({
            art: art
        }),
        cache: true,
        success: function (tekst) {
            //          if (cons) console.log('hentart: ', tekst);
            obj2 = JSON.parse(tekst);
            let kontoer = gg;
            //  if (cons) console.log(kontoer);
            if (cons) console.log('obj2: ', obj2);

            document.getElementById(1).value = obj2.id;
            //   document.getElementById(2).value = sjekk_dato(obj2.dato);
            if (obj2.dato)
                document.getElementById(2).value = snu_dato(obj2.dato);
            document.getElementById(3).value = obj2.debet;
            document.getElementById(4).value = obj2.kredit;
            document.getElementById(5).value = obj2.belop;
            document.getElementById(6).value = obj2.tekst;
            document.getElementById(id_dato).focus();
            if (obj2.debet)
                hent_kto(obj2.debet);
            else
                document.getElementById("db").innerHTML = '<table width="300px"></table>';//kontoer;
            if (obj2.kredit)
                hent_kkto(obj2.kredit);
            // else
            //     document.getElementById("kr").innerHTML = kontoer
            // if ((obj2.dato == null) || (obj2.dato == '0000-00-00'))
            // document.getElementById(id_dato).focus();
            // else if (obj2.debet == null)
            //     document.getElementById(id_debet).focus();
            // else if (obj2.kredit == null)
            //     document.getElementById("4").focus();
            // else if (obj2.belop == null)
            //     document.getElementById("5").focus();
            // else
            //     document.getElementById("6").focus();

        }
    })
    // // }
    // if (cons) console.log("hent art  2 " + art);

}

async function finn_ktoB(i) { // list konti(i) { // list konti
    let eventkey = event.key;
    let dato = document.getElementById(id_dato).value;
    if ((eventkey == 'Enter') || (eventkey == undefined)) return;
    let kto = document.getElementById(id_debet).value + eventkey;
    if (!eventkey) return;
    console.log("finn_kto ", i, '|', kto, '|', dato);


    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.finn_kto",
        data: ({
            kto: kto,
            dato: dato
        }),
        cache: false,
        success: function (tekst) {
            //  if (cons) console.log('retur: |', tekst, '|');
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
            // if (cons) console.log(tekst);
            if (tekst) {
                const obj2 = JSON.parse(tekst);
                if (cons) console.log(obj2);
                if (obj2.length > 1) {
                    for (let i = 0; i < obj2.length; i++) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="' + i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';

                    };
                    gg = gg + '</table>';
                    //        document.getElementById("db").innerHTML = gg;
                    //      if (cons) console.log(gg);
                    document.getElementById("db").innerHTML = gg;
                } else {
                    if (obj2.length > 0) {
                        document.getElementById(3).value = obj2[0].Ktonr;
                        hent_kto(obj2[0].Ktonr);
                    }
                }
            }
        }
    })
















}


async function finn_kto(i) { // list konti
    // if (i == 0) {
    //     if (document.getElementById(id_debet).value == '') {
    //         list_kto(0);
    //     }
    // }

    if (i == 0) {
        document.getElementById(id_debet).value = '';
        document.getElementById(id_debet).focus();
        // return;
    }
    let eventkey = event.key;
    if (cons) console.log("finn_kto ", eventkey, '|', i);

    if ((event.key == 'Enter') && (i == 1)) {
        if (cons) console.log("siste post");
        // if (sistepost != null)
        //     document.getElementById(id_debet).value = sistepost.debet;
        //   finn_kkto(0);
        if (document.getElementById(id_debet).value == '') {
            document.getElementById(id_debet).value = sistepost.debet;
            hent_kto(document.getElementById(id_debet).value);
        }
        if (document.getElementById(id_kredit).value == '')
            hent_kto(document.getElementById(id_kredit).focus());
        else
            document.getElementById(id_belop).focus();
        return;
    };

    // let gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';

    if (cons) console.log("finn_kto ", i);
    // let kto = '';
    // if (i == 0) {
    //     //    let kto = '';
    //     document.getElementById(id_debet).value = '';
    // }

    kto = document.getElementById(id_debet).value;
    if (eventkey != "Enter")
        if (eventkey != undefined)
            kto = kto + eventkey;
    if (cons) console.log("Value kto:", kto, i)
    var dato = document.getElementById(2).value;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    if (cons) console.log('kto: |', kto, '|');
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.finn_kto",
        data: ({
            kto: '',
            dato: ''
        }),
        cache: false,
        success: function (tekst) {
            //  if (cons) console.log('retur: |', tekst, '|');
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
            if (cons) console.log(tekst);
            if (tekst) {
                const obj2 = JSON.parse(tekst);
                if (cons) console.log(obj2);
                if (obj2.length > 1) {
                    for (let i = 0; i < obj2.length; i++) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="' + i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';

                    };
                    gg = gg + '</table>';
                    //        document.getElementById("db").innerHTML = gg;
                    //      if (cons) console.log(gg);
                    document.getElementById("db").innerHTML = gg;
                } else {
                    if (obj2.length > 0) {
                        document.getElementById(3).value = obj2[0].Ktonr;
                        hent_kto(obj2[0].Ktonr);
                    }
                }
            }
        }
    })
}

function finn_kto5() {
    if (cons) console.log('finn_kto5');
    finn_kto(5);

}


async function datokonv4(regnskapsar) {
    let debet = document.getElementById(id_debet).value;
    let kredit = document.getElementById(id_kredit).value;
    let belop = document.getElementById(id_belop).value;
    let dato = document.getElementById(id_dato).value;
    console.log("datokonv4", event.key);
    if (event.key == 'Delete') {

        console.log("Delete");
        document.getElementById(id_dato).value = '';
        if (debet)
            hent_kto(debet);
        if (kredit)
            hent_kkto(kredit);







    };

    if (cons) console.log("datokonv4a", "finn_kto333");

    const today1 = new Date();
    // const today1 = new Date().toLocaleDateString('no-NO')
    let today = today1.toISOString().split('T')[0];
    // if (!sistepost)
    //     sistepost = today;
    let tdato = split_dato(today)
    let buf = '';
    if (event.key != 'Enter') {
        if (event.key == 'Delete') {
            document.getElementById(id_dato).value = "";
        }
        else {

        }
        //     buf = document.getElementById(id_dato).value + event.key;
        // //    document.getElementById(id_dato).value = buf;
        // document.getElementById(id_dato).focus();
        return;
    }
    else {  // behandling når enter er trykket
        if ((document.getElementById(id_dato).value.length == 10)
            && (event.key == "Enter")) {
            if (debet != '')
                hent_kto(debet);
            else if (kredit != '')
                hent_kkto(0);
            // if (debet == '')
            //     finn_kto(0);
            // else if (kredit == '')
            //     finn_kkto(0);
            // else
            if (!debet)
                document.getElementById(id_debet).focus();
            else if (!kredit)
                document.getElementById(id_kredit).focus();
            else
                document.getElementById(id_belop).focus();
            return;
        }
        else if ((document.getElementById(id_dato).value == "")
            && (event.key == "Enter")) {
            if (sistepost)
                tdato = split_dato(sistepost.Dato);
            else
                tdato = split_dato(today);
            dato = tdato.dag + '.' + tdato.mnd + '.' + tdato.ar;
            document.getElementById(id_dato).value = dato;

            // if (debet != '')
            //     hent_kto(0);
            // if (kredit != '')
            //     hent_kkto(0);

            if (debet)
                hent_kto(0);
            if (kredit)
                hent_kkto(0);

            if (!debet)
                document.getElementById(id_debet).focus();
            else if (!kredit)
                document.getElementById(id_kredit).focus();
            else
                document.getElementById(id_belop).focus();

            return;
        }
        dato = dato.replaceAll(',', '.');
        let p = dato.indexOf(".");
        let q = dato.indexOf(".", p + 1);


        ;

        if (sistepost)
            tdato = split_dato(sistepost.Dato);
        if (dato == "") {

            dato = tdato.dag + '.' + tdato.mnd + '.' + tdato.ar;

        }
        else {
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);
            // if (q == -1) {
            //     if (p == 1) {
            //         let r = dato.substring(p + 1);
            //         if (r.length == 1)
            //             r = '0' + r;
            //         dato = '0' + dato;
            //         dato = dato.substring(0, 2) + '.' + r + '.' + tdato.ar;
            //     }
            //     else {
            //         if (dato.length > 4)
            //             dato = dato + '.' + tdato.ar;
            //         else {
            //             p = dato.indexOf(".");
            //             q = dato.indexOf(".", p + 1);
            //             if (p == 1)
            //                 dato = dato + '.' + tdato.ar;
            //             p = dato.indexOf(".");
            //             q = dato.indexOf(".", p + 1);
            //             if (p == 1)
            //                 dato = '0' + dato;
            //             p = dato.indexOf(".");
            //             q = dato.indexOf(".", p + 1);
            //             if (q == 4)
            //                 dato = dato.substring(0, p + 1) + '0' + dato.substring(p + 1);
            //         }
            //     }
            //     p = dato.indexOf(".");
            //     q = dato.indexOf(".", p + 1);
            //     if (p == 1)
            //         dato = '0' + dato.substring(0, p + 1) + dato.substring(p + 1);
            //     p = dato.indexOf(".");
            //     q = dato.indexOf(".", p + 1);
            //     if (q == 4)
            //         dato = dato.substring(0, p + 1) + "0" + dato.substring(p + 1);
            //     if (dato.length == 5)
            //         dato = dato + tdato.ar;
            // }
            //     else {
            //     p = dato.indexOf(".");
            //     if (p == 1) {
            //         dato = "0" + dato;
            //     }
            //     p = dato.indexOf(".");
            //     q = dato.indexOf(".", p + 1);
            //     if (q == 4)
            //         dato = dato.substring(0, p + 1) + "0" + dato.substring(p + 1);
            //     if (dato.length == 5)
            //         dato = dato + '.' + tdato.ar;
            //     else if (dato.length == 6)
            //         dato = dato + tdato.ar;

            // }
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);

            if (p == 1)
                dato = '0' + dato;
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);
            if (q == 4)
                dato = dato.substring(0, p + 1) + '0' + dato.substring(p + 1, dato.length);// + '.' + dato.substring(q + 1, dato.length) + tdato.ar.substring(dato.length - 5);
            if (p == -1) {
                if (dato.length == 1)
                    dato = '0' + dato + '.' + tdato.mnd + '.' + tdato.ar;
                else
                    dato = dato + '.' + tdato.mnd + '.' + tdato.ar;
            }
            else if (q == -1) {
                if (p == 1)
                    dato = '0' + dato + tdato.mnd + '.' + tdato.ar;
                else
                    if (dato.length == 5)
                        dato = dato + '.' + tdato.ar;
                    else if (dato.length == 4)
                        dato = dato.substring(0, 3) + '0' + dato.substring(3, 4) + '.' + tdato.ar;
            }
            else if (q == 5) {
                if (p == 1)
                    dato = '0' + dato + '.' + tdato.mnd + '.' + tdato.ar;
                else
                    dato = dato + tdato.ar.substring(dato.length - 6);
            }
            document.getElementById(id_dato).value = dato;
            hent_kto(debet);
            hent_kkto(kredit);


            if (debet == '') {
                await finn_kto(0);
                document.getElementById(id_debet).focus();
            } else if (kredit == '') {
                await finn_kkto(0);
                document.getElementById(id_kredit).focus();
            } else if (belop == '')
                document.getElementById(id_belop).focus();
            else
                document.getElementById(id_tekst).focus();
        }
    }
}


async function datokonv4B(regnskapsar) {

    if (cons) console.log("datokonv4a", "finn_kto333");
    let debet = document.getElementById(id_debet).value;
    let kredit = document.getElementById(id_kredit).value;
    let belop = document.getElementById(id_belop).value;
    let dato = document.getElementById(id_dato).value;
    let buf = '';

    let tdato = '';

    if ((event.key != 'Enter') || (event.key == undefined)) {
        if (event.key == 'Delete') {
            document.getElementById(id_dato).value = "";
        }
        else
            dato = document.getElementById(id_dato).value + event.key;
        //     //    document.getElementById(id_dato).value = buf;

        if (event.key == "Enter")
            if (document.getElementById(id_dato).value == "")
                if (dato == '') {
                    tdato = split_dato(sistepost.Dato);
                    dato = tdato.dag + '.' + tdato.mnd + '.' + tdato.ar;
                    document.getElementById(id_dato).value = dato;
                    document.getElementById(id_debet).focus();
                    return;
                };



        dato = dato.replaceAll(',', '.');
        let p = dato.indexOf(".");
        let q = dato.indexOf(".", p + 1);
        let today = new Date().toLocaleDateString('no-NO');
        tdato = split_dato(today);

        if (sistepost)
            tdato = split_dato(sistepost.Dato);
        if (dato == "")
            dato = tdato.dag + '.' + tdato.mnd + '.' + tdato.ar;
        else {
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);
        }

        //     // if (q == -1) {
        //     //     if (p == 1) {
        //     //         let r = dato.substring(p + 1);
        //     //         if (r.length == 1)
        //     //             r = '0' + r;
        //     //         dato = '0' + dato;
        //     //         dato = dato.substring(0, 2) + '.' + r + '.' + tdato.ar;
        //     //     }
        //     //     else {
        //     //         if (dato.length > 4)
        //     //             dato = dato + '.' + tdato.ar;
        //     //         else {
        //     //             p = dato.indexOf(".");
        //     //             q = dato.indexOf(".", p + 1);
        //     //             if (p == 1)
        //     //                 dato = dato + '.' + tdato.ar;
        //     //             p = dato.indexOf(".");
        //     //             q = dato.indexOf(".", p + 1);
        //     //             if (p == 1)
        //     //                 dato = '0' + dato;
        //     //             p = dato.indexOf(".");
        //     //             q = dato.indexOf(".", p + 1);
        //     //             if (q == 4)
        //     //                 dato = dato.substring(0, p + 1) + '0' + dato.substring(p + 1);
        //     //         }
        //     //     }
        //     //     p = dato.indexOf(".");
        //     //     q = dato.indexOf(".", p + 1);
        //     //     if (p == 1)
        //     //         dato = '0' + dato.substring(0, p + 1) + dato.substring(p + 1);
        //     //     p = dato.indexOf(".");
        //     //     q = dato.indexOf(".", p + 1);
        //     //     if (q == 4)
        //     //         dato = dato.substring(0, p + 1) + "0" + dato.substring(p + 1);
        //     //     if (dato.length == 5)
        //     //         dato = dato + tdato.ar;
        //     // }
        //     //     else {
        //     //     p = dato.indexOf(".");
        //     //     if (p == 1) {
        //     //         dato = "0" + dato;
        //     //     }
        //     //     p = dato.indexOf(".");
        //     //     q = dato.indexOf(".", p + 1);
        //     //     if (q == 4)
        //     //         dato = dato.substring(0, p + 1) + "0" + dato.substring(p + 1);
        //     //     if (dato.length == 5)
        //     //         dato = dato + '.' + tdato.ar;
        //     //     else if (dato.length == 6)
        //     //         dato = dato + tdato.ar;

        //     // }
        p = dato.indexOf(".");
        q = dato.indexOf(".", p + 1);

        if (p == 1)
            dato = '0' + dato;
        p = dato.indexOf(".");
        q = dato.indexOf(".", p + 1);
        if (q == 4)
            dato = dato.substring(0, p + 1) + '0' + dato.substring(p + 1, dato.length - 1) + '.' + dato.substring(q + 1, dato.length) + tdato.ar.substring(dato.length - 5);
        if (p == -1) {
            if (dato.length == 1)
                dato = '0' + dato + '.' + tdato.mnd + '.' + tdato.ar;
            else
                dato = dato + '.' + tdato.mnd + '.' + tdato.ar;
        }
        else if (q == -1) {
            if (p == 1)
                dato = '0' + dato + tdato.mnd + '.' + tdato.ar;
            else
                if (dato.length == 5)
                    dato = dato + '.' + tdato.ar;
                else if (dato.length == 4)
                    dato = dato.substring(0, 3) + '0' + dato.substring(3, 4) + '.' + tdato.ar;
        }
        else if (q == 5) {
            if (p == 1)
                dato = '0' + dato + '.' + tdato.mnd + '.' + tdato.ar;
            else
                dato = dato + tdato.ar.substring(dato.length - 6);
        }


        document.getElementById(id_dato).value = dato;
        if (debet == '') {
            await finn_kto(0);
            document.getElementById(id_debet).focus();
        } else if (kredit == '') {
            await finn_kkto(0);
            document.getElementById(id_kredit).focus();
        } else if (belop == '')
            document.getElementById(id_belop).focus();
        else
            document.getElementById(id_tekst).focus();
    }

}

async function datokonv4A(regnskapsar) {

    if (cons) console.log("datokonv4a", "finn_kto333");
    let debet = document.getElementById(id_debet).value;
    let kredit = document.getElementById(id_kredit).value;
    let belop = document.getElementById(id_belop).value;
    //  let dato = document.getElementById(id_dato).value;
    let buf = '';
    let tdato = '';
    let dato = '';

    // if (event.key == undefined) {

    //     buf = 3;
    // }

    if (event.key != 'Enter') {
        if (event.key == 'Delete') {
            document.getElementById(id_dato).value = "";
        }
        else
            buf = document.getElementById(id_dato).value + event.key;
        //    document.getElementById(id_dato).value = buf;
        document.getElementById(id_dato).focus();
        return;
    }
    //   else   if (event.key == undefined) {
    else {
        if ((document.getElementById(id_dato).value == "") && (event.key == "Enter")) {
            dato = document.getElementById(id_dato).value
            if (dato == '') {
                tdato = split_dato(sistepost.Dato);
                dato = tdato.dag + '.' + tdato.mnd + '.' + tdato.ar;
                document.getElementById(id_dato).value = dato;
                document.getElementById(id_debet).focus();
                // return;
            }
        }
        dato = dato.replaceAll(',', '.');
        let p = dato.indexOf(".");
        let q = dato.indexOf(".", p + 1);



        let today = new Date().toLocaleDateString('no-NO')
        tdato = split_dato(today);

        if (sistepost)
            tdato = split_dato(sistepost.Dato);
        if (dato == "") {

            dato = tdato.dag + '.' + tdato.mnd + '.' + tdato.ar;

        }
        else {
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);
            // if (q == -1) {
            //     if (p == 1) {
            //         let r = dato.substring(p + 1);
            //         if (r.length == 1)
            //             r = '0' + r;
            //         dato = '0' + dato;
            //         dato = dato.substring(0, 2) + '.' + r + '.' + tdato.ar;
            //     }
            //     else {
            //         if (dato.length > 4)
            //             dato = dato + '.' + tdato.ar;
            //         else {
            //             p = dato.indexOf(".");
            //             q = dato.indexOf(".", p + 1);
            //             if (p == 1)
            //                 dato = dato + '.' + tdato.ar;
            //             p = dato.indexOf(".");
            //             q = dato.indexOf(".", p + 1);
            //             if (p == 1)
            //                 dato = '0' + dato;
            //             p = dato.indexOf(".");
            //             q = dato.indexOf(".", p + 1);
            //             if (q == 4)
            //                 dato = dato.substring(0, p + 1) + '0' + dato.substring(p + 1);
            //         }
            //     }
            //     p = dato.indexOf(".");
            //     q = dato.indexOf(".", p + 1);
            //     if (p == 1)
            //         dato = '0' + dato.substring(0, p + 1) + dato.substring(p + 1);
            //     p = dato.indexOf(".");
            //     q = dato.indexOf(".", p + 1);
            //     if (q == 4)
            //         dato = dato.substring(0, p + 1) + "0" + dato.substring(p + 1);
            //     if (dato.length == 5)
            //         dato = dato + tdato.ar;
            // }
            //     else {
            //     p = dato.indexOf(".");
            //     if (p == 1) {
            //         dato = "0" + dato;
            //     }
            //     p = dato.indexOf(".");
            //     q = dato.indexOf(".", p + 1);
            //     if (q == 4)
            //         dato = dato.substring(0, p + 1) + "0" + dato.substring(p + 1);
            //     if (dato.length == 5)
            //         dato = dato + '.' + tdato.ar;
            //     else if (dato.length == 6)
            //         dato = dato + tdato.ar;

            // }
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);

            if (p == 1)
                dato = '0' + dato;
            p = dato.indexOf(".");
            q = dato.indexOf(".", p + 1);
            if (q == 4)
                dato = dato.substring(0, p + 1) + '0' + dato.substring(p + 1, dato.length - 1) + '.' + dato.substring(q + 1, dato.length) + tdato.ar.substring(dato.length - 5);
            if (p == -1) {
                if (dato.length == 1)
                    dato = '0' + dato + '.' + tdato.mnd + '.' + tdato.ar;
                else
                    dato = dato + '.' + tdato.mnd + '.' + tdato.ar;
            }
            else if (q == -1) {
                if (p == 1)
                    dato = '0' + dato + tdato.mnd + '.' + tdato.ar;
                else
                    if (dato.length == 5)
                        dato = dato + '.' + tdato.ar;
                    else if (dato.length == 4)
                        dato = dato.substring(0, 3) + '0' + dato.substring(3, 4) + '.' + tdato.ar;
            }
            else if (q == 5) {
                if (p == 1)
                    dato = '0' + dato + '.' + tdato.mnd + '.' + tdato.ar;
                else
                    dato = dato + tdato.ar.substring(dato.length - 6);
            }


            document.getElementById(id_dato).value = dato;
            if (debet == '') {
                await finn_kto(0);
                document.getElementById(id_debet).focus();
            } else if (kredit == '') {
                await finn_kkto(0);
                document.getElementById(id_kredit).focus();
            } else if (belop == '')
                document.getElementById(id_belop).focus();
            else document.getElementById(id_tekst).focus();
        }
    }
}

async function endre_ar() {
    if (cons) console.log("endre_ar ");
    let ar = document.getElementById("valg_ar").value; 5
    document.cookie = "regnskapsar=" + ar;
    const currentUrl = window.location.href;
    let pos = currentUrl.indexOf("&regnskapsar");
    if (pos == -1) {
        //           if (cons) console.log('url: ' + currentUrl + "&regnskapsar=" + ar);
        location.replace(currentUrl + "&regnskapsar=" + ar)
    } else {
        //           if (cons) console.log(currentUrl.substring(0, i));
        location.replace(currentUrl + "&regnskapsar=" + ar)
    }

    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.endre_ar",
        data: ({
            ar: ar
        }),
        cache: false,
        success: function (tekst) {
            //                  if (cons) console.log('updatefield tekst: ' + tekst);
            // location.reload();
            window.location.reload(true);

        }
    })
}


function snu_dato(dato) {
    let a = dato.indexOf('.');
    let b = dato.indexOf('-');

    return dato.substring(8, 10) + "." + dato.substring(5, 7) + "." + dato.substring(0, 4);

}

async function list_art(i) {
    //       alert("list_art " + i);


    var b = document.getElementById('1').value;
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;

    console.log("list_art", i, event.key);
    if (i == 2) {
        document.getElementById(1).value = '';
        window.location.reload(true);
        //     return;
    }
    if (cons) console.log("list_art", i, event.key);
    if (event.key != 'Enter') {
        //  document.getElementById(1).value = sistepost.art;
        document.getElementById(1).focus();
        return;
    }

    document.getElementById("kr").innerHTML = '';

    if ((b == '') && (event.key == 'Enter')) {
        // if (cons) console.log('starter rutine...');
        const f = sistepost;//await hent_forrige(ref - 1);
        // if (cons) console.log('f');
        // if (cons) console.log(f);
        //   if (cons) console.log('f[0].Bilagsart', f[0].Bilagsart);
        //  const b = await hent_art(f[0].Bilagsart);
        document.getElementById(1).value = f.Bilagsart;
        document.getElementById(2).value = '';//f.Dato;
        document.getElementById(3).value = f.debet;
        document.getElementById(4).value = f.kredit;
        document.getElementById(5).value = '';//f.belop;
        if (document.getElementById(2).value == '')
            document.getElementById(2).focus();
        else if (document.getElementById(3).valu == '')
            document.getElementById(3).focus();
        else if (document.getElementById(3).valu == '')
            document.getElementById(4).focus();
        else if (document.getElementById(4).valu == '')
            document.getElementById(5).focus();
        else
            document.getElementById(6).focus();


    }
    b = b + event.key;
    //   if (cons) console.log('list_art: ' + b);}*/
    if (event.key == 'Enter') {

        // if (cons) console.log('starter rutine 2');
        document.getElementById(2).focus();
        hent_art(document.getElementById('1').value);

    } else {
        await $.ajax({
            //  jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.listart",
            cache: false,
            success: function (tekst) {
                obj2 = JSON.parse(tekst);
                let gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" >Kunde</th><th width="600">Navn</th></tr><tr>';
                //      onkeydown = "hent_kto(id)"
                for (let i = 0; i < obj2.length; i++) {
                    //               for (let i = 1; i < 5; i++) {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" id="' +
                        i + 'oo" value="' + obj2[i].id + '"  onclick="hent_art(' + obj2[
                            i].id +
                        ')">' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                        i + 'kk" value="' + obj2[i].beskrivelse +
                        '" onclick="hent_art(' + obj2[i]
                            .id +
                        ')" ></td></tr>';
                    if (obj2.length == 1) {
                        hent_kto1(obj2[0].id, 3);

                        /*       gg = gg +
                                   '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                   obj2[0].id + '</td></td>' +
                                   '<tr><td style="text-align:right; border-width:0px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                   obj2[0].id + '</td></td>' +
                                   '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                   '<td >' + obj2[0].id + '</td></td>';*/
                    }
                }
                gg = gg + '</table>';
                /*      // document.getElementById("333").innerHTML = gg;*/
                document.getElementById("db").innerHTML = gg;
                // document.getElementById("kr").innerHTML = gg;
            }
        })
    }
    const lart = document.getElementById(1).value;
    //   if (cons) console.log('list_art1 ' + lart);


}
async function sjekk_trans(id) {
    //                                     function selectOption1() {
    //           if (cons) console.log('sjekk_trans');
    var dato = split_dato(document.getElementById(2).value);
    var belop = document.getElementById(5).value;
    //    if (cons) console.log('sjekk_trans '+dato+'   '+belop );

    await $.ajax({
        type: "POST",
        url: "/components/com_regn/views/Registrering/tmpl/update.php",
        data: ({
            mode: "sjekk_trans",
            dato: dato,
            belop: belop
        }),
        cache: false,
        error: function (error) {
            reject(error);
        },
        success: function (tekst) {
            //          if (cons) console.log('sjekk_trans tekst1: '+tekst);
            if (tekst == 'ukjent')
                resolve(tekst)
            else {
                const obj5 = JSON.parse(tekst);
            }
        }
    })
}

async function sjekk_hist(id) {
    //                                     function selectOption1() {
    //             if (cons) console.log('sjekk_trans');
    var dato = split_dato(document.getElementById(2).value);
    var belop = document.getElementById(5).value;
    //  if (cons) console.log('sjekk_trans '+dato+'   '+belop );

    return new Promise((resolve, reject) => {
        $.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "sjekk_hist",
                dato: dato,
                belop: belop
            }),
            cache: false,
            error: function (error) {
                reject(error);
            },
            success: function (tekst) {
                //            if (cons) console.log('sjekk_hist tekst: '+tekst);
                if (tekst == 'ukjent')
                    resolve(tekst)
                else {
                    obj5 = JSON.parse(tekst);
                    resolve(obj5);
                }


            }

        })
    })
}

function getMessage(p) {
    //              if (cons) console.log('getMessage '+p[1].Ref);
    var text = "Here your great content of myArray:\n";
    for (var i = 0; i < p.length; i++) {
        text += p[i].Ref + "\n";
    }
}

async function UpdateRecordy(ref, bilagsnr, buntnr) {
    //   if (cons) console.log("updateRecord " + ref + " :" + bilagsnr + " :" + buntnr + " :" + mode);
    if (cons) console.log("envent key: " + event.key);

    let vv = "";

    // if (event.key !== 'Enter') {
    //     document.getElementById(id_tekst).value = "";
    //     vv="";
    //     if (cons) console.log("UpdateRecord vv etter ikke enter: |" + vv + "| ref: " + ref);
    // } else
    vv = document.getElementById(id_tekst).value;
    const bk = vv;
    if (cons) console.log("UpdateRecord vv: |" + vv + "| ref: " + ref, bk);

    if ((vv == ' ') || ((vv == '') && (event.key == ' '))) {
        vv = sistepost.tekst.trim();
        document.getElementById(id_tekst).value = vv;


    }
    if (event.key != 'Enter')
        var ref = document.getElementById("ref").value



    const eventkey = event.key;
    // if (cons) console.log("UpdateRecord |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "|");

    // if ((vv == '') && (event.key == 'Enter')) {
    //     const f = await hent_forrige(ref - 1);
    //     if (cons) console.log('f');
    //     if (cons) console.log(f);
    //     if (cons) console.log(f[0].tekst);
    //     document.getElementById(6).value = f[0].tekst;
    //     //     document.getElementById(5).focus();
    //     //    return;
    // }

    var dato = document.getElementById(id_dato).value;
    // if (cons) console.log('updaterecord dato: ', dato);
    var art = document.getElementById(1).value;

    var debet = document.getElementById(3).value;
    var kredit = document.getElementById(4).value;
    var belop = document.getElementById(5).value;
    // if (mode == 'valuta')
    var valuta = document.getElementById("val").value;
    //    else var valuta = 0;
    var tekst = document.getElementById(6).value;

    var v1 = event.key == 'Enter';
    // if (cons) console.log('før dato: ', dato[0], dato[2], dato[4]);
    if (dato[2] == '-')
        dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
    // if (cons) console.log('updaterecord dato: ', dato);


    if (event.key == 'Enter') {
        // if (cons) console.log(tekst + '  ' + event.key + '   ' + v1);

        if (valuta == '') valuta = 0;
        //       if (cons) console.log('val: ' + valuta);
        if (dato == '') {
            alert('feil i dato');
            document.getElementById(2).focus();
            return; //exit;
        }
        if (debet == '' && kredit == '') {
            alert('feil i konto');
            if (debet == '')
                document.getElementById(3).focus();
            else if (kredit == '')
                document.getElementById(4).focus();
            return;
        }
        if (belop == 0) {
            alert('feil i belop');
            document.getElementById(5).focus();
            return;
        }
        //if (cons) console.log('dato1 '+dato);
        if ((dato[2] == "-") && (dato[5] == "-")) {
            var dato = dato.substring(6, 10) + "-" + dato.substring(3, 5) + "-" + dato.substring(0, 2);
        };
        //onsole.log('dato2 '+dato);
        //               alert("ggg " + dato[2] + " : " + dato[5]);
        //    alert("før oppdatering " + dato+ 'event.key: '+event.key);
        if (eventkey == 'Enter') {
            //              if (cons) console.log("prossess..");


            const p = await sjekk_trans();
            //   if (cons) console.log('p: '+p.length);
            const v = await sjekk_hist();
            //   if (cons) console.log('v: ');
            //         if (cons) console.log(v);

            //     if (cons) console.log('# trans: '+p.length);
            //    if (cons) console.log('# hist: '+v.length);
            //if (cons) console.log('datopos: '+dato[4]+'  '+dato[7]);

            var text = '';
            if (p.length != 0) {
                text = p.length + ' poster finnes i transreg fra før \n';
                for (var i = 0; i < p.length; i++) {
                    text += p[i].Ref + '  ' + p[i].Dato + '  ' + p[i].belop + '  ' + p[i].bilag + "\n";
                };
            }

            if (v.length != 0) {
                text += v.length + ' poster finnes  i hist fra før \n';
                for (var i = 0; i < v.length; i++) {
                    text += v[i].ref + '  ' + v[i].Dato + '  ' + v[i].belop + '  ' + v[i].Bilag + "\n";
                };
            }

            if (v.length != 0 || p.length != 0)
                alert(text);

            await $.ajax({
                //                return new Promise((resolve, reject) => {
                //                 $.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.f_oppdater",
                //           url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    //        mode: "oppdater",
                    ref: ref,
                    bilagsnr: bilagsnr,
                    buntnr: buntnr,
                    art: art,
                    dato: dato,
                    debet: debet,
                    kredit: kredit,
                    belop: belop,
                    valuta: valuta,
                    tekst: tekst
                }),
                cache: false,
                success: function (tekst) {
                }
            });
        }
        window.location.reload();
        //#__regn_kto?
        list_art();
        document.getElementById(1).focus();
    }

}

async function f_modus() {
    var belop = document.getElementById(5).value;
    await $.ajax({
        type: "POST",
        url: "/components/com_regn/views/Registrering/tmpl/update.php",
        data: ({
            mode: "sjekk_trans",
            dato: dato,
            belop: belop
        }),
        cache: false,
        error: function (error) {
            reject(error);
        },
        success: function (tekst) {
            //          if (cons) console.log('sjekk_trans tekst1: '+tekst);
            if (tekst == 'ukjent')
                resolve(tekst)
            else {
                const obj5 = JSON.parse(tekst);
            }
        }
    })

}


function split_dato(dato) {
    dato = dato.replaceAll("-", ".");
    dato = dato.replaceAll(",", ".");
    let p = dato.indexOf(".");
    let q = dato.indexOf(".", p + 1);
    if (p == 4) {
        let ret = [];
        ret.ar = dato.substring(0, p);
        ret.mnd = dato.substring(p + 1, q);
        ret.dag = dato.substring(q + 1);
        return ret;
    }
    if (p == 1)
        dato = "0" + dato;
    p = dato.indexOf(".");
    q = dato.indexOf(".", p + 1);
    if (q == 4)
        dato = dato.slice(0, q - 1) + "0" + dato.slice(q - 1);

    p = dato.indexOf(".");
    q = dato.indexOf(".", p + 1);

    let ret = [];
    ret.dag = dato.substring(0, p);
    ret.mnd = dato.substring(p + 1, q);
    ret.ar = dato.substring(q + 1);

    return ret;
}

async function finn_kkto(arg) { //kontoinfo valgt kredit-kto
    // if (event)
    var kto = document.getElementById(id_kredit).value;
    if (arg == 0) {
        document.getElementById(id_kredit).value = '';
        document.getElementById(id_kredit).focus();
        // return;
    }
    if (event.key == 'Enter') {
        if (!kto) {
            if (sistepost != null)
                document.getElementById(id_kredit).value = sistepost.kredit;
            await hent_kkto(document.getElementById(id_kredit).value);
        }
        document.getElementById(id_belop).focus();
        return;
    }























    if (cons) console.log('start finn_kkto', arg);
    if (arg == 0)
        document.getElementById(id_kredit).value = '';;
    // var kto = document.getElementById(id_kredit).value;
    //   var dato = split_dato(document.getElementById(2).value);
    var dato = document.getElementById(2).value;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });

    if (cons) console.log('kto: |', kto, '|');
    if (event) {
        if (event.key != undefined)
            kto = kto + event.key;
        var eventkey = event.key;
    }
    if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
        kto = sistepost.kredit.trim();
        document.getElementById(4).value = kto;
    }
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.finn_kto",
        data: ({
            kto: kto,
            dato: dato
        }),
        cache: false,
        success: function (tekst) {

            // if (cons) console.log('tekst finn_kkto: |', tekst), '|';
            const obj2 = JSON.parse(tekst);
            console.log('obj2: ', obj2);
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';

            //         if (isJsonArray(tekst)) {
            if (obj2.length > 1) {
                if (cons) console.log(obj2);
                for (let i = 0; i < obj2.length; i++)
                    //  if (cons) console.log(obj2[i].Ktonr);
                    gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto(' + obj2[i].Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2[i].Navn + '" onclick="hent_kkto(' + obj2[i].Ktonr + ')" ></td></tr>';

            } else {
                if (cons) console.log('single kkto', obj2[0].Ktonr);
                hent_kkto(obj2[0].Ktonr);
            }
            gg = gg + '</table>';
            // sjekker innholdet for debet-kollonnen. Dersom artlisten vises, skiftes den ut. Dersom debetliste vises, droppes debet
            if (document.getElementById("db").innerHTML.includes("Kunde")) {
                if (cons) console.log('fant Kunde');
                document.getElementById("db").innerHTML = '<table width="320"></table>';
            }
            //    document.getElementById("kr").innerHTML = 'GGGGGGGGGGGGGG';//gg;
            document.getElementById("kr").innerHTML = gg;
            if (event.key == 'Enter')
                document.getElementById(id_belop).focus();
        }
    })
}

async function hent_kto(arg) {
    console.log('start hent_kto', arg);

    let kto = document.getElementById(id_debet).value;
    if (arg)
        kto = arg;
    var dato = document.getElementById(2).value;
    tdato = split_dato(dato) //           dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);

    if (cons) console.log('dato: ', dato);
    // kto = arg;
    // try {
    //     const response = 
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.ktoinfo",
        data: ({
            kto1: kto,
            dato: dato
        }),
        cache: false,
        success: function (tekst) {
            if (cons) console.log('hent_kto retur: |', tekst, '!');
            let kk = '';

            obj2 = JSON.parse(tekst);
            if (obj2["Ktonr"])
                kk = '11';
            else if (obj2["kto"])
                kk = '22';


            if (cons) console.log('hent_kto: ', obj2);
            if (typeof obj2 === 'object' && obj2 !== null) {
                let i = Object.keys(obj2).length;  // lengde er 16 eller 34, avhengig av om det finnes saldotall for dato
                var gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Tekst</th><th style="text-align:left; width:150px; ">Info</th></tr><tr>';

                let nokpenger = new Intl.NumberFormat('no-NB', {
                    style: 'currency',
                    currency: 'NOK',
                });
                // const disp = new Intl.NumberFormat('nb-NO', {
                //     style: 'currency',
                //     currency: 'NOK'
                // }).format(disp);
                const budsjett = new Intl.NumberFormat('nb-NO', { style: 'currency', currency: 'NOK' }).format(obj2.budsjett);
                const hittil = new Intl.NumberFormat('nb-NO', { style: 'currency', currency: 'NOK' }).format(obj2.hittil);

                if (kk == 22) {
                    if (obj2.resbal == 'R')  // resultat

                        gg += '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.kto + '"  onclick="hent_kto(' + obj2.kto + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.kto + ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Periode </td>' +
                            '<td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">' + obj2.periode + '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
                            '</td></tr>' +
                            //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +



                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_hittil) +

                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) - (obj2.hittil)) + '</td></tr></table>';
                    else
                        gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.kto + '"  onclick="hent_kto(' + obj2.kto + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Periode </td>' +
                            '<td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">' + obj2.periode + '</td></tr>' +

                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Bevegelse periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Saldo: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) - (obj2.hittil)) + '</td></tr></table>';

                    gg += '</table>';
                    //          document.getElementById("db").innerHTML = gg;
                    document.getElementById(id_debet).value = obj2.kto;
                    // document.getElementById(id_kredit).focus();
                }

                else {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
                    //      if (cons) console.log('KKTO RET: ', gg);

                    gg = gg + '</table>';
                    document.getElementById(id_debet).value = obj2.Ktonr;
                }

                document.getElementById("db").innerHTML = gg;
                // document.getElementById(id_debet).value = obj2.Ktonr;
                let kredit = document.getElementById(id_kredit).value;
                if (arg < 10) {
                    if (!kredit)
                        document.getElementById(id_kredit).focus();
                    else
                        document.getElementById(id_belop).focus();
                }

            }
        }
    })
}


async function hent_kkto(r) {  //henter info om valgt debet-kto
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    let kto = document.getElementById(id_kredit).value;
    if (r)
        kto = r;
    if (cons) console.log('hent_kkto ', kto,);
    //   var dato = split_dato(document.getElementById(2).value);
    var dato = document.getElementById(2).value;
    //   if (cons) console.log('datoA: ', dato, dato.ar, dato.mnd);
    if (cons) console.log('datoA: ', dato);
    console.log("hent_kkto: ", kto, dato);


    // let per = 3;// obj2.Periode ;
    // try {  // henter periodenavn
    //     perioder = await $.ajax({
    //         type: "POST",
    //         data: ({
    //             per: per
    //         }),
    //         url: "index.php?option=com_regn&task=registrering.periode"
    //     });
    // } catch (err) {
    //     console.error(err);
    // }

    // console.log(perioder);
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.ktoinfo",
        data: ({
            kto1: kto,
            dato: dato
        }),
        cache: false,
        success: function (tekst) {
            //   if (cons) console.log('hent_kkto ret: ', tekst);
            // obj2 = JSON.parse(tekst);
            // if (obj2.length > 1) {
            //     gg = gg +
            //         '<tr> <td >FFFFFFFFF<input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
            //         'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
            //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
            //         'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
            // } else {

            //   if (cons) console.log('tekst', tekst);
            obj2 = JSON.parse(tekst);



            // let disp = obj2.belop - obj2.budsjett;
            // disp = new Intl.NumberFormat('nb-NO', {
            //     style: 'currency',
            //     currency: 'NOK'
            // }).format(obj2.belop - obj2.budsjett);
            const budsjett = new Intl.NumberFormat('nb-NO', { style: 'currency', currency: 'NOK' }).format(obj2.budsjett);
            const hittil = new Intl.NumberFormat('nb-NO', { style: 'currency', currency: 'NOK' }).format(obj2.hittil);

            var gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
            //  onkeydown = "hent_kto(id)"

            if (Object.keys(obj2).length > 18) {
                if (obj2.resbal == 'R')  // resultat
                    gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.kto + '"  onclick="hent_kto(' + obj2.kto + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Periode </td>' +
                        '<td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">' + obj2.periode + '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                        '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
                        '</td></tr>' +
                        //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_hittil) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) - (obj2.hittil)) + '</td></tr></table>';
                else // hovedkti
                    gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.kto + '"  onclick="hent_kto(' + obj2.kto + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Periode </td>' +
                        '<td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">' + obj2.periode + '</td></tr>' +

                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Bevegelse periode: </td>' +
                        '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Saldo: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) - (obj2.hittil)) + '</td></tr></table>';
                document.getElementById(id_kredit).value = obj2.kto;
            }


            else {
                gg = gg +
                    '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                    ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                    'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
                //      if (cons) console.log('KKTO RET: ', gg);
                document.getElementById(id_kredit).value = obj2.Ktonr;
            }
            gg = gg + '</table>';

            //   if (cons) console.log(gg);
            document.getElementById("kr").innerHTML = gg;
            if (cons) console.log('kreditkto: ', document.getElementById(id_kredit).value);
            if (r < 10)
                document.getElementById(id_belop).focus();
        }
    })

    // document.getElementById(id_belop).focus();
}


async function UpdateRecord(ref, bilagsnr, buntnr, mode) {
    if (cons) console.log("updateRecord " + ref + " :" + bilagsnr + " :" + buntnr + " :" + mode);
    //if (cons) console.log("UpdateRecord: " + event.key, sistepost, sistepost.Ref);

    //let cc = sistepost.Ref;
    // if (cons) console.log("cc", cc);
    let vv = "";

    // if (event.key !== 'Enter') {
    //     document.getElementById(id_tekst).value = "";
    //     vv="";
    //     if (cons) console.log("UpdateRecord vv etter ikke enter: |" + vv + "| ref: " + ref);
    // } else
    tekst = document.getElementById(id_tekst).value;
    const bk = tekst;
    if (cons) console.log("UpdateRecord vv: |" + vv + "| ref: " + ref, bk);
    // const sistepost = <?php echo $sistepost ?>;
    // if ((tekst == ' ') || ((tekst == '') && (event.key == ' '))) {
    //     tekst = sistepost.tekst.trim();
    //     document.getElementById(id_tekst).value = tekst;


    if (event.key != 'Enter')
        var ref = document.getElementById("ref").value



    const eventkey = event.key;
    // if (cons) console.log("UpdateRecord |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "|");

    // if ((vv == '') && (event.key == 'Enter')) {
    //     const f = await hent_forrige(ref - 1);
    //     if (cons) console.log('f');
    //     if (cons) console.log(f);
    //     if (cons) console.log(f[0].tekst);
    //     document.getElementById(6).value = f[0].tekst;
    //     //     document.getElementById(5).focus();
    //     //    return;
    // }

    var dato = document.getElementById(id_dato).value;
    // if (cons) console.log('updaterecord dato: ', dato);
    var art = document.getElementById(1).value;

    var debet = document.getElementById(3).value;
    var kredit = document.getElementById(4).value;
    var belop = document.getElementById(5).value;
    belop = belop.replaceAll(",", ".");
    // if (mode == 'valuta')
    var valuta = document.getElementById("val").value;
    //    else var valuta = 0;
    var tekst = document.getElementById(6).value;

    var v1 = event.key == 'Enter';
    // if (cons) console.log('før dato: ', dato[0], dato[2], dato[4]);
    if (dato[2] == '-')
        dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
    // if (cons) console.log('updaterecord dato: ', dato);


    if (event.key == 'Enter') {
        // if (cons) console.log(tekst + '  ' + event.key + '   ' + v1);

        if (valuta == '') valuta = 0;
        //       if (cons) console.log('val: ' + valuta);
        if (dato == '') {
            alert('feil i dato');
            document.getElementById(2).focus();
            return; //exit;
        }
        if (debet == '' && kredit == '') {
            alert('feil i konto');
            if (debet == '')
                document.getElementById(3).focus();
            else if (kredit == '')
                document.getElementById(4).focus();
            return;
        }
        if (belop == 0) {
            alert('feil i belop');
            document.getElementById(5).focus();
            return;
        }
        //if (cons) console.log('dato1 '+dato);
        if ((dato[2] == "-") && (dato[5] == "-")) {
            var dato = dato.substring(6, 10) + "-" + dato.substring(3, 5) + "-" + dato.substring(0, 2);
        };
        //onsole.log('dato2 '+dato);
        //               alert("ggg " + dato[2] + " : " + dato[5]);
        //    alert("før oppdatering " + dato+ 'event.key: '+event.key);
        if (eventkey == 'Enter') {
            //              if (cons) console.log("prossess..");


            // const p = await sjekk_trans();
            // //   if (cons) console.log('p: '+p.length);
            // const tekst = await sjekk_hist();
            // //   if (cons) console.log('v: ');
            // //         if (cons) console.log(v);

            // //     if (cons) console.log('# trans: '+p.length);
            // //    if (cons) console.log('# hist: '+v.length);
            // //if (cons) console.log('datopos: '+dato[4]+'  '+dato[7]);

            // var text = '';
            // if (p.length != 0) {
            //     text = p.length + ' poster finnes i transreg fra før \n';
            //     for (var i = 0; i < p.length; i++) {
            //         text += p[i].Ref + '  ' + p[i].Dato + '  ' + p[i].belop + '  ' + p[i].bilag + "\n";
            //     };
            // }

            // if (v.length != 0) {
            //     text += v.length + ' poster finnes  i hist fra før \n';
            //     for (var i = 0; i < v.length; i++) {
            //         text += v[i].ref + '  ' + v[i].Dato + '  ' + v[i].belop + '  ' + v[i].Bilag + "\n";
            //     };
            // }

            // if (v.length != 0 || p.length != 0)
            //     alert(text);

            // //alert(+p.length+' poster finnes fra før \n'; for (let i=0;i<p.length;i++) {p[i].Ref+' Bilag: '+p[i].bilag+' Beløp: '+p.belop+' Dato: '+p.dato);




            await $.ajax({
                //                return new Promise((resolve, reject) => {
                //                 $.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.f_oppdater",
                //           url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    //        mode: "oppdater",
                    ref: ref,
                    bilagsnr: bilagsnr,
                    buntnr: buntnr,
                    art: art,
                    dato: dato,
                    debet: debet,
                    kredit: kredit,
                    belop: belop,
                    valuta: valuta,
                    tekst: tekst
                }),
                cache: false,
                success: function (tekst) {
                    if (cons) console.log(tekst);
                    //if (cons) console.log('dato3: '+dato);
                    //    if (cons) console.log('valuta: ' + valuta);
                    // if (cons) console.log(tekst)
                    //               alert("stop");
                    //                  if (cons) console.log("Record successfully updated ");
                    //  location.reload();
                    //   var obj2 = JSON.parse(tekst);
                    //     if (cons) console.log(obj2);
                    //             if (cons) console.log(tekst);
                    //             resolve(tekst);
                    //             alert("Record successfully updated" + tekst);
                }
            });


            //    location.reload();
            //  window.location.reload();
        }
        window.location.reload();
        //#__regn_kto?
        list_art();

        //     }

        //   document.getElementById(1).focus();
        //   alert("ferdig");

    }

}

function belop(mode) {

    var kto = document.getElementById(5).value;
    var dato = document.getElementById(id_dato).value;
    var ent = event.key;
    var b = false;
    if (cons) console.log("belop: " + kto + ' ent: ' + ent + ' dato: ' + dato + ' modus: ' + mode);
    let bbb = sjekk_bokstaver(kto.substring(0, 3));
    //  kto = kto + ent;
    //       if (cons) console.log('belop1: ' + kto + ' s;ubstring: ' + kto.substring(0, 3));
    if (sjekk_bokstaver(kto.substring(0, 3)))
        mode = 'valuta';
    else mode = 'standard';
    //if (ent == 'Enter')
    //       if (cons) console.log('belop2: ' + kto+ ' (kto.length == 3): '+(kto.length == 3)+' sjekk_bokstaver(kto):'+sjekk_bokstaver(kto)
    //      +' ((kto.length == 3) &&  sjekk_bokstaver(kto)): '+((kto.length == 3) &&  sjekk_bokstaver(kto)));
    b = ((kto.length == 3) && sjekk_bokstaver(kto.substring(0, 3)))
    if (b == true) {
        //          if (cons) console.log('belop3: ' + kto.substring(0, 3).toUpperCase());
        kto = kto.substring(0, 3).toUpperCase(); // + kto.substring(5);
        fra = kto.substring(0, 3).toUpperCase(); // + kto.substring(5);
        //           if (cons) console.log('fra ' + fra);
        document.getElementById(5).value = kto + ' ';

    }

    if (ent != 'Enter')
        kto = kto + ent;
    var bel1 = kto.substring(4);
    var bel = 100;
    /*
          var bel= <?php $fra = '+fra+';
          echo currency($fra, 'NOK'); ?>;//kto.substring(4);
    //    if (cons) console.log('belop3a: ' + bel + ' : ' + bel1);
    bel = bel * bel1;
     //   if (cons) console.log('belop3b: ' + bel);
                       */
    //   if (cons) console.log(kto + ' ent: ' + ent + ' mode: ' + mode);
    if (ent == 'Enter') {
        if (mode == 'valuta') {
            //       if (cons) console.log('retur videre..');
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
                    //    if (cons) console.log('tekst currency: ' + tekst + " kto: " + kto);
                    bel = tekst;
                    document.getElementById(5).value = bel; //.replace('.',',');
                    //    if (cons) console.log('enter');
                    //    if (cons) console.log('belop7: '+bel);
                    //  document.getElementById(5).value=bel;
                    //  document.getElementById(5).value=kto.substring(4);
                    document.getElementById("val").value = kto;
                    document.getElementById("val").style.textAlign = "right";
                }
            });

        }
        document.getElementById(5).style.textAlign = "right";
        document.getElementById(id_tekst).focus();
        //if (cons) console.log(document.getElementById(5).value);
    }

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
async function btn(a) {
    let debet = document.getElementById("debet" + a).value;
    let kredit = document.getElementById("kredit" + a).value;
    console.log('btn1', a);
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.oppdater_kto",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        data: ({
            id: a,
            debet: debet,
            kredit: kredit
        }),
        cache: false,
        success: function (tekst) {
            console.log(tekst);
            window.location.reload();
        }
    })
}



// console.log('btn ', a)
// document.getElementById("button" + a).style.display = "inline-block";
// let debet = document.getElementById("debet" + a).value;
// // let xbtn = document.getElementById('xbtn').value;
// let xbtn = sessionStorage.getItem('xbtn');
// console.log('xbtn', xbtn); // "JohnDoe"
// if (xbtn != 'NULL') {
//     console.log('xbtn', xbtn); // "JohnDoe"
//     document.getElementById("button" + xbtn).style.display = "none";
// }
// sessionStorage.setItem('xbtn', a);
// }

// async function btn1(a) {
//     console.log('btn1', a)
//     await $.ajax({
//         type: "POST",
//         url: "index.php?option=com_regn&task=registrering.slettpost",
//         //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
//         data: ({
//             nr: a
//         }),
//         cache: false,
//         success: function (tekst) {
//             console.log(tekst);
//             window.location.reload();
//         }
//     })
// }




function toggleDropdown1() {
    console.log("toggleDropdown");
    document.getElementById("dropdownList").classList.toggle("show");
}

function toggleDropdown10() {
    const dropdown = document.getElementById("checkboxes");
    console.log("toggleDropdown", dropdown);
    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
    console.log(dropdown.style.display)
    if (dropdown.style.display === "none") {
        document.getElementById("myForm1").submit();
    }
}

document.querySelectorAll('#dropdownList input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', updateSelected);
});

function updateSelected() {
    const selected = [];
    document.querySelectorAll('#dropdownList input[type=checkbox]:checked')
        .forEach(cb => selected.push(cb.value));

    document.getElementById("selectedItems").textContent =
        selected.join(", ");

    document.querySelector(".dropdown-button").textContent =
        selected.length ? selected.join(", ") : "Select items";
}

// Close dropdown when clicking outside
window.onclick = function (event) {
    if (!event.target.matches('.dropdown-button')) {
        document.querySelectorAll(".dropdown-content").forEach(dd => {
            dd.classList.remove("show");
        });
    }
}



function toggleDropdown2() {
    const menu = document.getElementById("myDropdown");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

// // Close when clicking outside
// window.onclick = function (event) {
//     if (!event.target.closest(".dropdown")) {
//         document.getElementById("myDropdown").style.display = "none";
//     }
// };



async function oppdater_hist() {
    console.log('oppdater hist');
        await $.ajax({
            type: "POST",
            //    url: "/components/com_regn/views/Registrering/tmpl/update.php",
            url: "index.php?option=com_regn&task=registrering.oppdater_hist",
            data: ({
                mode: "oppdater_hist"
            }),
            cache: false,
            success: function (tekst) {
                //         console.log(tekst);
                //window.
                location.reload();
            }
        })
}

