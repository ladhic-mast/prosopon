<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Diagrama = &$Page;
?>
<?php
$Page->showMessage();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Css Bootstrap 5-->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Titulo e imagem do menu superior e aba de navegador-->
    <title>Prosopon</title>
    <link rel="icon" href="img/logo-navegador.png">

    <!-- JavaScript da página-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
	<!-- <script src="/js/chart.js"></script> -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>



</head>
<body>
<?php
$sql="SELECT p_at_atributo.vlAtributo as tipo, Count(p_be_beneficio.idGeral) AS Quantidade FROM p_be_beneficio INNER JOIN p_at_atributo ON p_be_beneficio.IDbenefDeliberacaoTipo = p_at_atributo.idAtributo WHERE (((p_be_beneficio.IDbenefDeliberacaoTipo)>0)) GROUP BY p_at_atributo.vlAtributo ORDER BY Quantidade desc;";
$rows=ExecuteRows($sql);
if (is_array($rows)){
	$x="";
	$y="";
	for ($i=0;$i<count($rows);$i++){
		$aux= $rows[$i]["tipo"];
		if ($aux=="---")$aux="Não informado";
		$x= $x . "\"" . $aux . "\"";
		$y= $y . $rows[$i]["Quantidade"];
		if ($i<count($rows)-1){
			$x = $x . ",";
			$y = $y . ",";
		}
	}
	$x="[" . $x . "]";
	$y="[" . $y . "]";
	//echo "<br>" . $x;
	//echo "<br>" . $y;
}
?>
   
  

    <!-- Início conteúdos principais-->
    <div class="container-fluid">
        <br>
        <canvas id="myChart" style="width:100%;max-width:600px; margin: auto;"></canvas>
            <script>
			var xValues =<?php echo $x; ?>;
			var yValues =<?php echo $y; ?>;
                //var xValues = ["Adiado", "Aprovado", "Cancelado", "Indeferido"];
                // yValues = [341, 32464, 187, 5895];
                var barColors = [
                "#b91d47",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#1e7145"
                ];
                
                new Chart("myChart", {
                type: "pie",
                data: {
                    labels: xValues,
                    datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                    }]
                },
                options: {
                    title: {
                    display: true,
                    text: "Deliberações sobre os processos"
                    }
                }
                });
                </script>
            <br>
            <br>

<?php
$sql="SELECT  `Tipo de benefício` as tipo,Quantidade FROM p_es_v_tipo_beneficio ORDER BY Quantidade desc;";
$rows=ExecuteRows($sql);
if (is_array($rows)){
	$x="";
	$y="";
	for ($i=0;$i<count($rows);$i++){
		$aux= $rows[$i]["tipo"];
		if ($aux=="---")$aux="Não informado";
		$x= $x . "\"" . $aux . "\"";
		$y= $y . $rows[$i]["Quantidade"];
		if ($i<count($rows)-1){
			$x = $x . ",";
			$y = $y . ",";
		}
	}
	$x="[" . $x . "]";
	$y="[" . $y . "]";
	//echo "<br>" . $x;
	//echo "<br>" . $y;
}
?>



            <canvas id="myChart1" style="width:100%;max-width:600px; margin: auto;"></canvas>
                <script>
//                    var xValues = ["Auxílio", "Bolsa", "Bolsa Exterior"];
var xValues =<?php echo $x; ?>;
//                    var yValues = [9214, 22132, 1053];
var yValues = <?php echo $y; ?>;
                    var barColors = [
                    "#b91d47",
                    "#00aba9",
                    "#2b5797",
                    "#e8c3b9",
                    "#1e7145"
                    ];

                    new Chart("myChart1", {
                    type: "bar",
                    data: {
                        labels: xValues,
                        datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                        }]
                    },
                    options: {
                        legend: {display: false},
                        title: {
                        display: true,
                        text: "Tipos de benefícios"
                        }
                    }
                    });
                </script>
			<br>
            <br>

<?php
$sql="SELECT  `Categoria de auxílio` as categoria,Quantidade FROM p_es_v_auxilio_categoria where `Categoria de auxílio`<>'---' ORDER BY Quantidade desc;";
$rows=ExecuteRows($sql);
if (is_array($rows)){
	$x="";
	$y="";
	for ($i=0;$i<count($rows);$i++){
			$aux= $rows[$i]["categoria"];
		if ($aux=="---")$aux="Não informado";
		$x= $x . "\"" . $aux . "\"";
		$y= $y . $rows[$i]["Quantidade"];
		if ($i<count($rows)-1){
			$x = $x . ",";
			$y = $y . ",";
		}
	}
	$x="[" . $x . "]";
	$y="[" . $y . "]";
	//echo "<br>" . $x;
	//echo "<br>" . $y;
}
?>

            <canvas id="myChart3" style="width:100%;max-width:600px; margin: auto;"></canvas>
            <script>
			var xValues =<?php echo $x; ?>;
			var yValues =<?php echo $y; ?>;
			/*
                var xValues = ["---", "Aquisição", "Despesa", "Estágio", "Financiamento Evento", "Participação Evento", "Pesquisa", "Publicação", "Viagem"];
                var yValues = [1211, 1276, 3167, 102, 256, 464, 742, 271, 1725];
				*/
                var barColors = [
                "#b91d47",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#1e7145",
                "#008000",
                "#A0522D",
                "#8A2BE2",
                "#DC143C"
                ];

                new Chart("myChart3", {
                type: "horizontalBar",
                data: {
                    labels: xValues,
                    datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                    }]
                },
                options: {
                    legend: {display: false},
                    title: {
                    display: true,
                    text: "Categorias de auxílios"
                    }
                }
                });
            </script>

<?php
$sql="SELECT  `Categoria de bolsa` as categoria,Quantidade FROM p_es_v_bolsa_categoria ORDER BY Quantidade desc;";
$rows=ExecuteRows($sql);
if (is_array($rows)){
	$x="";
	$y="";
	for ($i=0;$i<count($rows);$i++){
			$aux= $rows[$i]["categoria"];
		if ($aux=="---")$aux="Não informado";
		$x= $x . "\"" . $aux . "\"";
		$y= $y . $rows[$i]["Quantidade"];
		if ($i<count($rows)-1){
			$x = $x . ",";
			$y = $y . ",";
		}
	}
	$x="[" . $x . "]";
	$y="[" . $y . "]";
	//echo "<br>" . $x;
	//echo "<br>" . $y;
}
?>
            <br>
            <br>
            <canvas id="myChart2" style="width:100%;max-width:600px; margin: auto;"></canvas>
                <script>
				var xValues =<?php echo $x; ?>;
				var yValues =<?php echo $y; ?>;
                    //var xValues = ["---", "Estágio", "Pesquisa", "Pós-Graduação"];
                    //var yValues = [	2925, 172, 11348, 7687];
                    var barColors = [
                    "#b91d47",
                    "#00aba9",
                    "#2b5797",
                    "#e8c3b9",
                    "#1e7145"
                    ];

                    new Chart("myChart2", {
                    type: "doughnut",
                    data: {
                        labels: xValues,
                        datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                        }]
                    },
                    options: {
                        title: {
                        display: true,
                        text: "Categorias de bolsas"
                        }
                    }
                    });
                </script>
            <br>
            <br>
<?php
$sql="SELECT CONCAT(p_at_atributo_1.vlAtributo,' - ',p_at_atributo.vlAtributo) AS categoria,
  COUNT(0) AS Quantidade
  
FROM (p_es_v_totalprocesso_aprovado
   JOIN ((p_at_atributo
          LEFT JOIN p_be_beneficio
            ON ((p_at_atributo.idAtributo = p_be_beneficio.IDbenefBolsaNivel)))
         LEFT JOIN p_at_atributo p_at_atributo_1
           ON ((p_at_atributo.idSuperior = p_at_atributo_1.idAtributo))))
WHERE ((p_be_beneficio.IDbenefBolsaCategoria <> 0)
       AND (p_at_atributo_1.idAtributo <> 35)
       AND ((p_be_beneficio.IDnomeBenefPF > 0)
             OR (p_be_beneficio.IDinstit_BenefPJ > 0))
       AND (p_be_beneficio.IDbenefDeliberacaoTipo = 31)
       AND (p_be_beneficio.IDbenefTipo = 35))
GROUP BY p_at_atributo_1.vlAtributo,p_at_atributo.vlAtributo ORDER BY categoria desc";
$rows=ExecuteRows($sql);
if (is_array($rows)){
	$x="";
	$y="";
	for ($i=0;$i<count($rows);$i++){
			$aux= $rows[$i]["categoria"];
		if ($aux=="--- - ---")$aux="Não informado";
		$x= $x . "\"" . $aux . "\"";
		$y= $y . $rows[$i]["Quantidade"];
		if ($i<count($rows)-1){
			$x = $x . ",";
			$y = $y . ",";
		}
	}
	$x="[" . $x . "]";
	$y="[" . $y . "]";
	//echo "<br>" . $x;
	//echo "<br>" . $y;
}
?>

            <canvas id="myChart5" style="width:100%;max-width:600px; margin: auto;"></canvas>
                <script>
				var xValues =<?php echo $x; ?>;
				var yValues =<?php echo $y; ?>;
                    //var xValues = ["---", "Estágio", "Pesquisa", "Pós-Graduação"];
                    //var yValues = [	2925, 172, 11348, 7687];
                    var barColors = [
                "#ffa07a",
                "#e8c3b9",
                "#dc143c",
                "#d8bfd8",
                "#b91d47",
                "#a0522d",
                "#8a2be2",
                "#2b5797",
                "#1e7145",
                "#00aba9",
                "#008000",
                "#b0e0e6"
                    ];

                    new Chart("myChart5", {
                    type: "bar",
                    data: {
                        labels: xValues,
                        datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                        }]
                    },
                    options: {
                        title: {
                        display: true,
                        text: "Nível de bolsa"
                        }
                    }
                    });
                </script>
<?php
$sql="SELECT p_pe_area_conhecimento.areaConhecimento as tipo, Count(p_pe_pessoa.idPessoa) AS Quantidade FROM p_pe_pessoa INNER JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon WHERE (((p_pe_pessoa.idAreaCon)>0)) GROUP BY p_pe_area_conhecimento.areaConhecimento ORDER BY Quantidade desc;";
$rows=ExecuteRows($sql);
if (is_array($rows)){
	$x="";
	$y="";
	for ($i=0;$i<count($rows);$i++){
		$aux= $rows[$i]["tipo"];
		if ($aux=="---")$aux="Não informado";
		$x= $x . "\"" . $aux . "\"";
		$y= $y . $rows[$i]["Quantidade"];
		if ($i<count($rows)-1){
			$x = $x . ",";
			$y = $y . ",";
		}
	}
	$x="[" . $x . "]";
	$y="[" . $y . "]";
	//echo "<br>" . $x;
	//echo "<br>" . $y;
}
?>


            <br>
            <br>
            <canvas id="myChart4" style="width:100%;max-width:600px; margin: auto;"></canvas>
            <script>
				var xValues =<?php echo $x; ?>;
				var yValues =<?php echo $y; ?>;
                //var xValues = ["---", "Agronomia e Veterinária", "Astronomia, Física e Matemática", "Biologia", "Ciências Bio-Médicas", "Ciências Biológicas", "Ciências Sociais", "Energia Atômica", "Exército", "Finanças, Intercâmbio e Administração", "Oceanografia", "Química e Geologia", "Tecnologia"];
                //var yValues = [7599, 5206, 4882, 1630, 	4914, 102, 647, 40, 10, 212, 34, 4202, 2986];
                var barColors = [
                "#b91d47",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#1e7145",
                "#008000",
                "#A0522D",
                "#8A2BE2",
                "#DC143C",
                "#FFA07A",
                "#F0E68C",
                "#D8BFD8",
                "#B0E0E6"
                ];

                new Chart("myChart4", {
                type: "bar",
                data: {
                    labels: xValues,
                    datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                    }]
                },
                options: {
                    legend: {display: false},
                    title: {
                    display: true,
                    text: "Áreas de conhecimento associadas aos cientistas"
                    }
                }
                });
            </script>
            <br>
            <br>
    </div>
    <!--Fim conteúdos principais-->



    <!-- JavaScript Bootstrap 5-->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="sidebars.js"></script>
</body>
</html>


<?= GetDebugMessage() ?>
