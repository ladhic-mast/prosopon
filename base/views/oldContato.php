<?php

namespace PHPMaker2022\prosopon;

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
	$mensagem=$_GET["mensagem"];
	//echo "<br>mensagem" . $mensagem;
	$fromTo=$CONFIG["SMTP"]["SERVER_USERNAME"];

	$Email = new \PHPMailer\PHPMailer\PHPMailer();
	$Email->addAddress($CONFIG["SMTP"]["SERVER_USERNAME"]);
	$Email->Body = "Nome do contato: " . $nome . "\nE-mail do contato: " . $emailContato . "\nMensagem\n" . $mensagem;
	$Email->From = $CONFIG["SMTP"]["SERVER_USERNAME"];
	$Email->Name="MAST Prosopon suporte";
	$Email->Host=$CONFIG["SMTP"]["SERVER"];//"email-ssl.com.br";//smtp.ecj.com.br";
	$Email->IsSMTP();
	$Email->Password = $CONFIG["SMTP"]["SERVER_PASSWORD"];
	$Email->Port=$CONFIG["SMTP"]["SERVER_PORT"];//"465";
	$Email->Sender =$CONFIG["SMTP"]["SERVER_USERNAME"];
	$Email->SMTPDebug=0;
	$Email->SMTPSecure="ssl";
	$Email->SMTPAuth=true;
	$Email->CharSet="utf-8";
	//$Email->Subject = "Contato do Prosopon de " . ConvertToUtf8($nome) . "  e-mail: " . $emailContato;
	$Email->Subject = "Contato do Prosopon";
	$Email->Username = $CONFIG["SMTP"]["SERVER_USERNAME"];//'mast@ecj.com.br';
	
	$EmailSent = $Email->Send();    // locks up page 
	if ($EmailSent){
		//echo "<br>" . $_SERVER['HTTP_REFERER'];
		//header('Location: ' . $_SERVER['HTTP_REFERER']);
		//header('Location: localhost/prosoponf');
		//echo "<br>E-mail enviado com sucesso.<br><a href=\"javascript:history.go(-1)\">Voltar</a>";
		//echo "<br>E-mail enviado com sucesso.<br><a href=\"..\index.html\">Voltar</a>";
		?>
 <!-- Form submissions success message -->
<div align='center'>
<h4>Enviado com sucesso!</h4>
<p><a href="..\index.html">Voltar</a></p>
</div>
<?php
	}
	else {
		echo "<br>Erro " . $Email->ErrorInfo;
	}
	//var_dump($Email);
}
?>

<?= GetDebugMessage() ?>
