// list_art1();

alert("registrering.js er lastet");

// function list_art1(){
//     alert("list_art");
// }
//alert("registrering.js er lastet");
function clk() {
    document.getElementById(id_dato).value = '';
    datokonv4(1);
}



function finn_kto() {
    alert("list_art");
}


async function finn_kto4(i) { //i=0: onclick, i=1: onchange

    let gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0">' +
        '<tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';

    if (event.key == "Enter") {
        // if (i==1) {
        if (document.getElementById(id_kredit).value == '')
            finn_kkto(1);
        document.getElementById(id_kredit).focus();
        return;
        //  }
    }
    var kto = document.getElementById(3).value;
    var dato = document.getElementById(2).value;

    console.log("finn_kto " + i, event.key, kto, dato);

    let sistepost = "<? php echo $sistepost ?>";
    console.log('sistepost', sistepost);
    console.log('sistepost dato', sistepost["Dato"]);

    var d = '0';
    var month = '0';
    var year = '0';
    var day = '0';

    // if (dato > '') {
    //     d = new Date();
    //     console.log(d,dato);
    //     d=dato;
    //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    day = dato.substring(0, 2);
    month = dato.substring(3, 5);
    year = dato.substring(6.9);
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
    console.log('konv dato:|', dato, '|', year, '|', month, '|', day, '|');

    // dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    // const date = new Date(dato);
    // const year = date.getFullYear();
    // const month = date.getMonth() + 1;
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
        kto = sistepost['debet'];
        document.getElementById(3).value = kto;
        console.log('kto: |', kto, '|siste post: ', sistepost);
    }

    console.log('dato: ', dato, year, month);
    if (i == 0) {
        document.getElementById(3).value = '';
        kto = '';
    }
    // if (kto === undefined)
    //     kto = '';
    // if (event.key === undefined)
    //     event.key = '';

    console.log('kto: ', kto, event.key);
    //    if (event.key == 'Enter')
    {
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
                //        console.log('tekst', tekst);
                let obj2 = JSON.parse(tekst);
                console.log(obj2);
                console.log('array: ', Array.isArray(obj2));
                //    console.log('finn_kto retur: |', tekst, '|');

                if (tekst) {
                    //        console.log("pass");
                    let obj2 = JSON.parse(tekst);

                    console.log('finn_kto obj2: ', obj2);
                    if (obj2)
                        count = Object.keys(obj2).length
                    else
                        console.log('obj2 tom');


                    //     obj2 = JSON.parse(tekst);
                    // console.log('finn_kto objA: ', obj2);
                    // if (isJsonArray(tekst)) {
                    //     console.log('finn_kto objB: ', obj2.length);
                    //     for (let i = 0; i < obj2.length; i++) {
                    //         gg = gg +
                    //             '<tr> <td style="text-align:right; border-width:0px; " >  <input type="text" style="text-align:right; border-width:0px;" ' +
                    //             'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                    //             ' <td style="text-align:left; border-width:0px; " ><input type="text"  style="text-align:left; border-width:0px;" ' +
                    //             'id="' + i + 'kk" value="' + $obj[i].Navn + '" onclick="hent_kto(' + $obj[i].Ktonr + ')" ></td></tr>';
                    //     }
                    // } else {
                    //     console.log('finn_kto objC: ', obj2.brukt_periode);
                    //    // const obj2 = JSON.parse(tekst);
                    //     if (obj2.brukt_periode)
                    //         gg = gg +
                    //             '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                    //             'id="oo" value="' + obj2.konto + '"  onclick="hent_kto(' + obj2.konto + ')"></td>' +
                    //             ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                    //             'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.konto + ')" ></td></tr>' +
                    //             '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                    //             '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                    //             '</td></tr>' +
                    //             //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                    //             '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                    //             '<td  style="text-align:right;" >' + nokpenger.format(obj2.budsjett_periode) + '</td></tr>';

                    //     gg = gg + '</table>';
                    //     console.log(gg);
                    //     document.getElementById("db").innerHTML = gg;
                    //     //      console.log(gg);
                    // document.getElementById("db").innerHTML = gg;

                    // //                        console.log('retur: |', tekst, '|');







                    let gg =
                        '<table  style=" margin-left: 20px;" border="0"  cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';

                    if (Array.isArray(obj2)) {
                        console.log(gg);
                        if (tekst) {

                            // gg = gg +
                            //     '<tr> <td><input type="text"  style="text-align:right; border-width:1px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            //     'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                            //     ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                            //     'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';

                            console.log(gg);
                            if (!(obj2.budsjett_periode)) {
                                if (isJsonArray(tekst)) {
                                    for (let i = 0; i < obj2.length; i++) {
                                        gg = gg +
                                            '<tr></tr><tr> <td style="text-align:right; border-width:0px; " >  <input type="text" style="text-align:right; border-width:0px;" ' +
                                            'id="' + i + 'oo" value="' + obj2[i].Ktonr +
                                            '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i +
                                            ')"></td>' +
                                            ' <td style="text-align:left; border-width:0px; " ><input type="text"  style="text-align:left; border-width:0px;" ' +
                                            'id="' + i + 'kk" value="' + obj2[i].Navn +
                                            '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';
                                        //   '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                                        //         'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                                        //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                                        //         'id="' + i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';

                                    }
                                }
                            }
                        }
                        document.getElementById("db").innerHTML = gg;
                    } else {
                        let disp = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.disponibelt);

                        const budsjett = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.budsjett_periode);

                        const hittil = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.hittil_brukt);

                        console.log('disp: ', disp);

                        console.log('obj2 single: ', disp, budsjett, hittil);
                        if (obj2.brukt_periode)
                            gg = gg +
                                '<tr> <td><input type="text"  style="text-align:right; border-width:0px;  width:250px; padding: 0px 10px 0px 0px;"' +
                                'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr +
                                ')"></td>' +
                                ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                                'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                                ')" ></td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px; padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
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
                                'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr +
                                ')"></td>' +
                                ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                                'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                                ')" ></td></tr>';
                        gg = gg + '</table>';
                        //       document.getElementById("db").innerHTML = gg;
                        // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                        //     budsjett + '</td></tr>' +
                        //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                        //     hittil + '</td></td>' +
                        //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                        //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                        // }
                        // console.log('gg:', gg);

                        //        document.getElementById("db").innerHTML = gg;
                        // const amount = 1234567.89;
                        // const
                        //     //  formatted = new Intl.NumberFormat('en-US', {
                        //     //     style: 'currency',
                        //     //     currency: 'USD'
                        //     // }).format(amount);
                        //     formatted = new Intl.NumberFormat('nb-NO', {
                        //         style: 'currency',
                        //         currency: 'NOK'
                        //     }).format(amount);
                        // console.log(formatted); // Output: $1,234,567.89



                    }
                    gg = gg + '</table>';
                    //        document.getElementById("db").innerHTML = gg;
                    //      console.log(gg);
                    document.getElementById("db").innerHTML = gg;
                }
            }
        });
    }
}

async function finn_kkto(arg) { //i=0: onclick, i=1: onchange
    if (event.key == 'Enter') {
        document.getElementById(id_belop).focus();
        return;
    }
    console.log('start finn_kkto');
    if (arg == 0)
        document.getElementById(id_kredit).value = '';;
    var kto = document.getElementById(id_kredit).value;
    var dato = document.getElementById(2).value;
    //    dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
    let sistepost = '<? php echo $sistepost ?>';
    console.log('sistepost', sistepost);
    console.log('sistepost dato', sistepost["Dato"]);
    var d = '0';
    var month = '0';
    var year = '0';
    var day = '0';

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


    month = dato.substring(3, 5)
    day = dato.substring(0, 2)
    year = dato.substring(6.9)

    console.log('dato: ', dato, year, month, kto);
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
        kto = sistepost['kredit']
        console.log('kto: |', kto, '|siste post: ', sistepost);
        document.getElementById(4).value = kto;
        console.log('kto: |', kto, '|siste post: ', sistepost);
    }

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

            //   console.log('tekst finn_kkto: |', tekst), '|';
            if (tekst) {
                let obj2 = JSON.parse(tekst);
                let gg =
                    '<table  style=" margin-left: 20px; " border="0"  cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                //        if (isJsonArray(tekst)) {
                if (Array.isArray(obj2)) {
                    for (let i = 0; i < obj2.length; i++) {
                        gg = gg +
                            ' <tr> <td>  <input type="text"  style="width:150px; text-align:right; border-width:0px;" ' +
                            'id="oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto(' + obj2[i]
                                .Ktonr + ',' + i + ')"></td>' +
                            ' <td style="text-align:left; border-width:0px; " ><input type="text"  style=" width:150px; text-align:left; border-width:0px;" ' +
                            'id="kk" value="' + obj2[i].Navn + '" onclick="hent_kkto(' + obj2[i].Ktonr +
                            ')" ></td></tr>';
                    }
                } else {
                    //  let disp = obj2.budsjett - obj2.belop;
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

                    if (obj2.brukt_periode) // sjekke om dato er angitt
                        gg = gg +
                            '<tr> <td><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kkto(' + obj2.ktonr +
                            ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kkto(' + obj2.ktonr +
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
                            '<tr><td style="text-align:right; border-width:0px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                            '</td></tr></table>';
                    else
                        gg = gg +
                            '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kkto(' + obj2.ktonr +
                            ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kkto(' + obj2.ktonr +
                            ')" ></td></tr>';


                }
                gg = gg + '</table>';

                // sjekker innholdet for debet-kollonnen. Dersom artlisten vises, skiftes den ut. Dersom debetliste vises, droppes debet
                if (document.getElementById("db").innerHTML.includes("Kunde")) {
                    console.log('fant Kunde');
                    document.getElementById("db").innerHTML = '<table width="320"></table>';
                }
                document.getElementById("kr").innerHTML = gg;
                if (event.key == 'Enter')
                    document.getElementById(id_belop).focus();
            }
        }
    })
}

async function list_art(i) {
    var b = document.getElementById('1').value;
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;

    //console.log("list_art |" + b + "| event key:|" + event.key + "| art|" + art + "| ref:|" + ref + "|");
    // console.log(document.getElementById("kr").innerHTML.substring(0, 8));
    document.getElementById("kr").innerHTML = '';
    //    var kto = document.getElementById(3).value;
    /*     if (b!=null){*/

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

function sjekk_dato(dato) {
    if (dato == null) return '';
    if (dato == '0000-00-00') return '';
    console.log('datosj: ', dato[4], dato);
    if (dato[4] == '-')
        dato = dato.substr(8, 2) + '.' + dato.substr(5, 2) + '.' + dato.substr(0, 4);
    else
        dato = "Feil";
    console.log('slutt dato: ', dato);
    return dato;
}

function hent_art(art) {
    console.log("hent art " + art);
    //    var art = document.getElementById(1).value;

    // console.log('art: |' + art + '|');
    if (art == '')
        console.log('ingen');
    else {
        // console.log('hent_art fortsett');
        //        return new Promise((resolve, reject) => {
        $.ajax({
            //          jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.hentart",
            //arguments url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                art: art
            }),
            cache: true,
            success: function (tekst) {
                console.log('hentart: ', tekst);
                obj2 = JSON.parse(tekst);
                console.log('obj2: ', obj2);
                // // console.log('hentart id: ' + obj2.id);
                // // console.log('hentart dato: |' + obj2.dato + '| ' + (obj2.dato == null));
                // // console.log('hentart debet: ' + obj2.debet);
                ///    console.log('dato: ', sjekk_dato(obj2.dato));
                document.getElementById(1).value = obj2.id;
                //    document.getElementById(2).value = sjekk_dato(obj2.dato);
                document.getElementById(3).value = obj2.debet;
                document.getElementById(4).value = obj2.kredit;
                document.getElementById(5).value = obj2.belop;
                document.getElementById(6).value = obj2.tekst;

                finn_kto(2);
                finn_kkto(2);
                // hent_kto(obj2.debet, 4);
                // hent_kkto(obj2.kredit, 4);
                // // // document.getElementById(id_dato).focus();
                // //     alert("ferdig  hent_artAA");
                console.log(' ' + obj2.dato);
                console.log(" ferdig: dato:  " + obj2.dato + " debet: " +
                    obj2.debet + " kredit: " + obj2.kredit + " beløp: " + obj2.belop);
                // //      document.getElementById("5").focus();
                //                  if ((obj2.dato == null) || (obj2.dato == '0000-00-00')) document.getElementById(id_dato).focus();
                if (!obj2.dato) {
                    let ddd = document.getElementById(id_belop).value;
                    console.log("belop i feltet:", document.getElementById(id_belop).value);
                    if (!ddd) console.log("fant ikke dato i feltet");
                    document.getElementById(id_dato).focus();
                    return;
                } else if (obj2.debet == null) document.getElementById(id_debet).focus();
                else if (obj2.kredit == null) document.getElementById("4").focus();
                else if (obj2.belop == null) document.getElementById("5").focus();
                else document.getElementById("6").focus();

            }
        })
        //    })
    }
    console.log("hent art  2 " + art);

}

function datokonv4uu(regnskapsar, mode) {
    //    document.getElementById(3).focus;
    alert("datokonv4");
    console.log(' datokonv4', regnskapsar, mode, event.key);
}

function clk() {
    document.getElementById(id_dato).value = '';
    datokonv4(1);
}


function datokonv4(regnskapsar, mode, sistepost1) {
    //    document.getElementById(3).focus;
    //  alert("datokonv4", sistepost1);
    console.log(' datokonv4', sistepost1);
    return;
    let debet = document.getElementById(id_debet).value;
    let kredit = document.getElementById(id_kredit).value;
    let dato = document.getElementById(id_dato).value;
    let belop = document.getElementById(id_belop).value;
    let sistepost = JSON.parse(sistepost1)//                      '<?php echo $sistepost ?>';
    let sistedato = sistepost["Dato"];
    // console.log("sistepost: ", sistepost);
    console.log("sistepost: ", sistedato, "fdag: ", fdag, "fmnd: ", fmnd, "far: ", far);

    let fdag = sistedato.substring(8, 10);
    let fmnd = sistedato.substring(5, 7);
    let far = sistedato.substring(0, 4);
    let tt = vis_debet(debet);
    console.log("retur fra vis_debet: ", tt);
    console.log(" dotokonv4 dato:", dato);
    if (!dato) console.log("fant ikke dato");

    if (((dato == ' ') || (event.key == ' ')) && (dato.length < 1)) {
        //  if (dato == " ") {
        dato = revdato(sistedato);
        //    document.getElementById(id_dato).value = dato;
        console.log("siste", dato);
        //  hent_kto(1);

        if (!debet)
            document.getElementById(id_debet).focus();
        else if (!kredit)
            document.getElementById(id_kredit).focus();
        else if (!belop)
            document.getElementById(id_belop).focus();
        else
            document.getElementById(id_tekst).focus();
        // return;
        document.getElementById(id_dato).value = dato;
    }




    // hva skiller feltene, komma eller punktum?


    console.log('debet:', debet, ' kredit:', kredit, ' dato:', dato, ' belop:', belop, "mode: ", mode, "keypressed: ",
        event.key);


    //        console.log("fdag: ", fdag, " fmnd: ", fmnd, " far: ", far);

    if (event.key == "Enter") {
        if (!dato) return;
        let sh = "";
        if (dato.indexOf(",") > 0)
            sh = ",";
        else if (dato.indexOf(".") > 0)
            sh = ".";

        let p = 0;
        let r = 0;
        let s = 0;
        let d = "";
        let m = "";
        let ar = "";
        console.log("fdag: ", fdag, " fmnd: ", fmnd, " far: ", far);
        console.log("enter", dato);
        let dato1 = '';
        if (dato.length <= 2) {
            d = dato;
            if (parseInt(d) < 10) d = "0" + d;
            m = fmnd;
            dato = d + '.' + m + '.' + far;
        } else if (dato.length == 3) {
            console.log("dato if 3", dato)
            p = dato.indexOf(sh);
            d = dato.substring(0, p);
            m = dato.substring(p + 1);
            if ((parseInt(d) < 10) && (d.length == 1)) d = "0" + d;
            if ((parseInt(m) < 10) && (m.length == 1)) m = "0" + m;
            dato1 = d + '.' + m + "." + far;
            console.log("size 3", d, m, dato1);
        } else if (dato.length >= 4) {
            p = dato.indexOf(sh);
            r = dato.indexOf(sh, p + 1);
            if (r != -1) s = dato.indexOf(sh, r + 1);
            else s = -1;
            d = dato.substring(0, p);
            if (r > 0) {
                m = dato.substring(p + 1, r);
                ar = dato.substring(r + 1);
            } else m = dato.substring(p + 1);
            if (s > 0) m = dato.substring(r + 1, r);
            //    else m = dato.substring(p + 1);
        }

        const mndr = new Set(["1", "3", "5", "7", "8", "10", "12"]);
        if (mndr.has(m))
            console.log("inside", m);
        if (!mndr.has(m))
            console.log("outside", m);


        if ((parseInt(m) == 2) && (d > 27)) {
            alert("feil dag i dato.\n Dag må være mindre enn 27 i februar\n Skriv i dato på nytt")
            document.getElementById("id_dato").focus();
        } else if ((mndr.has(m)) && (d > 31)) {
            alert("feil dag i dato.\n Dag må være mindre enn 31\n Skriv i dato på nytt")
            document.getElementById("id_dato").focus();
        } else if ((!mndr.has(m)) && (d > 30)) {
            alert("feil dag i dato.\n Dag må være mindre enn 30\n Skriv i dato på nytt")
            document.getElementById("id_dato").focus();
        };

        if ((parseInt(d) < 10) && (d.length == 1)) d = "0" + d;
        if ((parseInt(m) < 10) && (m.length == 1)) m = "0" + m;

        // if (parseInt(d) < 10) d = "0" + d;
        // if (parseInt(m) < 10) m = "0" + m;
        let sluttar = parseInt(far) + 10;
        if ((parseInt(ar) < 1990) || (parseInt(ar) > sluttar)) {
            alert("år   " + ar + "   ugyldig.\n Endre dato.");
            document.getElementById("id_dato").focus();
            return;
        }

        if (ar != "") dato1 = d + '.' + m + "." + ar;
        else
            dato1 = d + '.' + m + "." + far;


        // else if (dato.length == 5) {
        //     let count = 0;   // antall komma
        //     for (let c of dato) {
        //         if (c === ',') count++;
        //     }
        //     p = str.indexOf(","); // første kommam, beregner dag
        //     d = dato.substring(0, p - 1);
        //     if (d < 10) d = "0" + d;

        //     p = str.indexOf(",", p + 1); // neste komma
        //     m = dato.substring(p + 1);
        //     if (m < 10) m = "0" + m;
        //     dato1finn_kkto = d + '.' + "0" + m + "." + far;
        //     console.log("size 5", d, m, dato1);

        // }
        dato = dato1;

        document.getElementById(id_dato).value = dato;
    }
    console.log('debet', debet, 'id-debet', document.getElementById(id_debet).value);
    if (mode == 1)
    // if (event.key == 'Enter') {
    //     if (!document.getElementById(id_debet).value)
    //         document.getElementById(id_debet).focus();
    //     else if (!document.getElementById(id_kredit).value)
    //         document.getElementById(id_kredit).focus();
    //     else if (!document.getElementById(id_belop).value)
    //         document.getElementById(id_belop).focus();
    //     else (!document.getElementById(id_belop).value)
    //     document.getElementById(id_tekst).focus();
    //     return;
    // }
    // if (event.key == 'Enter') 
    {

        hent_kto(debet);
        hent_kkto(kredit);
        if (!debet)
            document.getElementById(id_debet).focus();
        else if (!kredit)
            document.getElementById(id_kredit).focus();
        else if (!belop)
            document.getElementById(id_belop).focus();
        else
            document.getElementById(id_tekst).focus();
        return;
    }
    // hvis tom datofelt og enter key, hent forrige dato og gåttil neste felt
    if ((!dato) && (event.key == 'Enter')) {
        // hent_kto(1);

        console.log("dato finnes ikke");
        console.log("forrige post:", vis_dato(sistedato));
        document.getElementById(id_dato).value = vis_dato(sistedato);
        if (!document.getElementById(id_debet).value)
            document.getElementById(id_debet).focus();
        else if (!document.getElementById(id_kredit).value)
            document.getElementById(id_kredit).focus();
        else if (!document.getElementById(id_belop).value)
            document.getElementById(id_belop).focus();
        return;
    }
}
