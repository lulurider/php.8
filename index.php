<?php
// If Composer deps aren't installed yet, show a clear message instead of a 500.
$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
    http_response_code(500);
    echo "<h3>Dependencies not installed</h3>";
    echo "<p>Run <code>composer install</code> inside this project folder:</p>";
    echo "<pre>cd /Applications/XAMPP/xamppfiles/htdocs/weeks\ncomposer install</pre>";
    exit;
}

require $autoload;
require 'app/controllers/employee_controller.php';

use Jenssegers\Blade\Blade;

$blade = new Blade('app/views', 'cache');

$data = handleEmployeeRequest();
echo $blade->render($data['view'], $data);
?>