<?php
        ######################## CONFIGURAÇÃO EDITAR ########################
        $remetenteemail     = "terraconobreeventos@gmail.com";
        $remetentenome      = "Site Terraço Nobre Eventos";
        $remetenteassunto   = "Contato do Site Terraço Nobre Eventos";
        #####################################################################

        # Recebe informação do form
        $nome       = $_REQUEST['nome'];
        $email      = $_REQUEST['email'];
        $assunto    = $_REQUEST['assunto'];
        $telefone   = $_REQUEST['telefone'];
        $mensagem   = $_REQUEST['mensagem'];

        # Inclui a classe que faz o envio do e-mail
        require("class.phpmailer.php");

        # Cria uma instância da classe
        $phpmail = new PHPMailer();

        # E-mail do usuário que está enviando a mensagem 
        $phpmail->From = $remetenteemail;

        # Nome do usuário que está enviando a mensagem
        $phpmail->FromName = $remetentenome;

        # Adiciona o destinatário que receberá a mensagem
        $phpmail->AddAddress($remetenteemail);
        //$phpmail->AddReplyTo("$email");
        # Adiciona o destinatário que receberá uma cópia da mensagem

        # Define que o e-mail será enviado no formato HTML
        $phpmail->IsHTML(true);

        # Define que a mensagem será enviada via servidor SMTP
        $phpmail->IsSMTP();

        # A porta de envio do servidor SMTP
        $phpmail->Port = 587;
        
        # Define a codificação
        $phpmail->CharSet = 'utf-8';

        # Define o título da mensagem
        $phpmail->Subject  = $remetenteassunto;


        # Define o conteúdo (corpo) da mensagem
        $phpmail->Body .= "<b>Nome:</b> ". $nome."<br>";
        $phpmail->Body .= "<b>E-mail:</b> ". $email."<br>";
        $phpmail->Body .= "<b>Assunto:</b> ". $assunto."<br>";
        $phpmail->Body .= "<b>Telefone:</b> ". $telefone."<br>";
        $phpmail->Body .= "<b>Mensagem:</b> ". $mensagem."<br>";

        # Envia o e-mail
        $enviado = $phpmail->Send();

        # Limpa os recipientes
        $phpmail->ClearAllRecipients();
        $phpmail->ClearAttachments();

        # Grava a mensagem que será exibida ao usuário após o envio
        if ($enviado) {
            echo "sucesso";
        } else {
            echo "erro";
        }

?>
