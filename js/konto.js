//alert('konto.js er lastet inn');



async function utfor(ar) {
  const faktor = document.getElementById("utfor1").value;
  console.log("utfor");
  await jQuery.ajax({
    type: "POST",
    url: "index.php?option=com_regn&task=konto.oppdater_budsjett",
    data: ({
      faktor: faktor,
      ar: ar
    }),
    cache: false,
    success: function (tekst) {
      document.getElementById("kontotype").value = ny;
      document.getElementById("ny2").hidden = true;
      const url = "index.php?option=com_regn&view=konto&regnar=" + ar;
      console.log('url ', url);
      console.log("regnar1", ar);
      window.location.href = url;

    },



  })

  // const utfor = document.getElementById("funkvalg1").value;
  // console.log("utfor", utfor);
}



function funkgruppe1() {
  const gruppe = document.getElementById("funkgruppe").value;
  const url = "index.php?option=com_regn&view=konto&funk=budsjett&gruppe=" + gruppe;
  console.log('url ', url);
  console.log("funkgruppe", gruppe);
  window.location.href = url;
}

function rapportvalg1() {
  const rap = document.getElementById("rapportvalg").value;
  console.log("rapportvalg", rap);
  const url = "index.php?option=com_regn&view=konto&funk=konto&rap=" + rap;
  window.location.href = url;
}


function funkvariabel() {
  const fvar = document.getElementById("funkvar").value;
  const url = "index.php?option=com_regn&view=konto&funk=budsjett&variabel=" + fvar;
  console.log('url ', funkvariabel);
  console.log("funkgruppe", fvar);
  window.location.href = url;
}

function funkvalg() {

  const variabel = document.getElementById("funkbudsj").value;
  console.log("funkvalg", variabel);
  if (variabel == 'fjorar') {
    document.getElementById("utfor1").hidden = false;
    document.getElementById("utfor2").hidden = false;
  }
  else if (variabel == 'fordel') {
    document.getElementById("utfor1").hidden = true;
    document.getElementById("utfor2").hidden = true;
    document.querySelectorAll("button[id^='bt']")
      .forEach(button => {
        button.hidden = false;

      });


  }

}

function regnar1(ny) {

  const ar = document.getElementById("regnar").value;
  const url = "index.php?option=com_regn&view=konto&regnar=" + ar;
  console.log('url ', url);
  console.log("regnar1", ar);
  window.location.href = url;


}


async function redfelt(kto, periode, ar) {
  console.log("redfelt", kto, periode, ar, kto + String(periode));
  const felt = document.getElementById(kto + String(periode)).value;
  console.log("redfelt", felt);
  await jQuery.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=konto.oppdater_budsjettfelt",
    data: ({
      ar: ar,
      kto: kto,
      periode: periode,
      felt: felt
    }),
    cache: false,
    success: function (tekst) {
    }
  })
}


async function fordel1(kto, ar) {
  console.log("fordel", kto, "bt" + kto, "sum" + kto);
  let sum = document.getElementById("sum" + kto).value;
  await jQuery.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=konto.oppdater_ktobudsjettfelt",
    data: ({
      kto: kto,
      sum: sum,
      ar: ar
    }),
    cache: false,
    success: function (tekst) {
    }
  })

  // for (let i = 1; i < 13; i++) {
  //   document.getElementById(kto+String(i)).value = sum / 12;
  // }
}

function oppdatering() {

  var kto = document.getElementById('kto').value;
  var ar = document.getElementById('ar').value;
  var periode = document.getElementById('periode').value;
  var sort = document.getElementById('sort').value;
  var retn = document.getElementById('retn').value;

  console.log("oppdatering", kto, ar, periode, sort, retn)

  var params = new URLSearchParams({
    kto: kto,
    ar: ar,
    periode: periode,
    sort: sort,
    retn: retn
  });
  console.log(params.toString());
  window.location.search = params.toString();
}