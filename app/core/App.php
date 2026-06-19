<?php
// ==============================================================================
// SYSTEM ROUTING ENGINE (URL Parser)
// Memetakan URL menjadi: http://localhost/siakar/public/[Controller]/[Method]/[Params]
// ==============================================================================

class App {
    protected $controller = 'Auth'; // Controller default jika kosong
    protected $method = 'login';    // Method default jika kosong
    protected $params = [];

    public function __construct() {
        $url = $this->parseURL();
        
        // 1. Cek keberadaan file Controller berdasarkan indeks ke-0 url
        if(isset($url[0])) {
            if(file_exists('../app/controllers/' . ucfirst($url[0]) . '.php')) {
                $this->controller = ucfirst($url[0]);
                unset($url[0]);
            }
        }

        // Panggil controller yang terpilih
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Cek keberadaan method/fungsi di dalam controller tersebut pada indeks ke-1 url
        if(isset($url[1])) {
            if(method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3. Kelola sisa url sebagai parameter tambahan jika ada
        if(!empty($url)) {
            $this->params = array_values($url);
        }

        // Jalankan controller, method, dan kirim parameter jika ada
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    // Fungsi memilah string URL menjadi array
    public function parseURL() {
        if(isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}