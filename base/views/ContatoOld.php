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
echo "<br>Contato";
if(isset($_GET["email"])){
	$emailContato=$_GET["email"];
	echo "<br>email" . $emailContato;
	$nome=$_GET["nome"];
	echo "<br>nome" . $nome;
	$mensagem=$_GET["mensagem"];
	echo "<br>mensagem" . $mensagem;
	$fromTo=$CONFIG["SENDER_EMAIL"];

//function SendEmail($fromEmail, $toEmail, $ccEmail, $bccEmail, $subject, $mailContent, $format, 
//SendEmail($fromTo,$fromTo,"","","Contato do Prosopon de " . $emailContato,$mensagem,"text/plain","utf-8" );
	$Email = new \PHPMailer\PHPMailer\PHPMailer();
	$Email->addAddress($CONFIG["SENDER_EMAIL"]);
	$Email->Body = $mensagem;
	$Email->From = $CONFIG["SENDER_EMAIL"];
	$Email->Host="email-ssl.com.br";//smtp.ecj.com.br";
	$Email->IsSMTP();
	$Email->Password = (require dirname(__DIR__) . "/src/segredos.php")["smtp.ContatoOld.php.password"];
	$Email->Port="465";
	$Email->Sender = $CONFIG["SENDER_EMAIL"];
	$Email->SMTPDebug=3;
	$Email->SMTPSecure="ssl";
	$Email->SMTPAuth=true;
	//$Email->SMTPOptions=array("ssl");
	$Email->Subject = "Contato do Prosopon de " . $emailContato;
	$Email->Username = 'ecj@ecj.com.br';
	
	$EmailSent = $Email->Send();    // locks up page 
	//var_dump($EmailSent);
echo "<br>Erro " . $Email->ErrorInfo;
var_dump($Email);
}
?>


<?= GetDebugMessage() ?>
