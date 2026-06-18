// list_art1();
//test();
//alert("registrering.js er lastet");




// Now it's a real JS object


async function finn_kto(i) { // list konti
    let eventkey = event.key;
    console.log("finn_ktoA ", eventkey, '|');

    if ((event.key == 'Enter') && (i == 5)) {
        if (sistepost != null)
            document.getElementById(id_debet).value = sistepost.debet;
        hent_kto(document.getElementById(id_debet).value);

        //     document.getElementById(id_kredit).focus();
        return;
    };

    let gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';

    console.log("finn_kto ", i);
    // if (event.key == "Enter") {
    //     // if (i==1) {
    //     (document.getElementById(id_debet).value == sistepost.debet);
    //     finn_kkto(1);
    //     document.getElementById(id_kredit).focus();
    //     return;
    //     //  }
    // }
    // // document.getElementById(id_debet).value = sistepost;
    // return;;
    // var dato = document.getElementById(2).value;
    if (i == 0) {
        kto = '';
        document.getElementById(id_debet).value = '';
    }
    // if (i != 0) 
    {
        let kto = document.getElementById(id_debet).value;
        if (eventkey != undefined)
            kto = kto + eventkey;
        // if (kto && kto.value)
        console.log("Value kto:", kto, i)
        // else
        //     return;
        var dato =  split_dato(document.getElementById(2).value);
        // var d = '0';
        // var month = '0';
        // var year = '0';
        var day = '0';

        // if (dato > '') {
        //     d = new Date();
        //     console.log(d,dato);
        //     d=dato;
        //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        // day = dato.substring(0, 2);
        // month = dato.substring(3, 5);
        // year = dato.substring(6.9);
        //     console.log('dato5: ',dato);
        //     month = d.getMonth() + 1;
        //     day = d.getDate();
        //     year = d.getFullYear();
        //     if (month < 10) month = '0' + month;
        //     if (day < 10) day = '0' + day;
        //     dato = day + '.' + month + '.' + year;
        //     document.getElementById(2).value = dato;
        //     console.log('hentet dato: |', dato, '|');
        // }
        // console.log('konv dato:|', dato, '|', year, '|', month, '|', day, '|');

        // dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        // const date = new Date(dato);
        // const year = date.getFullYear();
        // const month = date.getMonth() + 1;
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });
        console.log('kto: |', kto, '|');
        // if (event.key != undefined)
        //     kto = kto + event.key;
        // var eventkey = event.key;
        // if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
        //     kto = sistepost.debet.trim();
        //     document.getElementById(3).value = kto;

        // }

        // console.log('dato: ', dato, year, month);
        // if (i == 0) {
        //     document.getElementById(3).value = '';
        //     //    kto = '';
        // }
        // if (kto === undefined)

        // if (event.key === undefined)
        //     event.key = '';


        //    if (event.key == 'Enter')

        console.log('kto enter: ', kto);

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
                //                        console.log('retur: |', tekst, '|');
                let gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
                //    console.log(gg);
                if (tekst) {
                    const obj2 = JSON.parse(tekst);
                    console.log(obj2);
                    // // gg = gg +
                    // //     '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    // //     'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                    // //     ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                    // //     'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';

                    // //      console.log(gg);
                    // // if (!(obj2.budsjett == null)) {
                    //              if (isJsonArray(tekst)) {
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
                        //      console.log(gg);
                        document.getElementById("db").innerHTML = gg;
                    } else {
                        document.getElementById(3).value = obj2[0].Ktonr;



                        hent_kto(obj2[0].Ktonr);



                    }



                    //     obj2 = JSON.parse(tekst);
                    // let disp = obj2.budsjett - obj2.belop;
                    // console.log('disp: ', 'disp');
                    // disp = new Intl.NumberFormat('nb-NO', {
                    //     style: 'currency',
                    //     currency: 'NOK'
                    // }).format(disp);
                    // const budsjett = new Intl.NumberFormat('nb-NO', {
                    //     style: 'currency',
                    //     currency: 'NOK'
                    // }).format(obj2.budsjett);
                    // const hittil = new Intl.NumberFormat('nb-NO', {
                    //     style: 'currency',
                    //     currency: 'NOK'
                    // }).format(obj2.hittil);

                    // console.log('obj2 single: ', obj2, obj2.belop);
                    // if (obj2.belop)
                    //     gg = gg +
                    //         '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    //         'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                    //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                    //         'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
                    //         '<tr><td style="text-align:right; border-width:0px;width:100px  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                    //         '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
                    //         '</td></tr>' +
                    //         //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                    //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                    //         '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett) +
                    //         '</td></tr>' +
                    //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                    //         '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_hittil) +
                    //         '</td></tr>' +
                    //         '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                    //         '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +
                    //         '</td></tr>' +
                    //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                    //         '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) - (obj2.hittil)) + '</td></tr></table>';
                    // else
                    //     gg = gg +
                    //         '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    //         'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                    //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                    //         'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';


                    // // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                    // //     budsjett + '</td></tr>' +
                    // //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                    // //     hittil + '</td></td>' +
                    // //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                    // //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                    // // }
                    // // console.log('gg:', gg);

                    // //        document.getElementById("db").innerHTML = gg;
                    // // const amount = 1234567.89;
                    // // const
                    // //     //  formatted = new Intl.NumberFormat('en-US', {
                    // //     //     style: 'currency',
                    // //     //     currency: 'USD'
                    // //     // }).format(amount);
                    // //     formatted = new Intl.NumberFormat('nb-NO', {
                    // //         style: 'currency',
                    // //         currency: 'NOK'
                    // //     }).format(amount);
                    // // console.log(formatted); // Output: $1,234,567.89



                }
                // gg = gg + '</table>';
                // //        document.getElementById("db").innerHTML = gg;
                // //      console.log(gg);
                // document.getElementById("db").innerHTML = gg;
                finn_kkto(0);
            }
        })

    }
}

function finn_kto5() {
    console.log('finn_kto5');
    finn_kto(5);

}

function datokonv4(regnskapsar) {
    console.log("datokonv4", "finn_kto333");
    const input = event.target;
    let buf = document.getElementById(id_dato).value + event.key;
    console.log("buf:", buf);

    // if (event.key === 'Enter') {
    //         // Clear the actual text inside the input
    //         input.value = "";
    //       document.getElementById(id_dato).focus();
    // }
    console.log('1', event.key);
    if (event.key != 'Enter') {
        event.preventDefault();
        event.stopPropagation();
        console.log('2', event.key);

        document.getElementById(id_dato).focus();
        return;
    }
    console.log('3', event.key);

    let firma_regnskapsar = regnskapsar;
    let forrigedato = "";
    if (sistepost)
        forrigedato = sistepost.Dato;
    else {
        forrigedato = new Date().toISOString().split('T')[0];
        console.log(forrigedato);
    }
    console.log("datokonv4", forrigedato);
    if (buf === 'Enter') {
        ///  finn_kto(5);
        forrigedato = snu_dato(forrigedato);
        document.getElementById(id_dato).value = forrigedato;
        // finn_kto(0);
        console.log("datokonv4 forrige", forrigedato);
        finn_kto(0);
        event.preventDefault();
        event.stopPropagation();
        console.log('4', event.key);
        document.getElementById(id_debet).value="";
        console.log('debet', document.getElementById(id_debet).value);
        document.getElementById(id_debet).focus();
        // finn_kto(0);
        return;

    }
    let today = new Date().toLocaleDateString('no-NO');

    console.log('datokonv4: ', today);
    let pos1 = today.indexOf(".");
    let pos2 = today.lastIndexOf(".");


    // console.log(today, '  ', pos1, '  ', pos2);
    if (pos1 == 1) today = '0' + today;
    pos1 = today.indexOf(".");
    pos2 = today.lastIndexOf(".");
    // console.log(today, '  ', pos1, '  ', pos2);
    if (pos2 == 4) today = today.substring(0, 3) + '0' + today.substring(3);
    pos1 = today.indexOf(".");
    pos2 = today.lastIndexOf(".");
    // console.log(today, '  ', pos1, '  ', pos2);


    // let firma_regnskapsar = "<?php echo $regnskapsar ?>";
    // let forrigedato = <?php echo $sistepost ?>;

    if (forrigedato == null) {
        fdag = today.substring(0, 2);
        fmnd = today.substring(3, 5);
        //#far = today.substring(6, 10);
        far = firma_regnskapsar
        console.log('fdag: ', fdag, ' fmnd: ', fmnd, ' far: ', far);
    } else {
        // console.log('forrigedato: ', forrigedato, ' firma_regnskapsar: ', firma_regnskapsar, ' dagen: ', today);
        fdag = forrigedato.substring(8, 10);
        fmnd = forrigedato.substring(5, 7);
        far = forrigedato.substring(0, 4);
        console.log('fdag: ', fdag, ' fmnd: ', fmnd, ' far: ', far);
    }
    //const obj1 = JSON.parse(forrigepost);
    //  console.log(obj1);
    let dato = document.getElementById(id_dato).value;
    if ((dato == ' ') || (dato == '0')) dato = fdag + ',' + fmnd + ',' + far;
    //           if ((dato == ' ') || (dato == '0')) dato = fdag + '.' + fmnd + '.' + far;
    //         if ((dato == ' ') || (dato == '0')) dato = far + ',' + fmnd + ',' + fdag;
    let debet = document.getElementById(id_debet).value;
    let kredit = document.getElementById(id_kredit).value;
    let belop = document.getElementById(id_belop).value;
    console.log('debet |', debet, '| debet |', debet, '| belop |', belop, '| regnskapsar ', firma_regnskapsar);
    //   console.log('forrige ', forrigedato['Dato']);
    let mnd = '';
    let dag = '';
    let ar = '';

    // console.log('dato: ', dato);
    let p = dato.indexOf(',');
    let q = dato.indexOf(',', p + 1);
    if (p == -1) {
        p = dato.indexOf('.');
        q = dato.indexOf('.', p + 1);
    }


    dag = dato.substring(0, p);
    // console.log(p, ' ', q, ' dag: ', dag, ' dato: ', dato, ' ar: ', ar);
    if (dag.length < 2) dag = '0' + dag;
    if (q == -1) {
        if (p == -1) {
            if ((dato == '0') || (dato == '0')) {
                mnd = fmnd;
                ar = far;
                dag = fdag;
            } else {
                mnd = fmnd;
                ar = far;
                dag = dato;
                dato = dag + '.' + mnd + '.' + ar;
                // console.log('dato etter retting', dato);
            }
        } else {
            mnd = dato.substring(p + 1);
            ar = far
        } //firma_regnskapsar}
        if (dag.length == 1)
            dag = '0' + dag;
        console.log('dagA: ', dag);
    } else
        mnd = dato.substring(p + 1, q);
    if (mnd.length < 2) mnd = '0' + mnd;
    // console.log('ar |', dato.substring(q + 1), '|');
    if (ar == '') ar = dato.substring(q + 1);
    //    ar = dato.substring(q + 1);
    // if (dato.substring(q + 1) == '') {
    //     ar = far; //firma_regnskapsar;
    //     console.log('ar er null');
    // }
    //      if ((ar > 0) && (ar < 40)) ar = '20' + ar;
    //    ar = firma_regnskapsar;

    // console.log(p, ' ', q, ' dag: ', dag, ' mnd: ', mnd, ' ar: ', ar);

    dato = dag + '.' + mnd + '.' + ar;
    //      dato = ar + '-' + mnd + '-' + dag;
    dato = dato.replace(/,/g, "");
    document.getElementById(id_dato).value = dato;
    // co
    //
    // nsole.log(p, ' ', q, ' ', dag, ' ', mnd, ' ', ar, ' ', dato);;

    console.log('debet: ', debet, ' kredit: ', kredit, ' belop: ', belop);
    if (debet != '') hent_kto1(debet, 4);
    if (kredit != '') hent_kkto1(kredit, 4);



    if (debet == '') {
        finn_kto(0);
        document.getElementById(id_debet).focus();
    } else if (kredit == '') {
        finn_kkto(0);
        document.getElementById(id_kredit).focus();
    } else if (belop == '')
        document.getElementById(id_belop).focus();
    else document.getElementById(id_tekst).focus();



}

//list_art(1)
function endre_ar() {
    console.log("endre_ar ");
    let ar = document.getElementById("valg_ar").value; 5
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

function snu_dato(dato) {
    return dato.substring(8, 10) + "." + dato.substring(5, 7) + "." + dato.substring(0, 4);

}

async function list_art(i) {
    //       alert("list_art " + i);
    var b = document.getElementById('1').value;
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;
    console.log("list_art", event.key);
    if (event.key == 'Enter') {
        document.getElementById(id_dato).focus();
        return;
    }

    //console.log("list_art |" + b + "| event key:|" + event.key + "| art|" + art + "| ref:|" + ref + "|");
    // console.log(document.getElementById("kr").innerHTML.substring(0, 8));
    document.getElementById("kr").innerHTML = '';
    //    var kto = document.getElementById(3).value;
    /*     if (b!=null){*/
    return
    if ((b == '') && (event.key == 'Enter')) {
        // console.log('starter rutine...');
        const f = await hent_forrige(ref - 1);
        // console.log('f');
        // console.log(f);
        //   console.log('f[0].Bilagsart', f[0].Bilagsart);
        //  const b = await hent_art(f[0].Bilagsart);
        // document.getElementById(1).value = f[0].Bilagsart;
        // document.getElementById(2).value = f[0].Dato;
        // document.getElementById(3).value = f[0].debet;
        // document.getElementById(4).value = f[0].kredit;
        // document.getElementById(5).value = f[0].belop;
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
    //   console.log('list_art: ' + b);}*/
    if (event.key == 'Enter') {

        // console.log('starter rutine 2');
        document.getElementById(2).focus();
        hent_art(document.getElementById('1').value);
        /*
                   if (document.getElementById(2).value == '') {

                       document.getElementById(2).focus();
                   } else {
                       document.getElementById(3).focus();
                   } */
    } else {
        // console.log('starter ajax');
        jQuery.ajax({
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
    //   console.log('list_art1 ' + lart);


}
function sjekk_trans(id) {
    //                                     function selectOption1() {
    //           console.log('sjekk_trans');
    var dato = document.getElementById(2).value;
    var belop = document.getElementById(5).value;
    //    console.log('sjekk_trans '+dato+'   '+belop );

    return new Promise((resolve, reject) => {
        $.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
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
                //          console.log('sjekk_trans tekst1: '+tekst);
                if (tekst == 'ukjent')
                    resolve(tekst)
                else {
                    const obj5 = JSON.parse(tekst);
                    //     console.log('trans obj '+obj5.length);
                    //           console.log(obj5);
                    resolve(obj5);
                }
            }

        })
    })
}

function sjekk_hist(id) {
    //                                     function selectOption1() {
    //             console.log('sjekk_trans');
    var dato = document.getElementById(2).value;
    var belop = document.getElementById(5).value;
    //  console.log('sjekk_trans '+dato+'   '+belop );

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
                //            console.log('sjekk_hist tekst: '+tekst);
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

async function UpdateRecord2(ref, bilagsnr, buntnr, mode) {
    //        async function resultat() {
    console.log('UpdateRecord: ');



    const p = await sjekk_trans();
    //           console.log('p: '+p);
    const v = await sjekk_hist();
    //     console.log('v: '+v);
    //    console.log('resultat ' + v);
    if (p == 'ukjent' && v == 'ukjent') {
        // console.log('kaller updatrecord ' + ref + ' ' + bilagsnr + '  ' + buntnr + '  ' + mode);
        //              const u= await UpdateRecord1(ref, bilagsnr, buntnr, mode);
    }
}

function getMessage(p) {
    //              console.log('getMessage '+p[1].Ref);
    var text = "Here your great content of myArray:\n";
    for (var i = 0; i < p.length; i++) {
        text += p[i].Ref + "\n";
    }
}

async function UpdateRecord(ref, bilagsnr, buntnr) {
    //   console.log("updateRecord " + ref + " :" + bilagsnr + " :" + buntnr + " :" + mode);
    console.log("envent key: " + event.key);

    let vv = "";

    // if (event.key !== 'Enter') {
    //     document.getElementById(id_tekst).value = "";
    //     vv="";
    //     console.log("UpdateRecord vv etter ikke enter: |" + vv + "| ref: " + ref);
    // } else
    vv = document.getElementById(id_tekst).value;
    const bk = vv;
    console.log("UpdateRecord vv: |" + vv + "| ref: " + ref, bk);

    if ((vv == ' ') || ((vv == '') && (event.key == ' '))) {
        vv = sistepost.tekst.trim();
        document.getElementById(id_tekst).value = vv;


    }
    if (event.key != 'Enter')
        var ref = document.getElementById("ref").value



    const eventkey = event.key;
    // console.log("UpdateRecord |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "|");

    // if ((vv == '') && (event.key == 'Enter')) {
    //     const f = await hent_forrige(ref - 1);
    //     console.log('f');
    //     console.log(f);
    //     console.log(f[0].tekst);
    //     document.getElementById(6).value = f[0].tekst;
    //     //     document.getElementById(5).focus();
    //     //    return;
    // }

    var dato = document.getElementById(id_dato).value;
    // console.log('updaterecord dato: ', dato);
    var art = document.getElementById(1).value;

    var debet = document.getElementById(3).value;
    var kredit = document.getElementById(4).value;
    var belop = document.getElementById(5).value;
    // if (mode == 'valuta')
    var valuta = document.getElementById("val").value;
    //    else var valuta = 0;
    var tekst = document.getElementById(6).value;

    var v1 = event.key == 'Enter';
    // console.log('før dato: ', dato[0], dato[2], dato[4]);
    if (dato[2] == '-')
        dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
    // console.log('updaterecord dato: ', dato);


    if (event.key == 'Enter') {
        // console.log(tekst + '  ' + event.key + '   ' + v1);

        if (valuta == '') valuta = 0;
        //       console.log('val: ' + valuta);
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
        //console.log('dato1 '+dato);
        if ((dato[2] == "-") && (dato[5] == "-")) {
            var dato = dato.substring(6, 10) + "-" + dato.substring(3, 5) + "-" + dato.substring(0, 2);
        };
        //onsole.log('dato2 '+dato);
        //               alert("ggg " + dato[2] + " : " + dato[5]);
        //    alert("før oppdatering " + dato+ 'event.key: '+event.key);
        if (eventkey == 'Enter') {
            //              console.log("prossess..");


            const p = await sjekk_trans();
            //   console.log('p: '+p.length);
            const v = await sjekk_hist();
            //   console.log('v: ');
            //         console.log(v);

            //     console.log('# trans: '+p.length);
            //    console.log('# hist: '+v.length);
            //console.log('datopos: '+dato[4]+'  '+dato[7]);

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

            //alert(+p.length+' poster finnes fra før \n'; for (let i=0;i<p.length;i++) {p[i].Ref+' Bilag: '+p[i].bilag+' Beløp: '+p.belop+' Dato: '+p.dato);




            jQuery.ajax({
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
                    //console.log('dato3: '+dato);
                    //    console.log('valuta: ' + valuta);
                    // console.log(tekst)
                    //               alert("stop");
                    //                  console.log("Record successfully updated ");
                    //  location.reload();
                    //   var obj2 = JSON.parse(tekst);
                    //     console.log(obj2);
                    //             console.log(tekst);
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

        document.getElementById(1).focus();
        //   alert("ferdig");

    }

}

function split_dato(dato) {
    let p = dato.indexOf(".");
    if (p == 1)
        dato = "0" + dato;
    p = dato.indexOf(".");
    let q = dato.indexOf(".", p + 1);
    if (q == 4)
        dato = dato.slice(0, q - 1) + "0" + dato.slice(q - 1);

    p = dato.indexOf(".");
    q = dato.indexOf(".", p + 1);

    const ret = {}
    ret.dag = dato.substring(0, p);
    ret.mnd = dato.substring(p + 1, q);
    ret.ar = dato.substring(q + 1);

    return ret;
}


async function finn_kkto444(arg) {
    console.log("finn_kkto", kto);
    var kto = document.getElementById(id_kredit).value;
    console.log("finn_kkto", kto);

}


async function finn_kktoFF(arg) { //kontoinfo valgt kredit-kto
    console.log('finn_kkto');
    if (event.key == 'Enter') {
        document.getElementById(id_belop).value = sistepost.belop;
        document.getElementById(id_tekst).focus();
        return;
    };
    if (arg == 0)  // viser liste av alle kti
        document.getElementById(id_kredit).value = '';;
    // viser spesifikk kto hviis arg<>0
    var kto = document.getElementById(id_kredit).value;
    if (event.key != undefined)
        kto = kto + event.key;
    var dat = document.getElementById(2).value;
    let dato = split_dato(document.getElementById(2).value);
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });


    // try {
    //     const data = await $.ajax({
    //         type: "POST",
    //         url: "index.php?option=com_regn&task=registrering.finn_kto",
    //         data: ({
    //             kto: kto,
    //             per: dato.mnd,
    //             ar: dato.ar,
    //             cache: false,
    //             success: function (tekst) {
    //                 obj2 = JSON.parse(tekst);
    //                 console.log(obj2);
    //                 let gg =
    //                     '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
    //                 if (obj2.length > 1)
    //                     for (let i = 0; i < obj2.length; i++) {
    //                         //  console.log(obj2[i].Ktonr);
    //                         gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
    //                             'id="oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto(' + obj2[i].Ktonr + ')"></td>' +
    //                             ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
    //                             'id="kk" value="' + obj2[i].Navn + '" onclick="hent_kkto(' + obj2[i].Ktonr + ')" ></td></tr>';
    //                     }
    //                 else {

    //                     hent_kkto(obj2[0].Ktonr);
    //                     // console.log("sigler");
    //                     // jQuery.ajax({
    //                     //     type: "POST",
    //                     //     url: "index.php?option=com_regn&task=registrering.kontoinfo",
    //                     //     data: ({
    //                     //         kto: kto,
    //                     //         per: dato.mnd,
    //                     //         ar: dato.ar
    //                     //     }),
    //                     //     cache: false,
    //                     //     success: function (tekst) {
    //                     //         console.log(tekst);
    //                     //         // obj2 = JSON.parse(tekst)

    //                     //         // let disp = obj2.budsjett - obj2.belop;
    //                     //         // disp = new Intl.NumberFormat('nb-NO', {
    //                     //         //     style: 'currency',
    //                     //         //     currency: 'NOK'
    //                     //         // }).format(disp);
    //                     //         // const budsjett = new Intl.NumberFormat('nb-NO', {
    //                     //         //     style: 'currency',
    //                     //         //     currency: 'NOK'
    //                     //         // }).format(obj2.budsjett);
    //                     //         // const hittil = new Intl.NumberFormat('nb-NO', {
    //                     //         //     style: 'currency',
    //                     //         //     currency: 'NOK'
    //                     //         // }).format(obj2.hittil);
    //                     //         // gg = gg + '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
    //                     //         //     'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kkto(' + obj2.Ktonr + ')"></td>' +
    //                     //         //     ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
    //                     //         //     'id="kk" value="' + obj2.Navn + '" onclick="hent_kkto(' + obj2.Ktonr + ')" ></td></tr>' +
    //                     //         //     '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
    //                     //         //     '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
    //                     //         //     '</td></tr>' +
    //                     //         //     //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
    //                     //         //     '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
    //                     //         //     '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett) +
    //                     //         //     '</td></tr>' +
    //                     //         //     '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
    //                     //         //     '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_hittil) +
    //                     //         //     '</td></tr>' +
    //                     //         //     '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
    //                     //         //     '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +
    //                     //         //     '</td></tr>' +
    //                     //         //     '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
    //                     //         //     '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) - (obj2.hittil)) + '</td></tr></table>';
    //                     //     }

    //                     // })



    //                     // //       sjekker innholdet for debet-kollonnen. Dersom artlisten vises, skiftes den ut. Dersom debetliste vises, droppes debet



    //                 }
    //                 gg = gg + '</table>';
    //                 if (document.getElementById("db").innerHTML.includes("Kunde")) {
    //                     console.log('fant Kunde');
    //                     document.getElementById("db").innerHTML = '<table width="320"></table>';
    //                 }
    //                 document.getElementById("kr").innerHTML = gg;
    //             }
    //         })
    //     })
    // }
    // catch (error) {
    //     //HTMLFormControlsCollection.error
    //     console.log("error");
    //     // console.error("AJAX Error:", error.statusText);
    // }
}



async function finn_kkto(arg) { //kontoinfo valgt kredit-kto
    // if (event.key == 'Enter') {
    //     document.getElementById(id_belop).focus();
    //     return;
    // }

    if (event.key == 'Enter') {
        document.getElementById(id_belop).value = sistepost.belop;
        document.getElementById(id_tekst).focus();
        return;
    };
    console.log('start finn_kkto');
    if (arg == 0)
        document.getElementById(id_kredit).value = '';;
    var kto = document.getElementById(id_kredit).value;
    var dato = split_dato(document.getElementById(2).value);
    //    dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);

    // var d = '0';
    // var month = '0';
    // var year = '0';
    // var day = '0';

    // if ((dato > '') && (dato != '..')) {
    //     d = new Date();
    //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    //     month = d.getMonth() + 1;
    //     day = d.getDate();
    //     year = d.getFullYear();
    //     if (month < 10) month = '0' + month;
    //     if (day < 10) day = '0' + day;
    //     dato = day + '.' + month + '.' + year;
    //     document.getElementById(2).value = dato;
    //     console.log('hentet dato: |', dato, '|');
    // }


    // month = dato.substring(3, 5)
    // day = dato.substring(0, 2)
    // year = dato.substring(6.9)
    // console.log('dato: ', dato, year, month, kto);
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });

    console.log('kto: |', kto, '|');
    if (event.key != undefined)
        kto = kto + event.key;
    var eventkey = event.key;
    // console.log('kto: ', kto);




    if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
        kto = sistepost.kredit.trim();
        //    console.log('kto: |', kto, '|siste post: ', sistepost);
        document.getElementById(4).value = kto;
        //  console.log('kto: |', kto, '|siste post: ', sistepost);
    }

    jQuery.ajax({
        type: "POST",
        //       url: "index.php?option=com_regn&task=registrering.finn_kto",
        url: "index.php?option=com_regn&task=registrering.finn_kto",
        data: ({
            kto: kto,
            dato: dato
            // per: month,
            // ar: year
        }),
        cache: false,
        success: function (tekst) {

            // console.log('tekst finn_kkto: |', tekst), '|';
            obj2 = JSON.parse(tekst);
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';

            //         if (isJsonArray(tekst)) {
            if (obj2.length > 1) {
                console.log(obj2);
                for (let i = 0; i < obj2.length; i++)
                    //  console.log(obj2[i].Ktonr);
                    gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto(' + obj2[i].Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2[i].Navn + '" onclick="hent_kkto(' + obj2[i].Ktonr + ')" ></td></tr>';

            } else {
                console.log('single kkto');
                hent_kkto(obj2[0].Ktonr);

                // let disp = obj2[0].budsjett - obj2[0].belop;
                // disp = new Intl.NumberFormat('nb-NO', {
                //     style: 'currency',
                //     currency: 'NOK'
                // }).format(disp);
                // const budsjett = new Intl.NumberFormat('nb-NO', {
                //     style: 'currency',
                //     currency: 'NOK'
                // }).format(obj2[0].budsjett);
                // const hittil = new Intl.NumberFormat('nb-NO', {
                //     style: 'currency',
                //     currency: 'NOK'
                // }).format(obj2[0].hittil);
                // console.log('belop: ',obj2[0].belop);
                // if (obj2[0].belop)
                //     gg = gg + '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                //         'id="oo" value="' + obj2[0].Ktonr + '"  onclick="hent_kkto(' + obj2[0].Ktonr + ')"></td>' +
                //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                //         'id="kk" value="' + obj2[0].Navn + '" onclick="hent_kkto(' + obj2[0].Ktonr + ')" ></td></tr>' +
                //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                //         '<td  style="text-align:right;" >' + nokpenger.format(obj2[0].belop) +
                //         '</td></tr>' +
                //         //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                //         '<td style="text-align:right;">' + nokpenger.format(obj2[0].budsjett) +
                //         '</td></tr>' +
                //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                //         '<td style="text-align:right;">' + nokpenger.format(obj2[0].budsjett_hittil) +
                //         '</td></tr>' +
                //         '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                //         '<td style="text-align:right;">' + nokpenger.format(obj2[0].hittil) +
                //         '</td></tr>' +
                //         '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                //         '<td style="text-align:right;">' + nokpenger.format((obj2[0].budsjett_hittil) - (obj2[0].hittil)) + '</td></tr></table>';
                // else
                //     gg = gg + '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                //         'id="oo" value="' + obj2[0].Ktonr + '"  onclick="hent_kkto(' + obj2[0].Ktonr + ')"></td>' +
                //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                //         'id="kk" value="' + obj2[0].Navn + '" onclick="hent_kkto(' + obj2[0].Ktonr + ')" ></td></tr>';


            }
            gg = gg + '</table>';





            // sjekker innholdet for debet-kollonnen. Dersom artlisten vises, skiftes den ut. Dersom debetliste vises, droppes debet
            if (document.getElementById("db").innerHTML.includes("Kunde")) {
                console.log('fant Kunde');
                document.getElementById("db").innerHTML = '<table width="320"></table>';
            }
            //    document.getElementById("kr").innerHTML = 'GGGGGGGGGGGGGG';//gg;
            document.getElementById("kr").innerHTML = gg;
            if (event.key == 'Enter')
                document.getElementById(id_belop).focus();
        }
    })
}

function hent_kto(arg) {

    console.log('start hent_kto');

    var dato = document.getElementById(2).value;
    dato = split_dato(dato) //           dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    // const date = new Date(dato);
    // const year = date.getFullYear();
    // const month = date.getMonth() + 1;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    console.log('dato: ', dato);
    kto = arg;
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.ktoinfo",
        data: ({
            kto: kto,
            // per: month,
            // ar: year
            dato: dato
        }),
        cache: false,
        success: function (tekst) {
            console.log('retur: |', tekst, '!');
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Tekst</th><th style="text-align:left; width:150px; ">Info</th></tr><tr>';
            if (tekst) {
                obj2 = JSON.parse(tekst);
                if (isJsonArray(tekst)) {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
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

                    if (obj2.belop)
                        gg = gg +
                            '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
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
                    else
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';

                }
                gg = gg + '</table>';
                document.getElementById("db").innerHTML = gg;
                //       document.getElementById("kr").innerHTML = gg;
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

function hent_kkto(kto) {  //henter info om valgt debet-kto
    //   var art = document.getElementById(1).value;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });

    console.log('hent_kkto ', kto,);
    var dato = split_dato(document.getElementById(2).value);
    console.log('datoA: ', dato, dato.ar, dato.mnd);

    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.ktoinfo",
        data: ({
            kto: kto,
            dato: dato
            // per: dato.mnd,
            // ar: dato.ar
        }),
        cache: false,
        success: function (tekst) {
            console.log(tekst);
            obj2 = JSON.parse(tekst);
            if (obj2.length > 1) {
                //    if (isJsonArray(tekst)) {
                gg = gg +
                    '<tr> <td >FFFFFFFFF<input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                    ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                    'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
            } else {

                //   console.log('tekst', tekst);
                obj2 = JSON.parse(tekst);
                let disp = obj2.belop - obj2.budsjett;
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

                var gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
                //  onkeydown = "hent_kto(id)"

                if (obj2.belop)
                    gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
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
                else
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
                console.log('KKTO RET: ', gg);
            }
            gg = gg + '</table>';

            //   console.log(gg);
            document.getElementById("kr").innerHTML = gg;
            console.log('kreditkto: ', document.getElementById(id_kredit).value);
            document.getElementById(id_kredit).value = obj2.Ktonr;
        }
    })

    document.getElementById(id_belop).focus();
}

function hent_kktoA(kto) {  //henter info om valgt debet-kto
    //   var art = document.getElementById(1).value;
    let nokpenger = new Intl.NumberFormat('no-NB', {
        style: 'currency',
        currency: 'NOK',
    });
    //  let kto = document.getElementById(id_kredit).value;
    console.log('hent_kkto ', kto,);
    // var dato = document.getElementById(2).value;
    var dato = split_dato(document.getElementById(2).value);

    // let date = 0;
    // let year = 0;
    // let month = 0;

    // if ((dato > '') && (dato != '..')) {
    //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    //     date = new Date(dato);
    //     year = date.getFullYear();
    //     month = date.getMonth() + 1;
    // }
    // day = dato.substring(0, 2);
    // month = dato.substring(3, 5);
    // year = dato.substring(6.9);

    // const date = 0;
    // const year = 0;
    // const month = 0;

    // if ((dato > '') && (dato != '..')) {
    //     if (dato[2] == ".")
    //         dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
    //         const  date2 = new Date(dato); // YYYY-MM-DD format
    //     const year2 = date2.getFullYear(); // Get the year
    //     const month2 = date2.getMonth() + 1; // Get the month (0-based, so add 1)
    //     const day2 = date2.getDate(); // Get the day
    // }

    // year=year2;
    // month=month2;

    console.log('datoA: ', dato, year, month);
    // console.log('hent_kto: ' + arg);
    //  kto = arg;
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.ktoinfo",
        data: ({
            kto: kto,
            dato: dato
            // per: month,
            // ar: year
        }),
        cache: false,
        success: function (tekst) {
            console.log("tekst: ", tekst);
            obj2 = JSON.parse(tekst);
            if (obj2.length > 1) {
                //    if (isJsonArray(tekst)) {
                gg = gg +
                    '<tr> <td >FFFFFFFFF<input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                    ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                    'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
            } else {

                //   console.log('tekst', tekst);
                obj2 = JSON.parse(tekst);
                let disp = obj2.belop - obj2.budsjett;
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

                var gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
                //  onkeydown = "hent_kto(id)"

                if (obj2.belop)
                    gg = gg + '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>' +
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
                else
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';
                console.log('KKTO RET: ', gg);
            }
            gg = gg + '</table>';

            //   console.log(gg);
            document.getElementById("kr").innerHTML = gg;
            console.log('kreditkto: ', document.getElementById(id_kredit).value);
            document.getElementById(id_kredit).value = obj2.Ktonr;
        }
    })

    document.getElementById(id_belop).focus();
}




