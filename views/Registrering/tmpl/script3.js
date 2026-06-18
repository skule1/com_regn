document.writeln("script3 funnet");
document.writeln("testwrite<br>");
document.writeln("testwrite<br>");
document.writeln("testwrite<br>");
//alert("test");

function list_art1(){
    console.log("list_art1");

}

function list_art(i){
    console.log("list_art");

}

function finn_kto(i) {
    console.log("finn_kto");

}




function list_art1a(i) {
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;
    console.log('list_art1 art: |' + art + '| ref: |' + ref + '|');

    // console.log('kr: ');
    //      console.log(document.getElementById("kr").innerHTML); //.substring(0,15);
    jQuery.ajax({
        // type: "POST",
        // url: "/components/com_regn/views/Registrering/tmpl/update.php",
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.listart",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        cache: false,
        success: function (tekst) {
            //      console.log(tekst);
            obj2 = JSON.parse(tekst);
            //   console.log('obj2: ', obj2);
            // console.log(obj2);
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" >Kunde</th><th width="600">Navn</th></tr><tr>';
            //      onkeydown = "hent_kto(id)"
            for (let i = 0; i < obj2.length; i++) {
                //               for (let i = 1; i < 5; i++) {
                gg = gg +
                    '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" id="' +
                    i + 'oo" value="' + obj2[i].id + '"  onclick="hent_art(' + obj2[i].id +
                    ')">' +
                    ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                    i + 'kk" value="' + obj2[i].beskrivelse + '" onclick="hent_art(' + obj2[
                        i].id +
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
            /*          // document.getElementById("333").innerHTML = gg;*/
            document.getElementById("db").innerHTML = gg;
            document.getElementById("kr").innerHTML = '';
        }
    })
}

async function list_arta(i) {
    var b = document.getElementById('1').value;
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;

    console.log("list_art |" + b + "| event key:|" + event.key + "| art|" + art + "| ref:|" + ref + "|");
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
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "listart",
            }),
            cache: false,
            success: function (tekst) {
                //                    console.log(tekst);
                obj2 = JSON.parse(tekst);
                // console.log(obj2);
                // console.log(obj2);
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
