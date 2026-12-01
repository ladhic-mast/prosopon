<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$ListaRepositorio = &$Page;
?>
<?php
$Page->showMessage();
?>
<h4>Repositório do projeto</h4>
<p>Ao longo do projeto, várias aplicativos Web auxiliares foram desenvolvidos, bem como os relatórios parciais, cujos arquivos foram reunidos em repositório armazenado na pasta <i>/base/repositorio</i> do servidor prosopon.mast.br, com a seguinte organização:</p>
<p><b>Subpasta Aplicativos_web</b></p>
<li>migraprosopon: Importação das planilhas originais e migração para banco de dados;</li>
<li>mylattes: Captura e organização de banco de dados com resumos dos currículos do Lattes; Geração de Listas nomes; Interface para baixar XML;</li>
<li>acertanomes: ; Interface para acerto/unificação de nomes de cientistas.Usa o banco de dados atual prosoponf;</li>
<li>lattesval: Interface para a validação da associação Prosopon x Lattes.Usa o banco de dados atual prosoponf;</li>
<li>areascon: Interface para associação de áreas de conhecimento aos cientistas.Usa o banco de dados atual prosoponf.</li>
<p><b>Subpasta Relatórios</b>: Relatórios parciais, final e manuais.</p>
<?php
$Page->showMessage();
?>
<?php
function listFolderFiles($dir,$pasta){
	//echo "<br>dir " . $dir;
    $ffs = scandir($dir);
	if (!is_array($ffs)){
		exit();

	}
		//var_dump($ffs);
    unset($ffs[array_search('.', $ffs, true)]);
    unset($ffs[array_search('..', $ffs, true)]);

    // prevent empty ordered elements
    if (count($ffs) < 1)
        return;

    echo '<ol>';
	//$pasta="";
    foreach($ffs as $ff){
		if(is_dir($dir.'/'. $ff)){
			echo '<li>'. '<b>' . $ff . '</b>';
			$pasta=$dir .'/' . $ff;
	}
	else {
		$path= $pasta . "/" . $ff;
		echo '<li><a target="_blank" href="' . $path .'">' . $ff  . '</a>';
	}
        if(is_dir($dir.'/'.$ff)) listFolderFiles($dir.'/'.$ff,$pasta);
        echo '</li>';
    }
    echo '</ol>';
}
//echo "<h2>Repositório</h2>";
listFolderFiles('../base/repositorio',"")
?>

<?= GetDebugMessage() ?>
