<?php
// TipazaTours/app/Router.php

class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve() {
        // الحصول على المسار المطلوب وتجريده من query string
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        // إزالة بادئة المجلد
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $basePath = str_replace('/index.php', '', $scriptName);
        if (strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }

        if (empty($path)) {
            $path = '/';
        }

        $method = $_SERVER['REQUEST_METHOD'];

        $callback = null;
        $params = [];

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $handler) {
                // تحويل المسار المسجل إلى تعبير نمطي (regex)
                // مثال: /tours/{id} -> #^/tours/(\d+)$#
                $pattern = '#^' . preg_replace('/\{id\}/', '(\d+)', $route) . '$#';

                if (preg_match($pattern, $path, $matches)) {
                    $callback = $handler;
                    // استخراج المتغيرات (id) من نتيجة المطابقة
                    $params = array_slice($matches, 1);
                    break; // إيقاف البحث عند أول تطابق
                }
            }
        }
        
        if (is_array($callback)) {
        // إذا كان العنصر الأول عبارة عن سلسلة نصية، فهذا يعني أنه اسم كلاس.
        // قم بإنشاء كائن جديد من هذا الكلاس.
        if (is_string($callback[0])) {
            $callback[0] = new $callback[0]();
        }
            // استدعاء الدالة أو دالة المتحكم مع تمرير المتغيرات لها
            call_user_func_array($callback, $params);
        } else {
            http_response_code(404);
            // يمكنك إنشاء واجهة 404 مخصصة هنا
            require ROOT_PATH . '/app/views/errors/404.php';
        }
    }
}
?>