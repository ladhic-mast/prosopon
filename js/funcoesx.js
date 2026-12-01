function troca(url){
    document.getElementById('ifprosopon').src =url;
    //alert(url);
}

function trocaQuery(arg){
    var url1= "base/ppevpessoainfolist?x_campoExtra=";
    var url2= "&z_campoExtra=LIKE&cmd=search";
    var url = url1 + arg + url2;
    document.getElementById('ifprosopon').src =url;
    //alert(url);
}

function exibeInstituicao(str,regiao) {
    if (str=="") {
        document.getElementById(regiao).innerHTML="";
    return;
}
}

function capturaLetra(letra) {
    var sleTex = letra.options[letra.selectedIndex].innerHTML;
    var selVal = letra.value;
    trocaQuery(selVal)
}

function capturaArea(area) {
    var sleTex = area.options[area.selectedIndex].innerHTML;
    var selVal = area.value;
    trocaQuery(selVal)
}

function capturaTipoBeneficio(tipo) {
    var sleTex = tipo.options[tipo.selectedIndex].innerHTML;
    var selVal = tipo.value;
    trocaQuery(selVal)
}

function capturaEstado(estado) {
    var sleTex = estado.options[estado.selectedIndex].innerHTML;
    var selVal = estado.value;
    trocaQuery(selVal);
}

function capturaPais(pais) {
    var sleTex = pais.options[pais.selectedIndex].innerHTML;
    var selVal = pais.value;
    trocaQuery(selVal);
}

/* --- fim javascript página de pesquisa --- */