<?php
    namespace Bootstrap\Http;

    class Response {

        public function __construct (
            private mixed $content = null,
            private int $statusCode = 200,
            private string $contentType = 'text/plain',
            private array $headers = []
        ) {

        }

        public function __destruct () {}

        /**
         * 
         */
        public function get (string $attribute = "", $key = ""){
            if(is_array($this->$attribute)){
                if(!empty($key)){
                    return $this->$attribute[$key];
                }
            }
            return $this->$attribute;
        }

        public function set (string $attribute = "", string|int $value = "", mixed $key = ""){
            if(is_array($this->$attribute)){
                if(!empty($key)){
                    return $this->$attribute[$key] = $value;
                }
            }
            return $this->$attribute = $value;
        }



        /**
         * Define uma resposta JSON.
         * @param array $data O array de dados a ser convertido para JSON.
         * @param int $statusCode O código de status HTTP.
         */
        public static function json(array $data, $statusCode = 200)
        {
            self::$statusCode = $statusCode;
            self::$headers['Content-Type'] = 'application/json';
            self::$content = json_encode($data);
        }

        /**
         * Define uma resposta HTML.
         * @param string $content O conteúdo HTML.
         * @param int $statusCode O código de status HTTP.
         */
        public static function html($content, $statusCode = 200)
        {
            self::$statusCode = $statusCode;
            self::$headers['Content-Type'] = 'text/html';
            self::$content = $content;
        }

        /**
         * Envia os headers e o conteúdo para o cliente.
         */
        public function send()
        {
            http_response_code($this->statusCode);

            foreach ($this->headers as $key => $value) {
                header("{$key}: {$value}");
            }

            return print $this->content;
        }
    }
?>