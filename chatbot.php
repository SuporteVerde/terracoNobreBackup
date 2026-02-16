<?php
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://chatbot.menuia.com/api/settings',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(array(
        'appkey' => '14ed3f21-3855-46a5-8f8a-92b076aa07c2', // Substitua pela sua Appkey
        'authkey' => 'JuXX2ns0uViPLoPRDPbuT4TWWfFdScd3VPbk3aySk9lVeOUI7l', // Substitua pela sua Authkey
        'to' => '5511997676161', // Substitua pelo número correto de WhatsApp com código de país
        'message' => 'false', // Placeholder, se necessário
        'statusFluxo' => 'Ativar', // Ativar o fluxo
    )),
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);

curl_close($curl);

// Exibe a resposta da API (opcional)
echo $response;
?>
