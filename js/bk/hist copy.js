alert("hist");

const b1 = document.getElementById("b1").value;
const b2 = document.getElementById("b2").value;
const b3 = document.getElementById("b3").value;
const b4 = document.getElementById("b4").value;
//console.log('bnt', bnt);
if (bnt == 0) {
    b1.disabled = true;
    b2.disabled = true;
}
else if ((bnt == -1) || (bnt == maxbnt)) {
    b4.disabled = true;
    b3.disabled = true;
}
else {
    b1.disabled = false;
    b2.disabled = false;
    b4.disabled = false;
    b3.disabled = false;
}

if (histantall < histcount) {
    document.getElementById("b1").style.display = "none";;
    document.getElementById("b2").style.display = "none";;
    document.getElementById("b3").style.display = "none";;
    document.getElementById("b4").style.display = "none";;

}


async function changepost(ref) {
    let debet = document.getElementById(ref + "debet").value;
    let kredit = document.getElementById(ref + "kredit").value;
    let date = document.getElementById(ref + "date").value;
    let belop = document.getElementById(ref + "belop").value;
    let bilagsart = document.getElementById(ref + "bilagsart").value;
    console.log("changepost ", ref, debet, kredit, date, bilagsart);

    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=hist.histoppdat",
        data: ({
            ref: ref,
            debet: debet,
            kredit: kredit,
            date: date,
            belop: belop,
            bilagsart: bilagsart
        }),
        cache: false,
        success: function (tekst) {
            //                  console.log('updatefield tekst: ' + tekst);
            //   location.reload();
        }
    })
    document.getElementById("myForm").submit();
}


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

async function f_valg_periode() {
    let periode = document.getElementById("id_periode").value;
    console.log("f_valg_periode ", periode);
    await $.ajax({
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

function btn(m) {
    let ar = document.getElementById("bnt10").value;
    const b1 = document.getElementById("b1");
    const b2 = document.getElementById("b2");
    const b3 = document.getElementById("b3");
    const b4 = document.getElementById("b4");
    // b1.style.display = "none";
    // b1.style.visibility = "hidden";
    if (m == 1) {
        ar = 0
        // b1.style.display = "none";
        b1.disabled = true;
        b2.disabled = true;
    }
    else if (m == 2)
        ar--;
    else if (m == 3)
        ar++;
    else if (m == 4) {
        ar = -1;
        b3.disabled = true;
        b4.disabled = true;

    }

    document.getElementById("bnt10").value = ar;
    console.log("btn", m, ar);
    // };

    // ar.submit();
    document.getElementById('myForm').submit();

}

function bntch() {
    let ar = document.getElementById("bnt10").value;
    document.getElementById("bnt10").value = ar;
    document.getElementById('myForm').submit();
}

function submitForm() {
    document.getElementById('ttt').submit();
}

async function f_sort() {

    const id_valg_ar = document.getElementById('id_valg_ar').value;
    const id_periode = document.getElementById('id_periode').value;
    const sort = document.getElementById('sort').value;
    const desc = document.getElementById('desc').value;
    const count = document.getElementById('count').value;
    const filter = document.getElementById('filter').value;
    // const bount = document.getElementById('bount1').value;
    const dato = document.getElementById('dato').value;
    // const saldo = document.getElementById('saldo').value;

    console.log("f_sort ", sort);
    await $.ajax({
        type: "POST",
        url: "index.php?option=com_regn&task=hist.sort",
        data: ({
            sort: sort,
            id_valg_ar: id_valg_ar,
            id_periode: id_periode,
            desc: desc,
            // count: count,
            filter: filter,
            // bount: bount,
            dato: dato
            // saldo: saldo
        }),
        cache: false,
        success: function (tekst) {
            console.log('sort tekst: ' + tekst);
            document.getElementById("myForm").submit();
        }
    })

}

function toggleDropdown1() {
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





function toggleDropdown() {
    const dropdown = document.getElementById("checkboxes");
    console.log("toggleDropdown", dropdown);
    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
    console.log(dropdown.style.display)
    if (dropdown.style.display === "none") {
        document.getElementById("myForm").submit();
    }
}