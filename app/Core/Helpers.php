<?php

/* ==========================================================================
   1. NAVEGAÇÃO, URLS E ASSETS
   ========================================================================== */

if (!function_exists('csrf')) {
    function csrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $token = htmlspecialchars(
            $_SESSION['csrf_token'],
            ENT_QUOTES,
            'UTF-8'
        );

        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool
    {
        return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
            && hash_equals(
                $_SESSION['csrf_token'],
                $_POST['csrf_token']
            );
    }
}

function post(?array $fields = null): array
{
    if (!csrf_verify()) {
        response(false, 'Token CSRF inválido.', [], 419);
    }

    $data = $_POST;

    foreach ($data as $key => $value) {
        if (is_string($value)) {
            $data[$key] = trim($value);
        }
    }

    if ($fields === null) {
        return $data;
    }

    return array_intersect_key($data, array_flip($fields));
}

if (!function_exists('url')) {
    /**
     * Retorna a URL base do sistema combinada com o caminho informado.
     */
    function url(string $path = ''): string
    {
        $baseUrl = rtrim($_ENV['APP_URL'] ?? '', '/');
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('assets')) {
    /**
     * Retorna a URL completa para arquivos estáticos (CSS, JS, imagens).
     */
    function assets(string $path = ''): string
    {
        return url('app/assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('components')) {
    /**
     * Retorna a URL completa para arquivos estáticos (CSS, JS, imagens).
    */
    function components($file = '')
    {
        return require "app/Views/components/{$file}.php";
    }
}

if (!function_exists('redirect')) {
    /**
     * Redireciona para uma URL interna do sistema.
     */
    function redirect(string $path = ''): void
    {
        header("Location: " . url($path));
        exit;
    }
}

/* ==========================================================================
   2. RENDERIZAÇÃO DE VIEWS (BLADE)
   ========================================================================== */

if (!function_exists('view')) {
    /**
     * Renderiza uma view.
     *
     * @param string $view Nome da view
     * @param array $data Dados passados para a view
     */
    function view(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);

        // 1. Inicia o buffer de saída e carrega a view específica
        ob_start();
        require "app/Views/{$view}.php";
        $content = ob_get_clean();

        // 2. Carrega o layout principal contendo a variável $content
        require "app/Views/layouts/{$layout}.php";
    }
}

/* ==========================================================================
   4. APIS, RESPOSTAS E ROTEAMENTO
   ========================================================================== */

if (!function_exists('response')) {
    function response(
        bool $success,
        string $message,
        array $data = [],
        int $code = 200,
        ?string $redirect = null
    ): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        $response = [];

        // Se for sucesso, retorna 'message'
        if ($success) {
            $response['message'] = $message;
        } else {
            // Se for erro, retorna 'error'
            $response['error'] = $message;
        }

        // Adiciona redirect se houver
        if ($redirect) {
            $response['redirect'] = $redirect;
        }

        // Adiciona dados adicionais apenas se não estiver vazio
        if (!empty($data)) {
            $response['data'] = $data;
        }

        echo json_encode($response);
        exit;
    }
}
   
if (!function_exists('loadRoutesRecursively')) {
    /**
     * Carrega recursivamente todos os arquivos PHP de um diretório de rotas.
     * 
     * @param string $directory Caminho da pasta
     */
    function loadRoutesRecursively(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $iterator = new RecursiveDirectoryIterator($directory);
        $recursiveIterator = new RecursiveIteratorIterator($iterator);

        foreach ($recursiveIterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                require_once $file->getPathname();
            }
        }
    }
}


/**
 * Realiza o upload de um arquivo gerando um nome aleatório.
 *
 * @param string $name Parâmetro vindo de $_FILES['name']
 * @param string $customPath Caminho do diretório de destino (padrão: 'app/assets/uploads/')
 * @param array $allowedExtensions Extensões permitidas (ex: ['jpg', 'png', 'jpeg', 'webp'])
 * @return string|false Retorna o caminho relativo do arquivo salvo ou false em caso de erro
 */

function upload(
    string $name,
    string $customPath = 'storage/uploads/',
    array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp']
): string|false {
    if (!isset($_FILES[$name])) {
        return false;
    }

    $file = $_FILES[$name];

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $customPath = trim($customPath, '/') . '/';
    $uploadDir = BASE_DIR . '/' . $customPath;

    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return false;
        }
    }

    $fileExtension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    $allowedExtensions = array_map(
        'strtolower',
        $allowedExtensions
    );

    if (!in_array($fileExtension, $allowedExtensions, true)) {
        return false;
    }

    $randomName = bin2hex(random_bytes(16)) . '.' . $fileExtension;

    $destination = $uploadDir . $randomName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return false;
    }

    return $customPath . $randomName;
}

function hasFileSubmitted(string $inputName): bool {
    return isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK;
}

function removeFile(string $path): bool {

    $uploadDir = BASE_DIR . '/' . $path;


    // Verifica se o caminho existe e se é de fato um arquivo
    if (file_exists($uploadDir) && is_file($uploadDir)) {
        return unlink($uploadDir);
    }

    return false;
}





function slug(string $text): string
{
    $text = trim($text);

    // Converte caracteres acentuados para seus equivalentes ASCII
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);

    // Converte para minúsculas
    $text = strtolower($text);

    // Substitui qualquer sequência que não seja letra ou número por "-"
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);

    // Remove "-" do início e do final
    return trim($text, '-');
}



/**
 * Gera um resumo do conteúdo com limite de caracteres
 *
 * @param string $content Conteúdo completo
 * @param int $limit Número máximo de caracteres (padrão: 200)
 * @param string $ellipsis Texto para indicar continuação (padrão: '…')
 * @return string Resumo do conteúdo com ellipsis
 */
function summarizeContent($content, $limit = 200, $ellipsis = '…')
{
    // Remove tags HTML
    $cleanContent = strip_tags($content);

    // Remove espaços extras no início e fim
    $cleanContent = trim($cleanContent);

    // Verifica se o conteúdo ultrapassa o limite
    if (mb_strlen($cleanContent) > $limit) {
        // Corta o texto no limite, respeitando palavras completas
        $preview = mb_substr($cleanContent, 0, $limit);

        // Encontra o último espaço para não cortar palavras no meio
        $lastSpace = mb_strrpos($preview, ' ');

        if ($lastSpace !== false) {
            $preview = mb_substr($preview, 0, $lastSpace);
        }

        return htmlspecialchars($preview) . $ellipsis;
    }

    return htmlspecialchars($cleanContent);
}


/**
 * Função para renderizar e organizar os dados de var_dump de forma legível
 * 
 * @param mixed $data Dados a serem exibidos
 * @param bool $return Se true, retorna o HTML em vez de imprimir
 * @return string|void
 */
function renderDump($data, $return = false)
{
    // Captura a saída do var_dump
    ob_start();
    var_dump($data);
    $output = ob_get_clean();

    // Organiza e formata a saída
    $output = preg_replace('/\]\=\>\n\s+/', '] => ', $output);
    $output = preg_replace('/string\(\d+\)\s+/', '', $output);
    $output = preg_replace('/int\(\d+\)\s+/', '', $output);
    $output = preg_replace('/float\(\d+(\.\d+)?\)\s+/', '', $output);
    $output = preg_replace('/bool\((true|false)\)\s+/', '$1', $output);
    $output = preg_replace('/array\(\d+\)\s+/', '', $output);
    $output = preg_replace('/NULL/', 'null', $output);
    
    // Remove os números de referência
    $output = preg_replace('/#\d+/', '', $output);
    
    // Adiciona cores e formatação
    $output = htmlspecialchars($output, ENT_QUOTES, 'UTF-8');
    
    // Estiliza a saída
    $html = '<div style="background: #1e1e1e; color: #d4d4d4; padding: 20px; border-radius: 8px; font-family: \'Courier New\', monospace; font-size: 14px; line-height: 1.6; overflow-x: auto; margin: 10px 0; border-left: 4px solid #007acc;">';
    $html .= '<pre style="margin: 0; white-space: pre-wrap; word-wrap: break-word;">';
    $html .= $output;
    $html .= '</pre>';
    $html .= '</div>';

    if ($return) {
        return $html;
    }
    
    echo $html;
    die();
}



/**
 * Cria a mensagem e guarda na sessão.
 *
 * @param string $type Tipo da mensagem ('success'/'sucesso', 'error'/'erro', 'warning'/'aviso')
 * @param string $text O conteúdo da mensagem
 */
function setmessage($type, $text) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'text' => $text
    ];
}

/**
 * Retorna os dados da mensagem (incluindo a cor) e a apaga da sessão.
 *
 * @return array|null Retorna ['type' => ..., 'text' => ..., 'color' => ...] ou null.
 */

function message(): ?string
{
    if (!isset($_SESSION['flash_message'])) {
        return null;
    }

    $message = $_SESSION['flash_message'];
    $type = strtolower($message['type'] ?? '');
    $text = htmlspecialchars($message['text'] ?? '', ENT_QUOTES, 'UTF-8');

    unset($_SESSION['flash_message']);

    $configs = [
        'success' => [
            'class' => 'bg-gradient-to-br from-emerald-50/95 via-green-50/90 to-teal-50/95 border-emerald-200/80 text-emerald-900 shadow-emerald-500/10',
            'icon_class' => 'bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600 text-white shadow-emerald-500/30',
            'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
            'title' => 'Sucesso'
        ],
        'sucesso' => [
            'class' => 'bg-gradient-to-br from-emerald-50/95 via-green-50/90 to-teal-50/95 border-emerald-200/80 text-emerald-900 shadow-emerald-500/10',
            'icon_class' => 'bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600 text-white shadow-emerald-500/30',
            'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
            'title' => 'Sucesso'
        ],
        'error' => [
            'class' => 'bg-gradient-to-br from-rose-50/95 via-red-50/90 to-rose-50/95 border-rose-200/80 text-rose-900 shadow-rose-500/10',
            'icon_class' => 'bg-gradient-to-br from-red-500 via-rose-600 to-red-700 text-white shadow-rose-500/30',
            'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>',
            'title' => 'Erro'
        ],
        'erro' => [
            'class' => 'bg-gradient-to-br from-rose-50/95 via-red-50/90 to-rose-50/95 border-rose-200/80 text-rose-900 shadow-rose-500/10',
            'icon_class' => 'bg-gradient-to-br from-red-500 via-rose-600 to-red-700 text-white shadow-rose-500/30',
            'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>',
            'title' => 'Erro'
        ],
        'warning' => [
            'class' => 'bg-gradient-to-br from-amber-50/95 via-yellow-50/90 to-orange-50/95 border-amber-200/80 text-amber-900 shadow-amber-500/10',
            'icon_class' => 'bg-gradient-to-br from-amber-400 via-orange-500 to-amber-600 text-white shadow-amber-500/30',
            'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z" /></svg>',
            'title' => 'Aviso'
        ],
        'aviso' => [
            'class' => 'bg-gradient-to-br from-amber-50/95 via-yellow-50/90 to-orange-50/95 border-amber-200/80 text-amber-900 shadow-amber-500/10',
            'icon_class' => 'bg-gradient-to-br from-amber-400 via-orange-500 to-amber-600 text-white shadow-amber-500/30',
            'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z" /></svg>',
            'title' => 'Aviso'
        ],
    ];

    $default = [
        'class' => 'bg-gradient-to-br from-sky-50/95 via-blue-50/90 to-indigo-50/95 border-sky-200/80 text-sky-900 shadow-sky-500/10',
        'icon_class' => 'bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-600 text-white shadow-sky-500/30',
        'icon'  => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>',
        'title' => 'Informação'
    ];

    $config = $configs[$type] ?? $default;

    return <<<HTML
    <div class="relative overflow-hidden flex items-start gap-3 w-full mb-4 p-4 rounded-2xl border backdrop-blur-sm shadow-lg {$config['class']}"
         role="alert" data-flash-message>
        <!-- Detalhe decorativo (bolha) -->
        <div class="absolute -top-8 -right-8 w-24 h-24 rounded-full bg-white/40 blur-2xl pointer-events-none"></div>
        <div class="absolute -bottom-8 -left-8 w-24 h-24 rounded-full bg-white/30 blur-2xl pointer-events-none"></div>

        <!-- Ícone em container premium -->
        <div class="relative z-10 flex-shrink-0 w-10 h-10 rounded-xl {$config['icon_class']} shadow-md
                    flex items-center justify-center">
            {$config['icon']}
        </div>

        <!-- Conteúdo -->
        <div class="relative z-10 flex-1 min-w-0">
            <p class="text-xs font-bold uppercase tracking-wider opacity-70 mb-0.5">{$config['title']}</p>
            <p class="text-sm font-medium leading-relaxed">{$text}</p>
        </div>

        <!-- Botão fechar -->
        <button type="button"
                onclick="this.closest('[data-flash-message]').remove()"
                class="relative z-10 flex-shrink-0 p-1.5 rounded-lg opacity-50 hover:opacity-100
                       hover:bg-black/5 active:scale-90 transition-all duration-200"
                aria-label="Fechar mensagem">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    HTML;
}
?>
