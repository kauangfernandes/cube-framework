<?php

namespace Bootstrap\Http;

use Closure;
use Bootstrap\Http\Request;
use Bootstrap\Http\Response;


/**
 * Classe Router para gerenciamento de rotas.
 */
class Route
{
    public function __construct() {}

    // Armazena as rotas registradas por método HTTP.
    protected static array $routes = ['GET' => [], 'POST' => [], 'DELETE' => [], 'PUT' => []];

    // Armazena temporariamente a rota atual durante o registro.
    protected static string $route = '';

    // Array (pilha) para armazenar os prefixos de grupo.
    private static array $prefix = [];

    // 
    private static array $middlewares = [];

    //
    private static string $lastMethod = '';

    /**
     * Registra uma rota HTTP GET.
     * Registra uma rota HTTP POST.
     * Registra uma rota HTTP DELETE.
     * Registra uma rota HTTP PUT.
     * @param string $route A URI da rota.
     * @param array|callable $action A ação a ser executada.
     */

    public static function get(string $route, array|callable $action)
    {

        // Formata a rota para garantir consistência.
        self::$route = self::simpleRoute($route, $aplyPrefix = true);
        $middleware = self::$middlewares;
        self::$routes['GET'][self::$route] = ["action" => $action, "middlewares" => $middleware];
        self::$lastMethod = 'GET';
        return new static;
    }

    public static function post(string $route, array|callable $action)
    {
        self::$route = self::simpleRoute($route, $aplyPrefix = true);
        $middleware = self::$middlewares;
        self::$routes['POST'][self::$route] = ["action" => $action, "middlewares" => $middleware];
        self::$lastMethod = 'POST';
        return new static;
    }

    public static function delete(string $route, array|callable $action)
    {
        self::$route = self::simpleRoute($route, $aplyPrefix = true);
        $middleware = self::$middlewares;
        self::$routes['DELETE'][self::$route] = ["action" => $action, "middlewares" => $middleware];
        self::$lastMethod = 'DELETE';
        return new static;
    }

    public static function put(string $route, array|callable $action)
    {
        self::$route = self::simpleRoute($route, $aplyPrefix = true);
        $middleware = self::$middlewares;
        self::$routes['PUT'][self::$route] = ["action" => $action, "middlewares" => $middleware];
        self::$lastMethod = 'PUT';
        return new static;
    }

    /**
     * Registra uma rota de API.
     * Adiciona o prefixo "api" à rota.
     * @return static Retorna a instância atual para encadeamento de métodos.
     */
    public static function api(){
        self::$prefix[] = "api";
        return new static;
    }


    /**
     * Formata a rota para garantir consistência.
     * @param string $route A rota a ser formatada.
     * @param bool $applyPrefix Indica se deve aplicar os prefixos de grupo.
     * @return string A rota formatada.
     */
    private static function simpleRoute(string $route, bool $applyPrefix = false): string
    {

        try {
            if ($applyPrefix) {
                if (!empty(self::$prefix)) {
                    $temp_route = "";

                    foreach (self::$prefix as $chave => $prefix) {
                        // Concatena o prefixo com a rota atual.
                        $temp_route = "{$temp_route}{$prefix}";

                        if ($prefix != "/") {
                            // Adiciona uma barra antes do prefixo, se não for a raiz.
                            $temp_route .= "/";
                        }

                        // Remove o último prefixo após aplicar.
                        array_pop(self::$prefix);
                    }

                    $route = "{$temp_route}{$route}";

                }
            }

            // Formatar route para lowercase.
            $route = strtolower($route);

            // Remove espaços em branco no início e no final da rota.
            $route = trim($route, '/');

            // Remove espaços em branco na rota.
            $route = preg_replace('/\s+/', '', $route);

            // Remove barras multiplas consecutivas.
            $route = preg_replace('/\/+/', '/', $route);

            // Verifica se a rota começa com uma barra, se não, adiciona.
            if (!str_starts_with($route, '/')) {
                $route = '/' . $route;
            }
        } catch (\Throwable $th) {
            throw $th;
        }

        return $route;
    }

    public static function middleware(array $middlewares): self
    {
        // Adiciona os middlewares ao array de middlewares.
        self::$middlewares = array_merge(self::$middlewares, $middlewares);

        // Retorna a instância atual para permitir encadeamento de métodos.
        return new static;
    }

    /**
     * Para demonstração: mostra as rotas registradas.
     * No seu framework, esta função seria responsável por despachar a rota.
     */
    public static function run()
    {
        if (file_exists(__DIR_APP__ . "routes/web/route.php")) {
            require_once __DIR_APP__ . "routes/web/route.php";
        }

        if (file_exists(__DIR_APP__ . "routes/api/route.php")) {
            require_once __DIR_APP__ . "routes/api/route.php";
        }

        echo "<pre>";
        print_r(self::$routes);
        echo "</pre>";
    }

    /**
     * Formata as rotas registradas.
     */

    public static function prefix(string $prefix): self
    {
        // Formata o prefixo da rota.
        $prefix = self::simpleRoute($prefix);

        // Adiciona o prefixo ao array de prefixos.
        array_push(self::$prefix, $prefix);

        // Retorna a instância atual para permitir encadeamento de métodos.
        return new static;
    }

    /**
     * @param Closure $callback A função anônima contendo as definições de rota do grupo.
     */
    public static function group(Closure|callable $callback)
    {
        // Executa a função de callback, onde as rotas serão definidas.
        call_user_func($callback);

        // Limpar array de prefixos após aplicar.
        // self::$prefix = ["/"];
        array_pop(self::$prefix);

        // Limpar array de middlewares após aplicar.
        self::$middlewares = [];

        // Retorna a instância atual para permitir encadeamento de métodos.
        return new static;
    }

    /**
     * 
     */
    public static function getRoutes(): array
    {
        return self::$routes;
    }

    /**
     * 
     */
    public function redirect(String $route, array $parametros = null)
    {
        return header("location: {$route}");
    }
}
