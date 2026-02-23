<?php

require '../../libPHPMailer/PHPMailer/Exception.php';
require '../../libPHPMailer/PHPMailer/PHPMailer.php';
require '../../libPHPMailer/PHPMailer/SMTP.php';

//classes do phpmailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

//classe generalista
class Mensagem{
    private $para = null; 
    private $assunto = null; 
    private $mensagem = null; 
    public $status = ["codigo"=> "", "alerta" => ""];

    public function __get($att){
        return $this->$att;
    }

     public function __set($att, $val){
         $this->$att = $val;
    }

    public function mensagemValida(){
      
      if(empty($this->para) || empty($this->assunto) || empty($this->mensagem)){
        return false;
      }
      return true;
    }
}

 //objeto criado 
$mensagem = new Mensagem();
$mensagem->__set("para", $_POST["para"]);
$mensagem->__set("assunto", $_POST["assunto"]);
$mensagem->__set("mensagem", $_POST["mensagem"]);
$mensagem->mensagemValida();

if(!$mensagem->mensagemValida()){
        header("Location: index.php?erro=1");
    }


$mail = new PHPMailer(true);

try {
    // Configurações do Servidor
    $mail->CharSet = 'UTF-8';
    $mail->SMTPDebug = false;                      // Debug mais detalhado para vermos o erro real
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = ''; 
    $mail->Password   = ''; // Mantenha sua senha de app
    
    // MUDANÇA AQUI: Porta 587 é mais estável para testes
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587;

    // CORREÇÃO PARA LOCALHOST (Ignorar erro de certificado)
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    // Destinatários
    $mail->setFrom('MailerExample@mail.com', 'Mailer');
    $mail->addAddress($mensagem->__get('para')); // Use o dado que veio do formulário!

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = $mensagem->__get('assunto');
    $mail->Body    = $mensagem->__get('mensagem');
    $mail->AltBody = strip_tags($mensagem->__get('mensagem'));

    $mail->send();
    $mensagem->status["codigo"] = 1; 
    $mensagem->status["alerta"] = "Email enviado com sucesso!";
    
} catch (Exception $e) {
    $mensagem->status["codigo"] = 2; 
    $mensagem->status["alerta"] = "Falha ao envar o email";
}
?>

<html>
	<head>
		<meta charset="utf-8" />
    	<title>App Mail Send</title>

    	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

	</head>

    <body> 
        <div class="container">  

			<div class="py-3 text-center">
				<img class="d-block mx-auto mb-2" src="logo.png" alt="" width="72" height="72">
				<h2>Send Mail</h2>
				<p class="lead">Seu app de envio de e-mails particular!</p>
			</div>
            <div class="row">
                <div class="col-md-12">
                    
                 <?php if($mensagem->status["codigo"] == 1){ ?>
                        <h1 class="display-4 text-success"> Sucesso!</h1>
                        <p> <?= $mensagem->status["alerta"]?></p>
                        <a href="index.php" class="btn btn-success btn-lg mt-5 text-white">voltar</a>
                 <?php } ?>  
                 
                 <?php if($mensagem->status["codigo"] == 2){ ?>
                        <h1 class="display-4 text-danger"> Ops!</h1>
                        <p> <?= $mensagem->status["alerta"]?></p>
                        <a href="index.php" class="btn btn-success btn-lg mt-5 text-white">voltar</a>
                 <?php } ?> 
                    
                </div>
            </div>
        </div>
    </body>