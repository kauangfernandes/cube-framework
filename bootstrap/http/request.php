<?php

namespace Bootstrap\Http;

/**
 * A classe Request encapsula todas as informações da requisição HTTP de entrada,
 * usando atributos e métodos estáticos.
 * Deve ser inicializada uma única vez por requisição com o método init().
 */
class Request
{
    public function __construct(
        private string $uri = "",
        private string $method = "",
        private mixed $headers = [],
        private mixed $query = [],
        private mixed $body = []
    ) {
        $this->uri = self::getUri();
        $this->method = self::getMethod();
        $this->headers = self::getHeaders();
        $this->query = self::getQuery();
        $this->body = self::getBody();
    }


    /**
     * 
     */
    public static function run() {
        return new Request(uri: self::getUri(), method: self::getMethod(), headers: self::getHeaders(), query: self::getQuery(), body: self::getBody());
    }

    /**
     * Retorna a URI da requisição.
     * @return string
     */
    public static function getUri() {
        return self::formatUri($_SERVER['REQUEST_URI']);
    }

    /**
     * Retorna o método HTTP da requisição.
     * @return string
     */
    public static function getMethod() {
        return $_SERVER['REQUEST_METHOD'];
    }

    /**
     * Retorna todos os headers da requisição.
     * @return array
     */
    public static function getHeaders(): array|bool
    {
        return getallheaders();
    }

    /**
     * Retorna o valor de um header específico.
     * @param string $key O nome do header.
     * @return string|null
     */
    public static function getHeader($key)
    {
        return self::$headers[$key] ?? null;
    }

    /**
     * Retorna todos os parâmetros da query string.
     * @return array
     */
    public static function getQuery()
    {
        return $_GET;
    }

    /**
     * Retorna o valor de um parâmetro de query específico.
     * @param string $key O nome do parâmetro.
     * @return string|null
     */
    public static function getQueryParam($key)
    {
        return self::$query[$key] ?? null;
    }

    /**
     * Retorna todos os dados do corpo da requisição (POST, PUT, etc.).
     * @return array
     */
    public static function getBody()
    {
        return json_decode(file_get_contents('php://input'), true) ?? $_POST;
    }

    /**
     * Retorna o valor de um campo específico do corpo da requisição.
     * @param string $key O nome do campo.
     * @return string|null
     */
    public static function getBodyParam($key)
    {
        return self::$body[$key] ?? null;
    }


    private static function formatUri(string $uri): string
    {
        // Formatar uri para lowercase.
        $uri = strtolower($uri);

        // Remove espaços em branco no início e no final da rota.
        $uri = strtok($_SERVER['REQUEST_URI'], '?');

        // Remove espaços em branco no início e no final da rota.
        $uri = trim($uri, '/');

        // Normaliza a rota para remover barras duplas.
        $uri = str_replace('//', '/', $uri);

        // Adiciona uma barra antes do prefixo, se não for a raiz.
        $uri = '/'.$uri;

        return $uri;
    }
}
