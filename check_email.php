&lt;?php
/**
 * api/check_email.php
 * API para verificar disponibilidade de email (via AJAX)
 * Método: POST
 * Parâmetros: email
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../models/Usuario.php';

// Apenas aceita requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['erro' => 'Método não permitido']);
    exit;
}

// Obtém o email do POST
$email = isset($_POST['email']) ? sanitizar($_POST['email']) : '';

// Valida se email foi fornecido
if (empty($email)) {
    echo json_encode(['erro' => 'Email não fornecido']);
    exit;
}

// Valida formato do email
if (!validarEmail($email)) {
    echo json_encode(['valido' => false, 'disponivel' => false, 'mensagem' => 'Email inválido']);
    exit;
}

// Cria instância do model Usuario
$usuario = new Usuario();

// Verifica se email já existe
$existe = $usuario->emailExiste($email);

if ($existe) {
    echo json_encode([
        'valido' => true,
        'disponivel' => false,
        'mensagem' => 'Este email já está cadastrado'
    ]);
} else {
    echo json_encode([
        'valido' => true,
        'disponivel' => true,
        'mensagem' => 'Email disponível para cadastro'
    ]);
}

?&gt;
