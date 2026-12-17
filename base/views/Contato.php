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
	$emailContato=trim($_GET["email"]);
	//echo "<br>email" . $emailContato;
	$nome=trim(str_replace(["\r","\n"], " ", $_GET["nome"] ?? ""));
	//echo "<br>nome" . $nome;
	$mensagem="<b>Contato de " . htmlspecialchars($nome) . "<br>e-mail " . htmlspecialchars($emailContato) ."</b><br><br>" . nl2br(htmlspecialchars($_GET["mensagem"] ?? ""));
	//echo "<br>mensagem" . $mensagem;
	//$fromTo="mast@ecj.com.br";//$CONFIG["SMTP"]["SERVER_USERNAME"];

	$SEGREDOS = require dirname(__DIR__) . "/src/segredos.php";
	$usuarioSmtp = $SEGREDOS["smtp.Contato.php.username"];

	$Email = new \PHPMailer\PHPMailer\PHPMailer();
	$Email->IsSMTP();
	$Email->Host = $SEGREDOS["smtp.Contato.php.host"];
	$Email->SMTPAuth = true;
	$Email->Username = $usuarioSmtp;
	$Email->Password = $SEGREDOS["smtp.Contato.php.password"];
	$Email->Port = 465;
	$Email->SMTPSecure = "ssl";
	$Email->SMTPDebug = 0;
	$Email->Timeout = 15;
	$Email->CharSet = 'UTF-8';
	$Email->IsHTML(true);
	$copiaContato = emailContatoCopia();
	if ($copiaContato != "") $Email->AddCC($copiaContato, 'Suporte Prosopon');
	$Email->Body = $mensagem;
	$Email->addAddress(emailContatoDestino(), 'Suporte');
	$Email->setFrom($usuarioSmtp, 'Suporte Prosopon');
	if (filter_var($emailContato, FILTER_VALIDATE_EMAIL)) $Email->addReplyTo($emailContato, $nome);
	$Email->Subject = "Contato do Prosopon de " . $emailContato;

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
		echo "<br><br><h2>OOPS! Ocorreu um erro inesperado.</h2>" . htmlspecialchars($Email->ErrorInfo);
	}
	//var_dump($Email);
}
?>
S

<?= GetDebugMessage() ?>
