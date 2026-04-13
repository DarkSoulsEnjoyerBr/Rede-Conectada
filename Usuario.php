&lt;?php
/**
 * models/Usuario.php
 * Classe Model para gerenciar usuários
 */

class Usuario {
    // Propriedades privadas
    private $conexao;
    private $tabela = 'usuarios';

    /**
     * Construtor - inicializa a conexão
     */
    public function __construct() {
        $this->conexao = Database::getInstance();
    }

    /**
     * Criar novo usuário
     * @param string $nome Nome do usuário
     * @param string $email Email único
     * @param string $senha Senha em texto plano
     * @param string $tipo Tipo de usuário (admin ou participante)
     * @return bool True se criado, false caso contrário
     */
    public function criar($nome, $email, $senha, $tipo = 'participante') {
        // Valida o email
        if (!validarEmail($email)) {
            return false;
        }

        // Sanitiza os dados
        $nome = sanitizar($nome);
        $email = sanitizar($email);

        // Faz hash da senha usando bcrypt (algoritmo seguro)
        $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

        // Prepara a query SQL
        $sql = "INSERT INTO {$this->tabela} (nome, email, senha, tipo_usuario) 
                VALUES (?, ?, ?, ?)";

        // Usa prepared statement para evitar SQL injection
        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('ssss', $nome, $email, $senha_hash, $tipo);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        }

        return false;
    }

    /**
     * Obter usuário pelo ID
     * @param int $id ID do usuário
     * @return array Dados do usuário ou null
     */
    public function obterPorId($id) {
        $sql = "SELECT id, nome, email, tipo_usuario, ativo FROM {$this->tabela} WHERE id = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            $stmt->close();
            return $usuario;
        }

        return null;
    }

    /**
     * Obter usuário pelo email
     * @param string $email Email do usuário
     * @return array Dados do usuário ou null
     */
    public function obterPorEmail($email) {
        $email = sanitizar($email);
        $sql = "SELECT id, nome, email, tipo_usuario, ativo FROM {$this->tabela} WHERE email = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            $stmt->close();
            return $usuario;
        }

        return null;
    }

    /**
     * Autenticar usuário (login)
     * @param string $email Email do usuário
     * @param string $senha Senha em texto plano
     * @return array Dados do usuário ou null se falhar
     */
    public function autenticar($email, $senha) {
        $email = sanitizar($email);

        // Busca o usuário no banco com a senha HASH
        $sql = "SELECT id, nome, email, senha, tipo_usuario, ativo FROM {$this->tabela} WHERE email = ?";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            $stmt->close();

            // Se usuário não existe ou não está ativo, retorna null
            if (!$usuario || !$usuario['ativo']) {
                return null;
            }

            // Verifica se a senha está correta usando password_verify
            // Este é o método seguro para comparar senhas hashadas
            if (password_verify($senha, $usuario['senha'])) {
                // Remove a senha do array antes de retornar
                unset($usuario['senha']);
                return $usuario;
            }
        }

        return null;
    }

    /**
     * Atualizar dados do usuário
     * @param int $id ID do usuário
     * @param array $dados Dados a atualizar
     * @return bool True se atualizado, false caso contrário
     */
    public function atualizar($id, $dados) {
        $nome = isset($dados['nome']) ? sanitizar($dados['nome']) : null;
        $email = isset($dados['email']) ? sanitizar($dados['email']) : null;
        $tipo = isset($dados['tipo_usuario']) ? $dados['tipo_usuario'] : null;

        $campos = [];
        $tipos = '';
        $parametros = [];

        // Constrói a query dinamicamente
        if ($nome !== null) {
            $campos[] = 'nome = ?';
            $tipos .= 's';
            $parametros[] = $nome;
        }

        if ($email !== null && validarEmail($email)) {
            $campos[] = 'email = ?';
            $tipos .= 's';
            $parametros[] = $email;
        }

        if ($tipo !== null && in_array($tipo, ['admin', 'participante'])) {
            $campos[] = 'tipo_usuario = ?';
            $tipos .= 's';
            $parametros[] = $tipo;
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
     * Deletar usuário
     * @param int $id ID do usuário
     * @return bool True se deletado, false caso contrário
     */
    public function deletar($id) {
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
     * Verificar se email já existe
     * @param string $email Email a verificar
     * @return bool True se existe, false caso contrário
     */
    public function emailExiste($email) {
        $email = sanitizar($email);
        $sql = "SELECT id FROM {$this->tabela} WHERE email = ? LIMIT 1";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $existe = $resultado->num_rows > 0;
            $stmt->close();
            return $existe;
        }

        return false;
    }

    /**
     * Listar todos os usuários
     * @param string $tipo Filtrar por tipo ('admin', 'participante' ou null para todos)
     * @return array Array com todos os usuários
     */
    public function listar($tipo = null) {
        $sql = "SELECT id, nome, email, tipo_usuario, ativo, criado_em FROM {$this->tabela}";

        // Adiciona filtro se tipo foi especificado
        if ($tipo !== null) {
            $sql .= " WHERE tipo_usuario = ?";
        }

        $sql .= " ORDER BY criado_em DESC";

        if ($tipo !== null) {
            if ($stmt = $this->conexao->prepare($sql)) {
                $stmt->bind_param('s', $tipo);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $usuarios;
            }
        } else {
            $resultado = $this->conexao->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }

        return [];
    }

    /**
     * Contar total de usuários
     * @return int Total de usuários
     */
    public function contar() {
        $sql = "SELECT COUNT(*) as total FROM {$this->tabela}";
        $resultado = $this->conexao->query($sql);
        $row = $resultado->fetch_assoc();
        return $row['total'];
    }
}

?&gt;
