&lt;?php
/**
 * api/check_seats.php
 * API para verificar vagas disponíveis em um evento (via AJAX)
 * Método: POST
 * Parâmetros: evento_id
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../models/Evento.php';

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

// Cria instância do model Evento
$evento = new Evento();

// Obtém dados do evento
$evento_dados = $evento->obterPorId($evento_id);

if (!$evento_dados) {
    echo json_encode(['erro' => 'Evento não encontrado']);
    exit;
}

// Retorna informações de vagas
echo json_encode([
    'evento_id' => $evento_id,
    'titulo' => $evento_dados['titulo'],
    'capacidade_maxima' => $evento_dados['capacidade_maxima'],
    'total_inscritos' => $evento_dados['total_inscritos'],
    'vagas_disponiveis' => $evento_dados['vagas_disponiveis'],
    'lotado' => $evento_dados['vagas_disponiveis'] <= 0,
    'mensagem' => $evento_dados['vagas_disponiveis'] > 0 
        ? "Ainda há {$evento_dados['vagas_disponiveis']} vagas disponíveis"
        : 'Este evento está lotado'
]);

?&gt;
