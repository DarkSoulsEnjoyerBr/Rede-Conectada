&lt;?php
/**
 * config.php
 * Arquivo de configuração da aplicação
 * Contém as credenciais do banco de dados e constantes globais
 */

// ========================================
// Configurações do Banco de Dados
// ========================================

// Host do servidor MySQL
define('DB_HOST', 'localhost');

// Usuário do MySQL
define('DB_USER', 'root');

// Senha do MySQL (deixe vazio se não houver senha)
define('DB_PASS', '');

// Nome do banco de dados
define('DB_NAME', 'rede_conectada');

// Porta do MySQL (padrão: 3306)
define('DB_PORT', 3306);

// ========================================
// Configurações da Aplicação
// ========================================

// URL base da aplicação
define('BASE_URL', 'http://localhost/Atividade/');

// Diretório raiz
define('ROOT_DIR', dirname(__FILE__));

// Timezone padrão
date_default_timezone_set('America/Sao_Paulo');

// ========================================
// Inicializar Sessão
// ========================================

// Inicia a sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========================================
// Classe de Conexão com o Banco de Dados
// ========================================

class Database {
    // Propriedade para armazenar a conexão
    private static $connection = null;

    /**
     * Conectar ao banco de dados
     * Retorna a conexão mysqli
     */
    public static function connect() {
        // Se já existe conexão, retorna ela
        if (self::$connection !== null) {
            return self::$connection;
        }

        // Cria uma nova conexão
        self::$connection = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME,
            DB_PORT
        );

        // Verifica se houve erro na conexão
        if (self::$connection->connect_error) {
            die('Erro de conexão: ' . self::$connection->connect_error);
        }

        // Define o charset como UTF-8
        self::$connection->set_charset('utf8mb4');

        return self::$connection;
    }

    /**
     * Fechar a conexão
     */
    public static function disconnect() {
        if (self::$connection !== null) {
            self::$connection->close();
            self::$connection = null;
        }
    }

    /**
     * Obter a conexão atual
     */
    public static function getInstance() {
        return self::connect();
    }
}

// ========================================
// Função Auxiliar para Verificar Login
// ========================================

/**
 * Verifica se o usuário está logado
 * Redireciona para login se não estiver
 */
function verificarLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ' . BASE_URL . 'index.php?acao=login');
        exit;
    }
}

/**
 * Verifica se o usuário é administrador
 * Redireciona se não for admin
 */
function verificarAdmin() {
    verificarLogin();
    if ($_SESSION['tipo_usuario'] !== 'admin') {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

/**
 * Faz logout do usuário
 */
function fazerLogout() {
    session_destroy();
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

// ========================================
// Função Auxiliar para Sanitização
// ========================================

/**
 * Sanitiza string para evitar SQL Injection
 * @param string $string String a ser sanitizada
 * @return string String sanitizada
 */
function sanitizar($string) {
    $conexao = Database::getInstance();
    return $conexao->real_escape_string(trim(strip_tags($string)));
}

/**
 * Valida um email
 * @param string $email Email a validar
 * @return bool True se válido, false caso contrário
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

?&gt;
