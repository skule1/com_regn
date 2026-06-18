
function test() {

    var x = document.getElementById("3").value;
    console.log("test", x);
    document.getElementById("3").value = 10;
    jQuery.ajax({
        type: "POST",
        url: "/index.php?option=com_regn&task=testj.test",

        //   data: ({
        //     mode: "perioder_oppdat",
        //     kto: kto1,
        //     ar: ar,
        //     valg: valg,
        //     arsbudsj: sent
        //   }),
        cache: true,
        success: function (tekst) {
           console.log("rett",tekst)
        },
        error: console.log("feil")
    })
}
