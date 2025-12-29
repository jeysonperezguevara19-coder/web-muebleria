<?php
// Datos
$token = 'apis-token-12297.LetECc1Q2Q7VSNE7HuvAz7oNRZNzXuZI';
$dni = $_POST['dni']; // El DNI se obtiene desde el formulario

// Iniciar llamada a API
$curl = curl_init();

// Buscar DNI
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.apis.net.pe/v2/reniec/dni?numero=' . $dni,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => 0,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 2,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Referer: https://apis.net.pe/consulta-dni-api',
        'Authorization: Bearer ' . $token
    ),
));

$response = curl_exec($curl);
curl_close($curl);

// Datos listos para usar
$persona = json_decode($response, true);

header('Content-Type: application/json');
if (isset($persona['nombres'])) {
    // Retornar el nombre completo
    echo json_encode([
        'nombres' => $persona['nombres'],
        'apellidoPaterno' => $persona['apellidoPaterno'],
        'apellidoMaterno' => $persona['apellidoMaterno']
    ]);
} elseif (isset($persona['error'])) {
    // Si hay un error, retornarlo
    echo json_encode(['error' => $persona['error']]);
} else {
    echo json_encode(['error' => 'No se encontró el DNI o la consulta falló.']);
}
?>
