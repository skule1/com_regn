//alert('test');

function valg(kto) {
    var checkbox = document.getElementById("kto_" + kto);
    checkbox.checked = !checkbox.checked;
    console.log('kto ', +kto);
}



function submitForm(v) {
    if (v == 2) window.location.href = "?hent=false";
    console.log("Button clicked: " + v);

    document.getElementById('myForm').submit();

}

function ch(i) {
    let debet = document.getElementById(i + "_debet").value;
    console.log("ch ", debet);
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=bilagsart.endre",
        data: ({
            debet: debet
        }),
        cache: false,
        success: function (tekst) {
            //                  console.log('updatefield tekst: ' + tekst);
            //   location.reload();
        }
    })
    document.getElementById("myForm").submit();
}


function endre(i) {
    //  alert('slett  '+i+'?');
    console.log('endre', i);
    // const id = document.getElementById("i").value;
    // console.log('id', id);
    const beskrivelse = document.getElementById(i + "_beskrivelse").value;
    const dato = document.getElementById(i + "_dato").value;
    // const debet = document.getElementById(i + "_debet").value;
    const debet = document.getElementById(i + "_debet").value;
    const kredit = document.getElementById(i + "_kredit").value;
    let belop = document.getElementById(i + "_belop").value;
    belop = belop.replace(",", ".");
    const tekst = document.getElementById(i + "_tekst").value;
    jQuery.ajax({
        method: "POST",
        url: "index.php?option=com_regn&task=bilagsart.endre",
        data: ({
            id: i,
            beskrivelse: beskrivelse,
            dato: dato,
            debet: debet,
            kredit: kredit,
            belop: belop,
            tekst: tekst
        }),
        cache: false,
        error: function (error) {
            reject(error);
        },
        success: function (tekst) {
            console.log("retur: ", tekst);
            //          location.reload();
        }
    })
}

function endre_ar() {
    let ar = document.getElementById("id_valg_ar").value;
    console.log("f_valg_periode ", ar);
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=hist.ar",
        data: ({
            ar: ar
        }),
        cache: false,
        success: function (tekst) {
            //                  console.log('updatefield tekst: ' + tekst);
            //   location.reload();
        }
    })
    document.getElementById("myForm").submit();
}

function f_valg_ar() {
    let ar = document.getElementById("id_valg_ar").value;
    console.log("f_valg_ar", ar);
    //  window.location.reload(true);
    document.getElementById("myForm").submit();
}

function f_valg_periode() {
    let periode = document.getElementById("id_periode").value;
    console.log("f_valg_periode ", periode);
    jQuery.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=hist.periode",
        data: ({
            periode: periode
        }),
        cache: false,
        success: function (tekst) {
            //                  console.log('updatefield tekst: ' + tekst);
            //   location.reload();
        }
    })
    document.getElementById("myForm").submit();
}


