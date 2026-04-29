<?php

/**
 * Содержит ручки по работе с Фабрикой
 */

$instructionsPageStrategyRegistry = new \Msf\Instructions\Infrastructure\InstructionsPageStrategyRegistry();

$page = getparam('page');
$token = getparam('token');

if ($page == false || $token == false) {
    API::throwInvalidRequestParams();
}

$pageStrategy = $instructionsPageStrategyRegistry->get((string) $page);
if ($pageStrategy === null) {
    API::throwBadRequest();
}

switch ($menu[3] ?? '') {
    case 'instructions': { // Возвращает инструкции для "отрисовки фабрики" на стороне фронта: фильтры, данные, методы работы с данными
        $result_data = $pageStrategy->buildInstructionsResponse((string) $token);
        
        break;
    }
    case 'get-table': {	// Возращает только данные для фабрики без остальных данных, что приходят в ручке interface/instructions
        $result_data = $pageStrategy->buildGetTableResponse((string) $token);
        
        break;
    }
    default: {
        API::throwBadRequest();
    }
}

API::setNoErrors();

?>
