&lt;?php
/**
 * api/get_events.php
 * API para obter lista de eventos em JSON (via AJAX)
 * Método: GET
 * Parâmetros: categoria_id (opcional)
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../models/Evento.php';

// Apenas aceita requisições GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(400);
    echo json_encode(['erro' => 'Método não permitido']);
    exit;
}

// Cria instância do model Evento
$evento = new Evento();

// Verifica se categoria foi especificada
$categoria_id = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;

if ($categoria_id > 0) {
    // Obtém eventos de uma categoria específica
    $eventos = $evento->listarPorCategoria($categoria_id);
} else {
    // Obtém todos os eventos ativos
    $eventos = $evento->listar(true, 'data_evento ASC');
}

// Retorna os eventos em JSON
echo json_encode([
    'sucesso' => true,
    'total' => count($eventos),
    'eventos' => $eventos
]);

?&gt;
