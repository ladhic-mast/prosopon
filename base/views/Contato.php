<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Contato = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
//envia email do contato
if(isset($_GET["email"])){
	$emailContato=$_GET["email"];
	//echo "<br>email" . $emailContato;
	$nome=$_GET["nome"];
	//echo "<br>nome" . $nome;
	$mensagem="<b>Contato de " . $nome . "<br>e-mail " . $emailContato ."</b><br><br>" . $_GET["mensagem"];
	//echo "<br>mensagem" . $mensagem;
	//$fromTo="mast@ecj.com.br";//$CONFIG["SMTP"]["SERVER_USERNAME"];

	$Email = new \PHPMailer\PHPMailer\PHPMailer();
	$Email->IsSMTP();
	//$Email->Host="smtp.gmail.com";
    $Email->Host="email-ssl.com.br";
	$Email->SMTPAuth=true;
	/*
	$Email->Username = "mast@ecj.com.br";//
	$Email->Password =(require dirname(__DIR__) . "/src/segredos.php")["smtp.Contato.php.password"];// $CONFIG["SMTP"]["SERVER_PASSWORD"];
	$Email->Port=465;//$CONFIG["SMTP"]["SERVER_PORT"];//"465";
	$Email->SMTPDebug=1;
	$Email->SMTPSecure="ssl";
	*/
	$Email->Username = "mast@ecj.com.br";//
	$Email->Password =(require dirname(__DIR__) . "/src/segredos.php")["smtp.Contato.php.password"];// $CONFIG["SMTP"]["SERVER_PASSWORD"];
	$Email->Port=465;//$CONFIG["SMTP"]["SERVER_PORT"];//"465";
	$Email->SMTPDebug=0;
	$Email->SMTPSecure="ssl";
	$Email->Timeout=15;

	//$Email->Encoding = 'base64';
	$Email->CharSet = 'UTF-8';
	$Email->IsHTML(true);
	//Cópia para o MAST
	$copiaContato = emailContatoCopia();
	if ($copiaContato != "") $Email->AddCC($copiaContato, 'Suporte Prosopon');
	$Email->Body = $mensagem;
	
	$Email->addAddress(emailContatoDestino(),'Suporte');
	$Email->From = "mast@ecj.com.br";//$CONFIG["SMTP"]["SERVER_USERNAME"];
	$Email->Name="mast@ecj.com.br";
	$Email->Sender ="mast@ecj.com.br";//$CONFIG["SMTP"]["SERVER_USERNAME"];
	$Email->setFrom('mast@ecj.com.br', 'Suporte Prosopon');

	
	$Email->Subject = "Contato do Prosopon de " . $emailContato;
	//$CONFIG["SMTP"]["SERVER_USERNAME"];//'mast@ecj.com.br';

	
	$EmailSent = $Email->Send();    // locks up page 
	if ($EmailSent){
?>
                       <div align="center" class="botao-contato">
					   <br><br>
					   <h2>E-mail enviado com sucesso.</h2>
                            <button onclick="history.go(-1)" type="submit" class="btn btn-primary btn-md" id="botao-enviar">Voltar</button>
                        </div> 
<?php
	}
	else {
		echo "<br><br><h2>OOPS! Ocorreu um erro inesperado.</h2>" . $Email->ErrorInfo;
	}
	//var_dump($Email);
}
?>
S

<?= GetDebugMessage() ?>
