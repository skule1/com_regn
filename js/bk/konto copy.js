

alert('konto.js er lastet inn');

function altemp(template) {
  console.log('altemp ' + template);
  const url = "index.php?option=com_regn&view=konto&layout=default_" + template + " &ktonr=" + document.getElementById("kto").value;
  console.log('url ', url);
  window.location.href = url;
}

// function ktoselect3() {
//   const selectedKto = document.getElementById("kto").value;
//   console.log('Selected Kto: ' + selectedKto);
//   // Lag en URL for å sende den valgte Ktonr til serveren
//   const url = "index.php?option=com_regn&view=konto&layout=default_bevegelser&ktonr=" + selectedKto;
//   console.log('URL for redirection: ' + url);
//   // Omdiriger til den nye URL-en
//   window.location.href = url;
// }

// function arselect1() {
//   const arselect = document.getElementById("arselect").value;
//   // alert('Selected Ar: ' + arselect);
//   console.log('Selected Ar: ' + arselect);
//   // Lag en URL for å sende den valgte Ktonr til serveren
//   const url = "index.php?option=com_regn&view=konto&layout=default&arselect=" + document.getElementById("arselect").value + "&regnskapsar=" + arselect;
//   console.log('URL for redirection: ' + url);
//   // Omdiriger til den nye URL-en
//   window.location.href = url;
// }
function funkvalg() {
  console.log("funkvalg");
  document.getElementById("utfor").hidden = false;

}
async function utfor() {

  await jQuery.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=konto.oppdater_saldo",
    cache: false,
    success: function (tekst) {
      document.getElementById("kontotype").value = ny;
      document.getElementById("ny2").hidden = true;

    },



  })

  const utfor = document.getElementById("funkvalg").value;
  console.log("utfor");
}

async function lny() {
  let ny = document.getElementById("ny2").value;
  console.log("Lagre ny kontotype: ", ny);

  await jQuery.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=konto.lagre",
    data: ({
      kontotype: ny
    }),
    cache: false,
    success: function (tekst) {
      document.getElementById("kontotype").value = ny;
      document.getElementById("ny2").hidden = true;

    },



  })
  //url.searchParams.set("sort", "name");

}

async function lnyA() {
  let ny = document.getElementById("ny2").value;
  console.log("Lagre ny kontotype: ", ny);

  if (ny) {
    await $.ajax({
      //    url: "index.php?option=com_regn&task=konto.lagrenykontotype",
      url: "/index.php?option=com_regn&task=konto.lagre",
      method: "POST",
      data: {
        kontotype: ny
      },
      success: function (response) {
        console.log("Server response:", response);
        // Oppdater kontotyper i dropdown etter lagring
        // location.reload(); // Last inn siden på nytt for å oppdatere dropdown
      },
      error: function (xhr, status, error) {
        console.error("Error saving new kontotype:", error);
      }
    });
  }
}


function arselect2() {
  console.log('arselect2 ');
  const url = new URL(window.location);
  url.searchParams.set("regnskapsar", document.getElementById("ar").value);
  //url.searchParams.set("sort", "name");

  window.history.replaceState({}, "", url);
  window.location.reload();
}


function sok12() {
  var search = document.getElementById("search").value;
  var kategori = document.getElementById("kategori").value;
  console.log("søk1: " + search + ", Kategori: " + kategori); // Log the search parameters for debugging
  jQuery.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=konto.sok",
    data: ({
      sok: search,
      kategori: kategori
    }),
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);

    },



  })
  //url.searchParams.set("sort", "name");

}

function select2() {
  const kto = document.getElementById('kto').value;
  const ar = document.getElementById('ar').value;
  const periode = document.getElementById('periode').value;
  const antall = document.getElementById('antall').value;
  console.log("select2", kto, ar, periode, antall);
  // window.location = `http://localhost/index.php/konto?view=Konto&layout=bevegelser&ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;
  window.location = `http://localhost/index.php/konto?ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;
}


function ktoselect2() {


  const kto = document.getElementById('kto').value;
  const ar = document.getElementById('ar').value;
  const periode = document.getElementById('periode').value;
  const antall = document.getElementById('antall').value;
  console.log("ktoselect2", kto, ar, periode, antall);
  window.location = `http://localhost/index.php/konto?view=Konto&layout=bevegelser&ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;





  // const ktonr = document.getElementById("kto").value;
  // console.log('ktoselect2 ', ktonr);
  // const url = new URL(window.location);
  // url.searchParams.set("ktonr", document.getElementById("kto").value);
  // //url.searchParams.set("sort", "name");

  // window.history.replaceState({}, "", url);
  // window.location.reload();
}

function perselect2() {
  console.log('perselect2 ');
  const url = new URL(window.location);
  url.searchParams.set("periode", document.getElementById("periode").value);

  //url.searchParams.set("sort", "name");
  window.history.replaceState({}, "", url);
  window.location.reload();

}

function antallselect() {
  console.log('antallselect ');
  const url = new URL(window.location);
  url.searchParams.set("antall", document.getElementById("antall").value);

  //url.searchParams.set("sort", "name");
  window.history.replaceState({}, "", url);
  window.location.reload();

}


function sok1() {
  var search = document.getElementById("search").value;
  var kategori = document.getElementById("kategori").value;
  if (kategori === "belop intervall") {
    document.getElementById("til").hidden = false;
    document.getElementById("til1").hidden = false;
    document.getElementById("fra").hidden = false;
    document.getElementById("fra1").hidden = false;
    document.getElementById("kategori").value = "belop intervall";
  }
  // else {
  //   document.getElementById("til").hidden = true;
  //   document.getElementById("til1").hidden = true;
  //   document.getElementById("fra").hidden = true;
  //   document.getElementById("fra1").hidden = true;
  // }
  // document.getElementById("til").hidden = false;
  // document.getElementById("til1").hidden = false;
  // document.getElementById("fra").hidden = false;
  // document.getElementById("fra1").hidden = false;  



  console.log("søk1: " + search + ", Kategori: " + kategori); // Log the search parameters for debugging
  const url = new URL(window.location);
  url.searchParams.set("search", document.getElementById("search").value);
  url.searchParams.set("kategori", document.getElementById("kategori").value);
  //url.searchParams.set("sort", "name");
  window.history.replaceState({}, "", url);
  window.location.reload();

}

async function oppdatering() {

  var kto = document.getElementById('kto').value;
  var ar = document.getElementById('ar').value;
  var periode = document.getElementById('periode').value;
  var sort = document.getElementById('sort').value;
  var retn = document.getElementById('retn').value;

  console.log("oppdatering", kto, ar, periode, sort, retn)
  await $.ajax({
    //    url: "index.php?option=com_regn&task=konto.lagrenykontotype",
    url: "/index.php?option=com_regn&task=konto.oppdfirma",
    method: "POST",
    data: {
      kto: kto,
      ar: ar,
      periode: periode,
      sort: sort,
      retn: retn
    },
    success: function (response) {
      console.log("Server response:", response);
      // Oppdater kontotyper i dropdown etter lagring
      // location.reload(); // Last inn siden på nytt for å oppdatere dropdown
    },
    error: function (xhr, status, error) {
      console.error("Error saving new kontotype:", error);
    }
  });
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