&lt;?php
/**
 * models/Inscricao.php
 * Classe Model para gerenciar inscrições em eventos
 */

class Inscricao {
    // Propriedades privadas
    private $conexao;
    private $tabela = 'inscricoes';

    /**
     * Construtor - inicializa a conexão
     */
    public function __construct() {
        $this->conexao = Database::getInstance();
    }

    /**
     * Inscrever usuário em evento
     * Verifica: se já está inscrito e se há vagas disponíveis
     * @param int $usuario_id ID do usuário
     * @param int $evento_id ID do evento
     * @return array Array com 'sucesso' e 'mensagem'
     */
    public function inscrever($usuario_id, $evento_id) {
        $usuario_id = (int)$usuario_id;
        $evento_id = (int)$evento_id;

        // Verifica se usuário existe
        $sql_usuario = "SELECT id FROM usuarios WHERE id = ?";
        $stmt = $this->conexao->prepare($sql_usuario);
        $stmt->bind_param('i', $usuario_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $stmt->close();
            return ['sucesso' => false, 'mensagem' => 'Usuário não encontrado'];
        }
        $stmt->close();

        // Verifica se evento existe
        $sql_evento = "SELECT capacidade_maxima FROM eventos WHERE id = ?";
        $stmt = $this->conexao->prepare($sql_evento);
        $stmt->bind_param('i', $evento_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) {
            $stmt->close();
            return ['sucesso' => false, 'mensagem' => 'Evento não encontrado'];
        }
        $evento = $resultado->fetch_assoc();
        $stmt->close();

        // Verifica se usuário já está inscrito neste evento
        $sql_verificar = "SELECT id FROM {$this->tabela} WHERE usuario_id = ? AND evento_id = ? AND status = 'ativa'";
        $stmt = $this->conexao->prepare($sql_verificar);
        $stmt->bind_param('ii', $usuario_id, $evento_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $stmt->close();
            return ['sucesso' => false, 'mensagem' => 'Você já está inscrito neste evento'];
        }
        $stmt->close();

        // Conta quantos inscritos já tem
        $sql_contar = "SELECT COUNT(*) as total FROM {$this->tabela} WHERE evento_id = ? AND status = 'ativa'";
        $stmt = $this->conexao->prepare($sql_contar);
        $stmt->bind_param('i', $evento_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_assoc();
        $stmt->close();

        // Verifica se há vagas disponíveis
        if ($row['total'] >= $evento['capacidade_maxima']) {
            return ['sucesso' => false, 'mensagem' => 'Este evento atingiu sua capacidade máxima de vagas'];
        }

        // Insere a inscrição
        $sql = "INSERT INTO {$this->tabela} (usuario_id, evento_id, status) VALUES (?, ?, 'ativa')";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bind_param('ii', $usuario_id, $evento_id);

        if ($stmt->execute()) {
            $stmt->close();
            return ['sucesso' => true, 'mensagem' => 'Inscrição realizada com sucesso'];
        }

        $stmt->close();
        return ['sucesso' => false, 'mensagem' => 'Erro ao realizar inscrição'];
    }

    /**
     * Cancelar inscrição
     * @param int $usuario_id ID do usuário
     * @param int $evento_id ID do evento
     * @return bool True se cancelado, false caso contrário
     */
    public function cancelar($usuario_id, $evento_id) {
        $usuario_id = (int)$usuario_id;
        $evento_id = (int)$evento_id;

        // Muda o status para cancelada em vez de deletar
        $sql = "UPDATE {$this->tabela} SET status = 'cancelada' WHERE usuario_id = ? AND evento_id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('ii', $usuario_id, $evento_id);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        }

        return false;
    }

    /**
     * Obter inscrição
     * @param int $usuario_id ID do usuário
     * @param int $evento_id ID do evento
     * @return array Dados da inscrição ou null
     */
    public function obter($usuario_id, $evento_id) {
        $usuario_id = (int)$usuario_id;
        $evento_id = (int)$evento_id;

        $sql = "SELECT i.*, e.titulo as evento_titulo, u.nome as usuario_nome 
                FROM {$this->tabela} i
                LEFT JOIN eventos e ON i.evento_id = e.id
                LEFT JOIN usuarios u ON i.usuario_id = u.id
                WHERE i.usuario_id = ? AND i.evento_id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('ii', $usuario_id, $evento_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $inscricao = $resultado->fetch_assoc();
            $stmt->close();
            return $inscricao;
        }

        return null;
    }

    /**
     * Listar inscrições de um usuário
     * @param int $usuario_id ID do usuário
     * @param bool $apenas_ativas Se true, retorna apenas ativas
     * @return array Array com as inscrições
     */
    public function listarDoUsuario($usuario_id, $apenas_ativas = true) {
        $usuario_id = (int)$usuario_id;

        $sql = "SELECT i.id, i.data_inscricao, e.id as evento_id, e.titulo, e.data_evento, e.hora_inicio, 
                        e.hora_fim, e.local, e.preco_ingresso, c.nome as categoria_nome
                FROM {$this->tabela} i
                INNER JOIN eventos e ON i.evento_id = e.id
                LEFT JOIN categorias c ON e.categoria_id = c.id
                WHERE i.usuario_id = ?";

        if ($apenas_ativas) {
            $sql .= " AND i.status = 'ativa'";
        }

        $sql .= " ORDER BY e.data_evento ASC";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $usuario_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $inscricoes = $resultado->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $inscricoes;
        }

        return [];
    }

    /**
     * Listar inscritos em um evento
     * @param int $evento_id ID do evento
     * @return array Array com os inscritos
     */
    public function listarInscritos($evento_id) {
        $evento_id = (int)$evento_id;

        $sql = "SELECT i.id, i.data_inscricao, i.presente, u.id as usuario_id, u.nome, u.email, u.tipo_usuario
                FROM {$this->tabela} i
                INNER JOIN usuarios u ON i.usuario_id = u.id
                WHERE i.evento_id = ? AND i.status = 'ativa'
                ORDER BY i.data_inscricao ASC";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $evento_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $inscritos = $resultado->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $inscritos;
        }

        return [];
    }

    /**
     * Marcar presença
     * @param int $usuario_id ID do usuário
     * @param int $evento_id ID do evento
     * @param bool $presente True para presente, false para ausente
     * @return bool True se atualizado, false caso contrário
     */
    public function marcarPresenca($usuario_id, $evento_id, $presente = true) {
        $usuario_id = (int)$usuario_id;
        $evento_id = (int)$evento_id;
        $presente = (bool)$presente ? 1 : 0;

        $sql = "UPDATE {$this->tabela} SET presente = ? WHERE usuario_id = ? AND evento_id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('iii', $presente, $usuario_id, $evento_id);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        }

        return false;
    }

    /**
     * Contar inscrições de um usuário
     * @param int $usuario_id ID do usuário
     * @return int Total de inscrições ativas
     */
    public function contar($usuario_id) {
        $usuario_id = (int)$usuario_id;

        $sql = "SELECT COUNT(*) as total FROM {$this->tabela} WHERE usuario_id = ? AND status = 'ativa'";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $usuario_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $row = $resultado->fetch_assoc();
            $stmt->close();
            return (int)$row['total'];
        }

        return 0;
    }

    /**
     * Verificar se usuário está inscrito em um evento
     * @param int $usuario_id ID do usuário
     * @param int $evento_id ID do evento
     * @return bool True se inscrito, false caso contrário
     */
    public function jaInscrito($usuario_id, $evento_id) {
        $usuario_id = (int)$usuario_id;
        $evento_id = (int)$evento_id;

        $sql = "SELECT id FROM {$this->tabela} WHERE usuario_id = ? AND evento_id = ? AND status = 'ativa' LIMIT 1";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('ii', $usuario_id, $evento_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $existe = $resultado->num_rows > 0;
            $stmt->close();
            return $existe;
        }

        return false;
    }
}

?&gt;
