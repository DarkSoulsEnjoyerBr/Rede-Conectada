&lt;?php
/**
 * api/register_event.php
 * API para inscrever usuário em evento (via AJAX)
 * Método: POST
 * Parâmetros: evento_id (requer login)
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../models/Inscricao.php';

// Verifica se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Você precisa estar logado']);
    exit;
}

// Apenas aceita requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['erro' => 'Método não permitido']);
    exit;
}

// Obtém o ID do evento do POST
$evento_id = isset($_POST['evento_id']) ? (int)$_POST['evento_id'] : 0;

// Valida se evento_id foi fornecido
if ($evento_id <= 0) {
    echo json_encode(['erro' => 'Evento não fornecido']);
    exit;
}

// Obtém ID do usuário da sessão
$usuario_id = $_SESSION['usuario_id'];

// Cria instância do model Inscricao
$inscricao = new Inscricao();

// Tenta inscrever o usuário
$resultado = $inscricao->inscrever($usuario_id, $evento_id);

// Retorna resultado
if ($resultado['sucesso']) {
    echo json_encode([
        'sucesso' => true,
        'mensagem' => $resultado['mensagem']
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => $resultado['mensagem']
    ]);
}

?&gt;
