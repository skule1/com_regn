

//alert('konto.js er lastet inn');



async function utfor(ar) {
  const faktor = document.getElementById("utfor1").value;

  await jQuery.ajax({
    type: "POST",

    url: "/index.php?option=com_regn&task=konto.oppdater_budsjett",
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

  const utfor = document.getElementById("funkvalg1").value;
  console.log("utfor", utfor);
}



function funkgruppe1() {
  const gruppe = document.getElementById("funkgruppe").value;
  const url = "index.php?option=com_regn&view=konto&gruppe=" + gruppe;
  console.log('url ', url);
  console.log("funkgruppe", gruppe);
  window.location.href = url;
}


function funkvariabel() {
  const fvar = document.getElementById("funkvar").value;
  const url = "index.php?option=com_regn&view=konto&variabel=" + fvar;
  console.log('url ', funkvariabel);
  console.log("funkgruppe", fvar);
  window.location.href = url;
}

function funkvalg() {
  console.log("funkvalg");
  document.getElementById("utfor1").hidden = false;
  document.getElementById("utfor2").hidden = false;

}

function regnar1(ny) {

  const ar = document.getElementById("regnar").value;
  const url = "index.php?option=com_regn&view=konto&regnar=" + ar;
  console.log('url ', url);
  console.log("regnar1", ar);
  window.location.href = url;


}


async function redfelt(kto,periode,ar) {
  console.log("redfelt", kto,periode,ar,kto+String(periode));
  const felt = document.getElementById(kto+String(periode)).value;
  console.log("redfelt", felt);
  await jQuery.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=konto.oppdater_budsjettfelt",
    data: ({
      ar:ar,
      kto: kto,
      periode:periode,
      felt: felt
    }),
    cache: false,
    success: function (tekst) {
    }
  })
}
