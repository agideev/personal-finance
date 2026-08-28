<?php

class Router {
    private static array $routes = [];
    private static $notFoundHandler = null;
    private static array $middlewareStack = []; // new

    /**
     * Adiciona uma rota
     * @param string $method  GET, POST, etc
     * @param string $route   Ex: /categorias/update/{id}  |  /posts/{id?}/{slug?}
     * @param string|callable $callback "Controller@method" ou função
     * @param array  $middlewares nomes de funções ou "Classe@metodo"
     */
    public static function add(string $method, string $route, $callback, array $middlewares = []): void {
        // Merge group middlewares with route-specific ones
        $allMiddlewares = array_merge(self::$middlewareStack, $middlewares);
        self::$routes[] = [
            'method'      => strtoupper($method),
            'route'       => self::normalize($route),
            'callback'    => $callback,
            'middlewares' => $allMiddlewares
        ];
    }

    /**
     * Agrupa rotas sob um ou mais middlewares
     * @param string|array $middleware Nome(s) do(s) middleware(s)
     * @param callable $callback Função que contém as chamadas Router::add()
     */
    public static function middleware($middleware, callable $callback): void {
        $middlewares = is_array($middleware) ? $middleware : [$middleware];
        $count = count($middlewares);
        // Push each middleware onto the stack
        foreach ($middlewares as $mw) {
            self::$middlewareStack[] = $mw;
        }
        // Execute the callback (routes added here will inherit these middlewares)
        $callback();
        // Pop them back off
        for ($i = 0; $i < $count; $i++) {
            array_pop(self::$middlewareStack);
        }
    }

    public static function setNotFound($callback): void {
        self::$notFoundHandler = $callback;
    }

    /**
     * Retorna a URI/rota atual acessada pela requisição (com barra inicial)
     */
    public static function current(): string {
        $url = isset($_GET['url']) ? self::normalize($_GET['url']) : '';
        return '/' . $url;
    }

    public static function run(): void {
        // Captura URL "limpa" enviada pelo .htaccess para ?url=...
        $url = isset($_GET['url']) ? self::normalize($_GET['url']) : '';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Fallback: HEAD deve comportar-se como GET
        if ($method === 'HEAD') $method = 'GET';

        foreach (self::$routes as $r) {
            if ($method !== $r['method']) continue;

            [$regex, $paramNames] = self::compile($r['route']);

            if (preg_match($regex, $url, $matches)) {
                // $matches[0] é a string inteira; parâmetros começam em 1
                array_shift($matches);

                // Monta parâmetros na mesma ordem dos placeholders
                $params = [];
                foreach ($paramNames as $i => $name) {
                    $params[$name] = $matches[$i] ?? null;
                }

                // Middlewares
                foreach ($r['middlewares'] as $mw) {
                    if (is_string($mw)) {
                        $result = null;
                        if (function_exists($mw)) {
                            $result = call_user_func_array($mw, array_values($params));
                        } elseif (strpos($mw, '@') !== false) {
                            [$class, $methodName] = explode('@', $mw, 2);
                            if (class_exists($class) && method_exists($class, $methodName)) {
                                $result = call_user_func_array([$class, $methodName], array_values($params));
                            } else {
                                throw new Exception("Middleware $mw não existe.");
                            }
                        } else {
                            throw new Exception("Middleware $mw não é válido.");
                        }
                        if ($result === false) {
                            return; // interrompe o fluxo da rota
                        }
                    } elseif (is_callable($mw)) {
                        if (call_user_func_array($mw, array_values($params)) === false) {
                            return;
                        }
                    }
                }

                // Callback principal
                if (is_string($r['callback']) && strpos($r['callback'], '@') !== false) {
                    [$class, $methodName] = explode('@', $r['callback'], 2);
                    if (class_exists($class) && method_exists($class, $methodName)) {
                        call_user_func_array([new $class, $methodName], array_values($params));
                    } else {
                        throw new Exception("Controller ou método não encontrado: {$r['callback']}");
                    }
                } else {
                    call_user_func_array($r['callback'], array_values($params));
                }
                return;
            }
        }

        // 404
        http_response_code(404);
        if (self::$notFoundHandler) {
            call_user_func(self::$notFoundHandler);
        } else {
            // View::render('errors.404', ['title' => "Página não encontrada"]);
            die('Pagina nao encotrada');
        }
    }

    /** Normaliza caminhos removendo barras nas pontas e espaços */
    private static function normalize(string $path): string {
        return trim(trim($path), '/');
    }

    /**
     * Compila a rota para regex e devolve [regex, nomesDosParametros]
     *
     * Regras:
     * - {id}   => segmento OBRIGATÓRIO
     * - {id?}  => segmento OPCIONAL, a BARRA que o antecede também fica opcional
     * Limitação: parâmetros opcionais funcionam melhor no fim da rota.
     */
    private static function compile(string $route): array {
        $paramNames = [];
        $regex = '';
        $offset = 0;

        // Encontra todos os tokens {name} ou {name?}
        if (preg_match_all('#\{([a-zA-Z_][a-zA-Z0-9_]*)(\?)?\}#', $route, $m, PREG_OFFSET_CAPTURE)) {
            foreach ($m[0] as $idx => $match) {
                $token      = $match[0];
                $pos        = $match[1];
                $name       = $m[1][$idx][0];
                $isOptional = $m[2][$idx][0] === '?';

                // Parte estática antes do token
                $static = substr($route, $offset, $pos - $offset);
                // Se a parte estática terminar com '/', vamos incluí-la no grupo opcional quando for opcional
                $staticEndsWithSlash = (substr($static, -1) === '/');

                if ($isOptional && $staticEndsWithSlash) {
                    // remove a '/' do fim da parte estática para movê-la para dentro do grupo opcional
                    $static = substr($static, 0, -1);
                    $regex .= preg_quote($static, '#') . '(?:/([^/]+))?';
                } else {
                    $regex .= preg_quote($static, '#');
                    $regex .= $isOptional ? '([^/]+)?' : '([^/]+)';
                }

                $paramNames[] = $name;
                $offset = $pos + strlen($token);
            }
        }

        // Parte estática restante
        $tail = substr($route, $offset);
        $regex .= preg_quote($tail, '#');

        // Âncoras
        $regex = '#^' . $regex . '$#';

        return [$regex, $paramNames];
    }
}
