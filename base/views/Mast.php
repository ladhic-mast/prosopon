<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Mast = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
//echo "mast.php";

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Experimentos JAINA LIKE</title>

        <style type="text/css">

            *{
                margin: 1px;
                padding: 0px;
            }

            #topo{
                background: #1E90FF;
                height: 60px;
            }

            #menu-superior{
                text-align: center;
            }

            .logo{
                float: left;
            }

            ul{
                margin: 0;
                padding: 0;
                list-style: none;
                float: right;
            }

            #topo ul{
                float: right;
                background: #1E90FF;
            }

            #topo ul li{
                float: left;
            }

            #topo ul a{
                font-size: medium;
                display: block;
                padding: 0.5em 1.5em;
                line-height: 1.8em;
                text-decoration: none;
            }

            #imagem-superior{
                background: url(../Desktop/tarsila-do-amaral.jpeg);

                height: 75px;
            }

            #conteudo{
                background: #F5F5F5;
            }

            #lateral{
                background: #CFCFCF;
                float: left;
                height: '800px;
                width: 350px;
				font-family:arial;
            }

            #centro-direito{
                /* float: left; */
                background: #F5F5F5;            
            }

            #rodape{
                background: black;
                height: 150px;
                
            }

        </style>
	    <script>
		 function troca(url){
        	document.getElementById('ifprosopon').src =url;
        	//alert(url);
        }
        function trocaQuery(arg){
			var url1= "ppevpessoajaina1list?x_campoExtra=";
			var url2= "&z_campoExtra=LIKE&cmd=search";
			var url = url1 + arg + url2;
        	document.getElementById('ifprosopon').src =url;
        	alert(url);
        	}
        </script>
    </head>

    <body>
        <div id="topo" class="parte-superior">
            <div id="area-logo" class="logo">
                <h1>Prosopon</h1>
            </div>
            <div id="menu-superior">
                <ul id="navegacao">
                    <li><a href="">Sobre</a></li>
                    <li><a href="">Vizualizar</a></li>
                    <li><a href="">Pesquisar</a></li>
                    <li><a href="">...</a></li>
                </ul>
            </div>
        </div>
        <div id="imagem-superior">

        </div>
        <div id="conteudo">
            <div id="lateral">

<! filtros -->

<h1>Filtros</h1>
<p><a href="#" onclick="troca('ppevpessoajaina1list?cmd=reset');">Todas as pessoas(<?php echo ExecuteScalar("select count(*) from p_pe_v_pessoa_info;"); ?>)</a>
<h2>Sexo</h2>
<p><a href="#" onclick="troca('ppevpessoajaina1list?x_sexo=M&z_sexo=LIKE&cmd=search');">Masculino(<?php echo ExecuteScalar("select count(*) from p_pe_v_pessoa_info where sexo='M';"); ?>)</a>
</a>
<p><a href="#" onclick="troca('ppevpessoajaina1list?x_sexo=M&z_sexo=LIKE&cmd=search);">Feminino(<?php echo ExecuteScalar("select count(*) from p_pe_v_pessoa_info where sexo='F';"); ?>)</a>
</a>
<h2>Tipos de benefício</h2>
<p><a href="#" onclick="trocaQuery('IDbenefTipo=34');">Auxilio</a>
<p><a href="#" onclick="trocaQuery('IDbenefTipo=35');">Bolsa</a>
<p><a href="#" onclick="trocaQuery('IDbenefTipo=36');">Bolsa no exterior</a>
<h2>Deliberação</h2>
<p><a href="#" onclick="trocaQuery('IDbenefDeliberacaoTipo=30');">Adiado</a>
<p><a href="#" onclick="trocaQuery('IDbenefDeliberacaoTipo=31');">Aprovado</a>
<p><a href="#" onclick="trocaQuery('IDbenefDeliberacaoTipo=32');">Cancelado</a>
<p><a href="#" onclick="trocaQuery('IDbenefDeliberacaoTipo=33');">Indeferido</a>

</a>

</a>
            </div>
            <div id="centro-direito">
<iframe id='ifprosopon' src='ppevpessoajaina1list' height="800" width="1100" title="Iframe Example"></iframe> Example"></iframe>
            </div>
            </div>
        </div>
        <div id="rodape" style="clear: both;">
            Rodape
        </div>

        
    </body>
</html>
<?php
?>

<?= GetDebugMessage() ?>
