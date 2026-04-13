&lt;?php
/**
 * models/Evento.php
 * Classe Model para gerenciar eventos
 */

class Evento {
    // Propriedades privadas
    private $conexao;
    private $tabela = 'eventos';

    /**
     * Construtor - inicializa a conexão
     */
    public function __construct() {
        $this->conexao = Database::getInstance();
    }

    /**
     * Criar novo evento
     * @param array $dados Dados do evento
     * @return int ID do evento criado ou false
     */
    public function criar($dados) {
        // Sanitiza todos os dados
        $titulo = sanitizar($dados['titulo']);
        $descricao = sanitizar($dados['descricao']);
        $data_evento = sanitizar($dados['data_evento']);
        $hora_inicio = sanitizar($dados['hora_inicio']);
        $hora_fim = sanitizar($dados['hora_fim']);
        $local = sanitizar($dados['local']);
        $capacidade_maxima = (int)$dados['capacidade_maxima'];
        $preco_ingresso = (float)$dados['preco_ingresso'];
        $categoria_id = (int)$dados['categoria_id'];
        $criado_por = (int)$dados['criado_por'];

        // Valida campos obrigatórios
        if (empty($titulo) || empty($descricao) || empty($data_evento) || 
            empty($hora_inicio) || empty($hora_fim) || empty($local) || 
            $capacidade_maxima <= 0 || $categoria_id <= 0) {
            return false;
        }

        // Valida se a data não é no passado
        if (strtotime($data_evento) < strtotime(date('Y-m-d'))) {
            return false;
        }

        // Prepara a query SQL
        $sql = "INSERT INTO {$this->tabela} 
                (titulo, descricao, data_evento, hora_inicio, hora_fim, local, 
                 capacidade_maxima, preco_ingresso, categoria_id, criado_por) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Usa prepared statement para evitar SQL injection
        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param(
                'ssssssidi',
                $titulo, $descricao, $data_evento, $hora_inicio, $hora_fim,
                $local, $capacidade_maxima, $preco_ingresso, $categoria_id, $criado_por
            );

            if ($stmt->execute()) {
                $id = $stmt->insert_id;
                $stmt->close();
                return $id;
            }
            $stmt->close();
        }

        return false;
    }

    /**
     * Obter evento pelo ID
     * @param int $id ID do evento
     * @return array Dados do evento ou null
     */
    public function obterPorId($id) {
        $id = (int)$id;
        $sql = "SELECT e.*, c.nome as categoria_nome 
                FROM {$this->tabela} e
                LEFT JOIN categorias c ON e.categoria_id = c.id
                WHERE e.id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $evento = $resultado->fetch_assoc();
            $stmt->close();

            if ($evento) {
                // Conta o total de inscritos
                $evento['total_inscritos'] = $this->contarInscritos($id);
                $evento['vagas_disponiveis'] = $evento['capacidade_maxima'] - $evento['total_inscritos'];
            }

            return $evento;
        }

        return null;
    }

    /**
     * Listar todos os eventos ativos
     * @param bool $apenas_ativos Se true, retorna apenas eventos ativos
     * @param string $orderBy Campo para ordenação (padrão: data_evento)
     * @return array Array com os eventos
     */
    public function listar($apenas_ativos = true, $orderBy = 'data_evento ASC') {
        $sql = "SELECT e.*, c.nome as categoria_nome 
                FROM {$this->tabela} e
                LEFT JOIN categorias c ON e.categoria_id = c.id";

        // Filtra apenas eventos ativos se especificado
        if ($apenas_ativos) {
            $sql .= " WHERE e.ativo = TRUE AND e.data_evento >= CURDATE()";
        }

        $sql .= " ORDER BY e.{$orderBy}";

        $resultado = $this->conexao->query($sql);

        if ($resultado) {
            $eventos = $resultado->fetch_all(MYSQLI_ASSOC);

            // Para cada evento, calcula vagas disponíveis
            foreach ($eventos as &$evento) {
                $evento['total_inscritos'] = $this->contarInscritos($evento['id']);
                $evento['vagas_disponiveis'] = $evento['capacidade_maxima'] - $evento['total_inscritos'];
            }

            return $eventos;
        }

        return [];
    }

    /**
     * Listar eventos de uma categoria
     * @param int $categoria_id ID da categoria
     * @return array Array com os eventos da categoria
     */
    public function listarPorCategoria($categoria_id) {
        $categoria_id = (int)$categoria_id;
        $sql = "SELECT e.*, c.nome as categoria_nome 
                FROM {$this->tabela} e
                LEFT JOIN categorias c ON e.categoria_id = c.id
                WHERE e.categoria_id = ? AND e.ativo = TRUE AND e.data_evento >= CURDATE()
                ORDER BY e.data_evento ASC";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $categoria_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $eventos = $resultado->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            // Calcula vagas para cada evento
            foreach ($eventos as &$evento) {
                $evento['total_inscritos'] = $this->contarInscritos($evento['id']);
                $evento['vagas_disponiveis'] = $evento['capacidade_maxima'] - $evento['total_inscritos'];
            }

            return $eventos;
        }

        return [];
    }

    /**
     * Atualizar evento
     * @param int $id ID do evento
     * @param array $dados Dados a atualizar
     * @return bool True se atualizado, false caso contrário
     */
    public function atualizar($id, $dados) {
        $id = (int)$id;

        // Sanitiza os dados
        $campos = [];
        $tipos = '';
        $parametros = [];

        if (isset($dados['titulo'])) {
            $campos[] = 'titulo = ?';
            $tipos .= 's';
            $parametros[] = sanitizar($dados['titulo']);
        }

        if (isset($dados['descricao'])) {
            $campos[] = 'descricao = ?';
            $tipos .= 's';
            $parametros[] = sanitizar($dados['descricao']);
        }

        if (isset($dados['data_evento'])) {
            $campos[] = 'data_evento = ?';
            $tipos .= 's';
            $parametros[] = sanitizar($dados['data_evento']);
        }

        if (isset($dados['hora_inicio'])) {
            $campos[] = 'hora_inicio = ?';
            $tipos .= 's';
            $parametros[] = sanitizar($dados['hora_inicio']);
        }

        if (isset($dados['hora_fim'])) {
            $campos[] = 'hora_fim = ?';
            $tipos .= 's';
            $parametros[] = sanitizar($dados['hora_fim']);
        }

        if (isset($dados['local'])) {
            $campos[] = 'local = ?';
            $tipos .= 's';
            $parametros[] = sanitizar($dados['local']);
        }

        if (isset($dados['capacidade_maxima'])) {
            $campos[] = 'capacidade_maxima = ?';
            $tipos .= 'i';
            $parametros[] = (int)$dados['capacidade_maxima'];
        }

        if (isset($dados['preco_ingresso'])) {
            $campos[] = 'preco_ingresso = ?';
            $tipos .= 'd';
            $parametros[] = (float)$dados['preco_ingresso'];
        }

        if (isset($dados['categoria_id'])) {
            $campos[] = 'categoria_id = ?';
            $tipos .= 'i';
            $parametros[] = (int)$dados['categoria_id'];
        }

        if (isset($dados['ativo'])) {
            $campos[] = 'ativo = ?';
            $tipos .= 'i';
            $parametros[] = (int)$dados['ativo'];
        }

        if (empty($campos)) {
            return false;
        }

        // Adiciona o ID no final
        $tipos .= 'i';
        $parametros[] = $id;

        $sql = "UPDATE {$this->tabela} SET " . implode(', ', $campos) . ", atualizado_em = NOW() WHERE id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param($tipos, ...$parametros);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        }

        return false;
    }

    /**
     * Deletar evento
     * @param int $id ID do evento
     * @return bool True se deletado, false caso contrário
     */
    public function deletar($id) {
        $id = (int)$id;
        $sql = "DELETE FROM {$this->tabela} WHERE id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $id);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        }

        return false;
    }

    /**
     * Contar inscritos em um evento
     * @param int $evento_id ID do evento
     * @return int Total de inscritos ativos
     */
    public function contarInscritos($evento_id) {
        $evento_id = (int)$evento_id;
        $sql = "SELECT COUNT(*) as total FROM inscricoes WHERE evento_id = ? AND status = 'ativa'";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $evento_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $row = $resultado->fetch_assoc();
            $stmt->close();
            return (int)$row['total'];
        }

        return 0;
    }

    /**
     * Verificar vagas disponíveis
     * @param int $evento_id ID do evento
     * @return int Número de vagas disponíveis (0 se lotado)
     */
    public function vagas($evento_id) {
        $evento = $this->obterPorId($evento_id);
        if ($evento) {
            return max(0, $evento['capacidade_maxima'] - $evento['total_inscritos']);
        }
        return 0;
    }

    /**
     * Contar total de eventos
     * @return int Total de eventos
     */
    public function contar() {
        $sql = "SELECT COUNT(*) as total FROM {$this->tabela} WHERE ativo = TRUE";
        $resultado = $this->conexao->query($sql);
        $row = $resultado->fetch_assoc();
        return (int)$row['total'];
    }
}

?&gt;
