//alert("registrering.js loaded ");

// butt("r");

function butt(event) {
    alert("butt1", event.key);
    console.log("butt", event.key);
    //   document.getElementById("butt").style.display = "flex";
    document.getElementById("butt").style.display = "none";
}

function butt1(event) {
    alert("butt");
    console.log("butt", event.key);
    //   document.getElementById("butt").style.display = "flex";
    document.getElementById("butt").style.display = "flex";
}



console.log(sistepost);
const cons = true;
const cons1 = true;
// const id_art = 1;
// const id_dato = 2;
// const id_debet = 3;
// const id_kredit = 4;
// const id_belop = 5;
// const id_tekst = 6;






function f_hent_siste_trans1(diff) {
    //     console.log("f_hent_siste_trans1 " + diff);
    jQuery.ajax({
        type: "POST",
        url: "/components/com_regn/views/Registrering/tmpl/update.php",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        data: ({
            mode: "sistetrans"
        }),
        cache: false,
        success: function (tekst) {
            //     console.log(tekst);
            let obj4 = JSON.parse(tekst);
            // console.log(tekst);
            // console.log(obj4[0]);
            // console.log(obj4[0].debet);
            document.getElementById("2").value = obj4[0].Dato;
            //document.getElementById("3").value=obj4[0].debet;
            if (diff > 0) {
                //   document.getElementById("4").value = obj4[0].kredit;
                document.getElementById("5").value = diff;
                document.getElementById("4").focus();
            } else {
                //      document.getElementById("4").value = obj4[0].kredit;
                document.getElementById("5").value = -diff;
                document.getElementById("3").focus();

            }
            document.getElementById("6").value = obj4[0].tekst;
        }
    })
}


var slettknapp_id = 0;
//     list_art1(0);

//var WshShell = new ActiveXObject("WScript.Shell");
//var value = WshShell.RegRead("HKEY_CURRENT_USER\\SOFTWARE\\Skule Sormo\\regnIV\\regnskapsar");
//alert("regnskapsar " + value);
//alert(1);
list_art1(1);
// alert(2);
document.getElementById(1).focus();
//  alert(3);
//console.log("start list_art");

//f_hent_siste_trans();
//  document.getElementById("p1").innerHTML = "New text!";

//    const element = document.getElementById("jsonobj");
//  element.innerHTML = "The New JavaScript Heading";



async function list_art1(i) {
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;
    if (cons) console.log('list_art1 art: |' + art + '| ref: |' + ref + '|');

    // console.log('kr: ');
    //      console.log(document.getElementById("kr").innerHTML); //.substring(0,15);
    await jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=registrering.f_listart",
        //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        data: ({
            mode: "listart",
        }),
        cache: false,
        success: function (tekst) {
            //       console.log(tekst);
            //     let obj1='';
            // // console.log(tekst);                    
            obj2 = JSON.parse(tekst);
            if (cons) console.log('obj2: ', obj2);
            // console.log(obj2[1].id);
            // //   console.log('obj2: ', obj2);
            // // console.log(objlist);
            let gg =
                '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" >Kunde</th><th width="600">Navn</th></tr><tr>';
            //      onkeydown = "hent_kto(id)"
            //     objlist.forEach((item, obj1) => {
            //      console.log('item',obj2.debet);

            for (let i = 0; i < obj2.length; i++) {
                //         for (let i = 1; i < 5; i++) {
                // console.log(i,obj2[i].id,obj2[i].beskrivelse);
                gg = gg +
                    '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" id="' +
                    i + 'oo" value="' + obj2[i].id + '"  onclick="hent_art(' + obj2[i].id +
                    ')">' +
                    ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                    i + 'kk" value="' + obj2[i].beskrivelse + '" onclick="hent_art(' + obj2[i].id + ')" ></td></tr>';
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
                //  }
            }
            gg = gg + '</table>';
            /*          // document.getElementById("333").innerHTML = gg;*/
            document.getElementById("db").innerHTML = gg;
            document.getElementById("kr").innerHTML = '';


        }
    })
}

async function list_art1AA(event, i) {
    let eventkey = event.key;
    var art = document.getElementById(1).value;
    var ref = document.getElementById("ref").value;


    if (cons) console.log('list_art1 art: |', art, '| ref: |', ref, '|', eventkey);
    let rr;
}


async function dd() {
    console.log(document.getElementById("kr").innerHTML, eventkey); //.substring(0,15);
    if (eventkey == 'Enter')
        await jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.f_listart",
            data: ({
                mode: "listart",
            }),
            cache: false,
            success: function (tekst) {
                console.log(tekst);
                //     let obj1='';
                // // console.log(tekst);                    
                obj2 = JSON.parse(tekst);
                if (cons1) console.log('obj2: ', obj2);
                // console.log(obj2[1].id);
                // //   console.log('obj2: ', obj2);
                // // console.log(objlist);
                let gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" >Kunde</th><th width="600">Navn</th></tr><tr>';
                //      onkeydown = "hent_kto(id)"
                //     objlist.forEach((item, obj1) => {
                //      console.log('item',obj2.debet);

                for (let i = 0; i < obj2.length; i++) {
                    //         for (let i = 1; i < 5; i++) {
                    // console.log(i,obj2[i].id,obj2[i].beskrivelse);
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" id="' +
                        i + 'oo" value="' + obj2[i].id + '"  onclick="hent_art(' + obj2[i].id +
                        ')">' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                        i + 'kk" value="' + obj2[i].beskrivelse + '" onclick="hent_art(' + obj2[i].id + ')" ></td></tr>';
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
                    //  }
                }
                gg = gg + '</table>';
                /*          // document.getElementById("333").innerHTML = gg;*/
                document.getElementById("db").innerHTML = gg;
                document.getElementById("kr").innerHTML = '';


            }
        })
}


// function hent_art(id) {
//     // console.log('hent_art id: ', id);
//     document.getElementById(1).value = id;
//     document.getElementById(1).focus();
//     list_art1(0);
// }

const wrapper = document.getElementById('tableWrapper');
wrapper.scrollTop = wrapper.scrollHeight; // jump to the bottom

function toggleDropdown1() {
    if (cons) console.log("toggleDropdown");
    document.getElementById("dropdownList").classList.toggle("show");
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

// Close when clicking outside
window.onclick = function (event) {
    if (!event.target.closest(".dropdown")) {
        document.getElementById("myDropdown").style.display = "none";
    }
};
