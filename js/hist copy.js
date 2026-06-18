alert('test');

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


