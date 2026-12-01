function troca(url){
    document.getElementById('ifprosopon').src =url;
    //alert(url);
}

function trocaQuery(arg){
    var url1= "base/ppevpessoainfolist?x_campoExtra=";
    var url2= "&z_campoExtra=LIKE&cmd=search&novo=1";
    var url = url1 + arg + url2;
    document.getElementById('ifprosopon').src =url + "&_=" + Date.now();
    //alert(url);
}

// Refaz a pesquisa sem nenhum filtro, mantendo a lista carregada
function limparFiltro(){
    document.getElementById('ifprosopon').src = "base/ppevpessoainfolist?cmd=search&novo=1&_=" + Date.now();
}

function exibeInstituicao(str,regiao) {
    if (str=="") {
        document.getElementById(regiao).innerHTML="";
    return;
	}
}

// Genero: clicar no filtro ja marcado desmarca e volta a pesquisa completa
var generoSelecionado = null;
function trataGenero(genero,valor,query){
	if (generoSelecionado === valor) {
		generoSelecionado = null;
		genero.checked = false;
		limparFiltro();
		return;
	}
	generoSelecionado = valor;
	genero.checked = true;
	trocaQuery(query);
}

function trataAuxilio(auxilio,query){
	if (!auxilio.checked) {
		limparFiltro();
		return;
	}
	trocaQuery(query);
}

// Seletores: escolher a primeira opcao (o rotulo) remove aquele filtro
function filtroDeSelect(select,query){
	if (!select || select.selectedIndex <= 0 || select.value === "") {
		limparFiltro();
		return;
	}
	trocaQuery(query);
}

function capturaLetra(letra) {
    filtroDeSelect(letra, letra.value);
}

function capturaArea(area) {
    filtroDeSelect(area, area.value);
}

function capturaComissao(select) {
    if (!select || select.value === "") {
        limparFiltro();
        return;
    }
    troca('base/ppevpessoainfolist?' + select.value + '&cmd=search&novo=1&_=' + Date.now());
}

function capturaDeliberacao(select) {
    if (!select || select.value === "") {
        limparFiltro();
        return;
    }
    troca('base/ppevpessoainfolist?' + select.value + '&cmd=search&novo=1&_=' + Date.now());
}

function capturaTipoBeneficio(tipo) {
    filtroDeSelect(tipo, tipo.value);
}

function capturaEstado(estado) {
    filtroDeSelect(estado, estado.value);
}

function capturaPais(pais) {
    filtroDeSelect(pais, pais.value);
}

function copiarLinkBusca(botao){
    var frame = document.getElementById('ifprosopon');
    if (!frame) return;
    var destino = frame.getAttribute('src') || 'base/ppevpessoainfolist';
    var url = new URL(destino, window.location.href).href;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url);
    }
    if (botao) {
        var original = botao.textContent;
        botao.textContent = 'Link copiado';
        setTimeout(function(){ botao.textContent = original; }, 2000);
    }
}
