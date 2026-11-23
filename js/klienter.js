//alert("alert");

async function endring(ktonr) {
  const chk1 = document.getElementById(ktonr + "chk");
  const navn = document.getElementById(ktonr + "navn").value;
  const ktotype = document.getElementById(ktonr + "ktotype").value;
  const saldo = document.getElementById(ktonr + "saldo").value;

  let chk = 0;
  if (chk1.checked) chk = 1;
  console.log("endring", ktonr, chk);
  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.chk",
    data: {
      ktonr: ktonr,
      chk: chk,
      navn: navn,
      ktotype: ktotype,
      saldo: saldo
    },
    cache: false,
    success: function (tekst) { },
  });
}

async function slett_klient(id) {
  //    if (chk.checked) sv = 1;
  // else sv = 0;
  // // alert("achk " + sv);
  console.log("slett_klient ", id);

  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.slett_klient",
    data: {
      id: id,
    },
    cache: false,
    success: function (tekst) { },
  });
}

async function genkto() {
  const ktonr1 = document.getElementById("ktonr").value;
  const ktonavn1 = document.getElementById("ktonavn").value;
  const ktotype1 = document.getElementById("ktotype").value;
  const ktoklasse1 = document.getElementById("ktoklasse").value;
  const saldo1 = document.getElementById("saldo").value;

  let felt = {};
  felt.ktonr = ktonr1;
  felt.ktonavn = ktonavn1;
  felt.ktotype = ktotype1;
  felt.ktoklasse = ktoklasse1;
  felt.saldo = saldo1;
  jsonfelt = JSON.stringify(felt);

  window.location.href =
    "/index.php?option=com_regn&view=klienter&layout=kontomal&mode=opprett&felt=" +
    jsonfelt;

  // // const ktonr = document.getElementById("ktonr").value;
  // console.log("genkto", ktonr);
  // await $.ajax({
  //   type: "POST",
  //   url: "/index.php?option=com_regn&task=klienter.genkto",
  //   data: {
  //     ktonr: ktonr1,
  //     ktonavn: ktonavn1,
  //     ktotype: ktotype1,
  //     ktoklasse: ktoklasse1,
  //     saldo: saldo1,
  //   },
  //   cache: false,
  //   success: function (tekst) {
  //     console.log("success", tekst);
  //   },
  // });
}
function selectchange() {
  const ktonr = document.getElementById("ktonr").value;
  const ktonavn = document.getElementById("ktonavn").value;
  const ktotype = document.getElementById("ktotype").value;
  const ktoklasse = document.getElementById("ktoklasse").value;
  const saldo = document.getElementById("saldo").value;
  if (
    ktonr != "<Velg felt>" &&
    ktonavn != "<Velg felt>" &&
    ktotype != "<Velg felt>" &&
    saldo != "<Velg felt>" &&
    ktoklasse != "<Velg felt>"
    // ktoklasse != "&lt;Velg felt&gt;"
  )
    document.getElementById("btn4").disabled = false;
}

function regnskapsmal2() {
  const fil = document.getElementById("regnskapsmal").value;
  console.log("regnskapsmal", fil);
  // window.location.href = '<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=regnskapsmal&file=")); ?>' + encodeURIComponent(fil);
  // window.location.href = '<?php echo json_encode(Route::_("index.php?option=com_regn&view=klienter&layout=regnskapsmal")); ?>';
  // window.location.href = <?php echo json_encode( Route::_('index.php?option=com_regn&view=klienter&layout=regnskapsmal')); ?>;
  window.location.href =
    "/index.php?option=com_regn&view=klienter&layout=regnskapsmal&file=" + fil;
}

async function slett(id) {
  //    if (chk.checked) sv = 1;
  // else sv = 0;
  // // alert("achk " + sv);
  console.log("slett_klient ", id);

  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.slett",
    data: {
      id: id,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
    },
  });
}

function aktiverkontomalknapp() {
  const kontomalSelect = document.getElementById("kontomal");
  const selectedValue = kontomalSelect.value;
  const opprettButton = document.getElementById("bt2");
  const redigerButton = document.getElementById("bt1");

  if (selectedValue && selectedValue !== "<Velg kontomal>") {
    opprettButton.disabled = false;
    // redigerButton.disabled = false;
  } else {
    opprettButton.disabled = true;
    // redigerButton.disabled = true;
  }
}


async function lag_ktoreg() {
  console.log("lag_ktoreg");
  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.lag_konti",
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
      document.getElementById("myForm").submit();
    },
  });
}



function kontomal1(modus) {
  console.log("kontomal1");
  const fil2 = document.getElementById("kontomal").value;
  // window.location.href = '<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=kontomal&file=")); ?>' + encodeURIComponent(fil);
  window.location.href =
    "/index.php?option=com_regn&view=klienter&layout=kontomal&mode=" +
    modus +
    "&file=" +
    fil2;
}

function lagKontplan() {
  console.log("lagKontplan");

  // window.location.href = "<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=lagKontplan")); ?>";
}
function aktiverbtn1(btnid, mode) {
  mode = !mode;
  console.log("aktiver_btn1", btnid, mode);
  // document.getElementById(btnid).disabled = mode;
  console.log("aktiver_btn", btnid, mode);
}

function kontosetup() {
  console.log("kontosetup");
  let fil = "test";
  window.location.href =
    '<?php echo html_entity_decode(Route::_("index.php?option=com_regn&view=klienter&layout=kontosetup&file=")); ?>' +
    encodeURIComponent(fil);
}

function ny_regnskapsmal() {
  console.log("ny_regnskapsmal");
  // document.getElementById("bt0").hidden = false;
    document.getElementById("bt0").disabled = false;  
  // aktiver_btn1("bt0", false);
}

function ny_kontomal() {
  console.log("ny_kontomal");
  // aktiver_btn("bt2", false);
}

async function achk() {
  var chk = document.getElementById("xchk");
  var sv = 1;
  if (chk.checked) sv = 1;
  else sv = 0;
  // alert("achk " + sv);
  console.log("achk2 ", chk);

  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.achk",
    data: {
      chk: sv,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
      tekst = tekst.charAt(tekst.length - 1);

      // window.location.href + "&achk=" + tekst;;
      // //  console.log("Redirecting to achk=" + tekst);
      // document.getElementById('myForm').submit();
      // window.location.reload();

      const url = new URL(window.location.href);
      url.searchParams.set("chk", tekst);
      window.location.href = url.toString();
    },
  });
}

async function oppd(a) {
  const checkbox = document.getElementById(a + "chk");
  const chk = checkbox.checked ? checkbox.value : null;
  // let kto1 = document.getElementById(a + '0').value;
  let kto = document.getElementById(a + "2").value;
  let ktonr = document.getElementById(a + "4").value;
  let navn = document.getElementById(a + "5").value;
  let klasse = document.getElementById(a + "6").value;
  // let saldo = document.getElementById(a + 'saldo').value;
  let saldo = document.getElementById(a + "saldo")?.value ?? null;
  if (chk) console.log("oppd", a, "on", kto, navn, klasse, saldo);
  else console.log("oppd", a, "off", kto, navn, klasse, saldo);
  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.oppd",
    data: {
      chk: chk,
      // kto1: kto,
      // kto: ktonr,
      // navn: navn,
      // klasse: klasse,
      // saldo: saldo

      k1: kto,
      k2: saldo,
      k3: ktonr,
      k4: navn,
      k5: klasse,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
    },
  });
}

function kontoplan() {
  console.log("kontoplan");
  window.location.href =
    "/index.php?option=com_regn&view=klienter&layout=kontoplan";
}

function red_rapport() {
  window.location.href =
    "/index.php?option=com_regn&view=klienter&layout=rapport";
}

function altemp(template) {
  console.log("altemp " + template);
  const url =
    "index.php?option=com_regn&view=konto&layout=default_" +
    template +
    " &ktonr=" +
    document.getElementById("kto").value;
  console.log("url ", url);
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

function arselect2() {
  console.log("arselect2 ");
  const url = new URL(window.location);
  url.searchParams.set("regnskapsar", document.getElementById("ar").value);
  //url.searchParams.set("sort", "name");

  window.history.replaceState({}, "", url);
  window.location.reload();
}

async function ar1() {
  const ar = document.getElementById("ar").value;
  console.log("ar", ar);
  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.ar",
    data: {
      ar: ar,
    },
    cache: true,
    success: function (tekst) {
      console.log("rett", tekst);
    },
    error: console.log("feil"),
  });
}

async function sok12() {
  var search = document.getElementById("search").value;
  var kategori = document.getElementById("kategori").value;
  console.log("søk1: " + search + ", Kategori: " + kategori); // Log the search parameters for debugging
  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.sok",
    data: {
      sok: search,
      kategori: kategori,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
    },
  });
}

function xchk() {
  console.log("xchk");
}

function button() {
  console.log("button");
  var img =
    '<form name="regnmal" action="" method="GET"><table><tr><td><label for="car">Velg regnskapsmal:</label>' +
    '<select id="car" name="car">  <option value="volvo">Volvo</option>  <option value="bmw">BMW</option>  <option value="audi">Audi</option></select>' +
    '<button type="submit" >Subm</button></tr></td></table></form>';
  document.getElementById("ny").innerHTML = img;
}

function ktoselect2() {
  const ktonr = document.getElementById("kto").value;
  console.log("ktoselect2 ", ktonr);
  const url = new URL(window.location);
  url.searchParams.set("ktonr", document.getElementById("kto").value);
  //url.searchParams.set("sort", "name");

  window.history.replaceState({}, "", url);
  window.location.reload();
}

function perselect2() {
  console.log("perselect2 ");
  const url = new URL(window.location);
  url.searchParams.set("periode", document.getElementById("periode").value);

  //url.searchParams.set("sort", "name");
  window.history.replaceState({}, "", url);
  window.location.reload();
}

function antallselect() {
  console.log("antallselect ");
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

async function funksjonsubmit() {
  console.log("test funksjonsubmitst");
  // window.location.href = "?funk=true";
  // console.log("Redirecting to funk=true");

  const klasse = document.getElementById("klasse").value;
  const funksjon = document.getElementById("funksjon").value
  // document.getElementById("myForm").submit();
  const response = await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.oppdat_ktomal",
    data: {
      klasse: klasse,
      funksjon: funksjon
    },

    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
      // document.getElementById("myForm").submit();

    },
  });
  console.log("response", response);
  window.location.href =
    "/index.php?option=com_regn&view=klienter&layout=kontomal&mode=rediger&klasse=" + klasse + "&funksjon=" + funksjon;

}

function klassesubmit() {   /// felles med fuksjonssubmitt
  console.log("klassesubmit");
  document.getElementById("myForm").submit();
}

async function lag_konti() {
  console.log("lag_konti");
  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.lag_konti",
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
      document.getElementById("myForm").submit();
    },
  });
}

async function velg_ktotype(ktonr) {
  // leser rapportoppsett og oppdatererer registre
  console.log("velg_ktotype", ktonr);
  const navn = document.getElementById(ktonr + "navn").value;
  const type = document.getElementById(ktonr + "type").value;
  const resbal = document.getElementById(ktonr + "resbal").value;
  const rap1 = document.getElementById(ktonr + "rap1").value;
  const rap2 = document.getElementById(ktonr + "rap2").value;
  const rap3 = document.getElementById(ktonr + "rap3").value;

  // if (rap1 == "&lt;Ny&gt;")
  if (rap1 == "<Ny>") console.log("ny");

  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.velg_ktotype",
    data: {
      ktonr: ktonr,
      navn: navn,
      type: type,
      resbal: resbal,
      rap1: rap1,
      rap2: rap2,
      rap3: rap3,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
    },
  });
}

async function velg_ktotype(ktonr) {
  // leser rapportoppsett og oppdatererer registre
  console.log("velg_ktotype", ktonr);
  const navn = document.getElementById(ktonr + "navn").value;
  const type = document.getElementById(ktonr + "type").value;
  const resbal = document.getElementById(ktonr + "resbal").value;
  const rap1 = document.getElementById(ktonr + "rap1").value;
  const rap2 = document.getElementById(ktonr + "rap2").value;
  const rap3 = document.getElementById(ktonr + "rap3").value;

  // if (rap1 == "&lt;Ny&gt;")
  if (rap1 == "<Ny>") console.log("ny");

  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.velg_ktotype",
    data: {
      ktonr: ktonr,
      navn: navn,
      type: type,
      resbal: resbal,
      rap1: rap1,
      rap2: rap2,
      rap3: rap3,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
    },
  });
}

async function velg_ktotype(ktonr) {
  // leser rapportoppsett og oppdatererer registre
  console.log("velg_ktotype", ktonr);
  const navn = document.getElementById(ktonr + "navn").value;
  const type = document.getElementById(ktonr + "type").value;
  const resbal = document.getElementById(ktonr + "resbal").value;
  const rap1 = document.getElementById(ktonr + "rap1").value;
  const rap2 = document.getElementById(ktonr + "rap2").value;
  const rap3 = document.getElementById(ktonr + "rap3").value;

  // if (rap1 == "&lt;Ny&gt;")
  if (rap1 == "<Ny>") console.log("ny");

  await $.ajax({
    type: "POST",
    url: "/index.php?option=com_regn&task=klienter.velg_ktotype",
    data: {
      ktonr: ktonr,
      navn: navn,
      type: type,
      resbal: resbal,
      rap1: rap1,
      rap2: rap2,
      rap3: rap3,
    },
    cache: false,
    success: function (tekst) {
      console.log("success", tekst);
    },
  });
}
