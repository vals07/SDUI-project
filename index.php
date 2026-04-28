<?php


header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');

if (file_exists(__DIR__ . '/config/config.php')) {
    require_once __DIR__ . '/config/config.php';
}

require_once __DIR__ . '/ihome/vendor/autoload.php';

try {
    $path = 'ihome/';
   
    if (!$connection) {
        echo 'no database connection';
    }
	else {
        header('Content-Type:application/json');

        $menu = $_SERVER["REQUEST_URI"];

        if (substr($menu, -1) <> '/') {
            $menu = $menu . '/';
        }
        $menu = explode("/", $menu);

        // exec api method
        require_once(__DIR__ . '/ihome/classes/autoload.php');
        try {
            include($path . $menu[2] . '.php');
        } catch (ApiReturnException $e) {
            $error_message = $e->getMessage();
            $error = 0;
            $error_code = $e->getErrorCode();
        } catch (ApiException $e) {
            $error_message = $e->getMessage();
            $error = 1;
            $error_code = $e->getErrorCode();
        }

        $res['command'] = $menu[2] . '->' . $menu[3];
        $res['error'] = $error;
        if ($error === 1) {
            $res['error_code'] = $error_code ?? 'unknown';
        }

        $res['message'] = $error_message;
        $res['data'] = $result_data ?? null;

        if ($not_json != 1) {
            header('Content-Type:application/json');
        }
        echo json_encode($res);
    }
}
catch (Throwable $e) {
    $result_data = [
            'command' => $menu[2] . '->' . $menu[3],
            'error' => 1,
            'message' => API::MESSAGES[API::BAD_REQUEST],
            'data' => null
        ];
    
    echo json_encode($result_data);
}
finally {
    pg_close($connection);
}

?>
