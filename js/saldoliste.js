// alert("saldoliste.js");
cons = true;
cons1 = true;


function f_valg() {
  console.log("f_valg");
  document.getElementById("myForm").submit();
}

function gen_saldo(ar) {
  console.log("gen_saldo", ar);
  // alert("Genererer saldo for år: " + ar);
   window.location.href = "/index.php?option=com_regn&view=saldoliste&gen=generer&ar=" + ar;
}


function toggleDropdown10ea() {
  const dropdown = document.getElementById("checkboxes");
  console.log("toggleDropdown", dropdown);
  dropdown.style.display =
    dropdown.style.display === "block" ? "none" : "block";
  console.log(dropdown.style.display)
  if (dropdown.style.display === "none") {
    document.getElementById("myForm").submit();
  }
}

function toggleDropdown10hh() {
  console.log("red_rapporter");
  window.location.href = "/index.php?option=com_regn&view=saldoliste&la=rapport";
}




function toggleDropdown10() {
  const dropdown = document.getElementById("checkboxes");
  const a1 = document.getElementById("a1").checked;
  const a2 = document.getElementById("a2").checked;
  const a3 = document.getElementById("a3").checked;
  const a4 = document.getElementById("a4").checked;

  dropdown.style.display =
    dropdown.style.display === "block" ? "none" : "block";
  const form = document.getElementById("myForm");

  if (dropdown.style.display === "none") {
    let a = a1 || a2 || a3;
    // if (a === false) {
    const url = new URL(window.location.href);
    url.searchParams.set("var1", "none");
    const hiddenField = document.createElement("input");
    hiddenField.type = "hidden";
    hiddenField.name = "var1";
    hiddenField.value = "none";
    form.appendChild(hiddenField);
    // }
    // form.submit();
    let valg='';
    if (a3) valg='endringer';
    else valg='saldo';
        window.location.href = "/index.php?option=com_regn&view=saldoliste&a1=" + a1 + "&a2=" + a2 + "&a3="+valg;
}
  }




function toggleDropdown10uu() {
  const dropdown = document.getElementById("checkboxes");
  const form = document.getElementById("myForm1");
  // if (!dropdown || !form) return;

  const isOpen = dropdown.style.display === "block";
  dropdown.style.display = isOpen ? "none" : "block";

  // if (isOpen) return; // just closed? -> it was open, so we're opening now
  // // (invert this check depending on which click should submit)

  // const anyChecked = ["a1", "a2", "a3"].some(
  //   id => document.getElementById(id)?.checked
  // );
  // if (anyChecked) return; // nothing to do when something is selected

  // Send var1 as a real query parameter on the form's action
  const url = new URL(form.action, window.location.href);
  url.searchParams.set("var1", "none");
  form.action = url.toString();
  form.submit();
}


















//     if (a == false) {
//         console.log("submittet");

//         const url = new URL(window.location.href);
//         url.searchParams.set("var1", "none");
//         form.action = url.pathname + url.search;
//         console.log("Ret: ", url.pathname + url.search);
//     }
//     form.submit();

function toggleDropdown10f() {
  const dropdown = document.getElementById("checkboxes");

  const a1 = document.getElementById("a1").checked;
  const a2 = document.getElementById("a2").checked;
  const a3 = document.getElementById("a3").checked;

  dropdown.style.display =
    dropdown.style.display === "block" ? "none" : "block";

  const form = document.getElementById("myForm");

  // if (dropdown.style.display === "none") {
  //   const url = new URL(window.location.href);
  //   url.searchParams.set("saldo", "asdasd");
  //   const hiddenField = document.createElement("input");
  //   hiddenField.type = "hidden";
  //   hiddenField.name = "valg";
  //   hiddenField.value = "saldo";
  //   form.appendChild(hiddenField);

  const params = new URLSearchParams({
    a1: a1,
    a3: a2,
    a3: a3
  });
  console.log("/index.php?option=com_regn&view=klienter&layout=saoldliste&saldo=true&valg=saldo");
  window.location.href = "/index.php?option=com_regn&view=klienter&layout=saoldliste&saldo=true&valg=saldo";
  // // const url = "calculate.php?" + params.toString();

  // form.submit();

}