<?php

class API {

    public const NO_ERROR = '';
    private const DATABASE_ERROR = 'Database error';
    public const UNKNOWN_ERROR = 'Unknown';
    public const ACCESS_DENIED = 'Access denied';
    public const NOT_KNOWN_METHOD = 'Not known method';
    public const BAD_REQUEST = 'Bad request';
    public const ACCESS_EXPIRED = 'Access expired';
    public const INVALID_PARAMS = 'Invalid params';
    public const METHOD_NOT_ALLOWED = 'Method not allowed';
    public const NO_CONTENT = 'Data not found';
    const NONE = 'none';

    public const MESSAGES = [
        self::NO_ERROR           => '',
        self::UNKNOWN_ERROR      => 'Неизвестная ошибка',
        self::ACCESS_DENIED      => 'Доступ запрещён',
        self::NOT_KNOWN_METHOD   => 'Неизвестный метод',
        self::BAD_REQUEST        => 'Неправильный запрос',
        self::ACCESS_EXPIRED     => 'Авторизуйтесь повторно',
        self::INVALID_PARAMS     => 'Не переданы обязательные параметры',
        self::METHOD_NOT_ALLOWED => 'Метод не поддерживается',
        self::NO_CONTENT         => 'Данных не найдено',
        self::NONE => ''
    ];

    public static function setNoErrors($message = ''): void {

        $GLOBALS['error'] = 0;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[self::NO_ERROR];
        $GLOBALS['error_code'] = self::NO_ERROR;
    }

    public static function methodNotAllowed(): void {

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = self::MESSAGES[self::METHOD_NOT_ALLOWED];
        $GLOBALS['error_code'] = self::METHOD_NOT_ALLOWED;
    }

    public static function accessExpired($message = null): void {

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[self::ACCESS_EXPIRED];
        $GLOBALS['error_code'] = self::ACCESS_EXPIRED;
    }

    public static function accessDenied($message = null): void {

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[self::ACCESS_DENIED];
        $GLOBALS['error_code'] = self::ACCESS_DENIED;
    }

    public static function invalidRequestParams($message = null): void {

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[self::INVALID_PARAMS];
        $GLOBALS['error_code'] = self::INVALID_PARAMS;
    }

    public static function badRequest($message = null): void {

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[self::BAD_REQUEST];
        $GLOBALS['error_code'] = self::BAD_REQUEST;
    }

    public static function unknownError($message = null): void {

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[self::UNKNOWN_ERROR];
        $GLOBALS['error_code'] = self::UNKNOWN_ERROR;
    }

    /**
     * @param string $code
     * @param string|null $message
     * @param bool $is_ujin_error
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throw(string $code = self::UNKNOWN_ERROR, string|null $message = null, bool $is_ujin_error = false, Throwable|null $previous = null): void {
        if ($is_ujin_error) {   //если throw вызывается в catch, то не надо делать ApiException, если ранее уже был сделан ApiException

            return;
        }

        $GLOBALS['error'] = 1;
        $GLOBALS['error_message'] = $message ?: self::MESSAGES[$code];
        $GLOBALS['error_code'] = $code;

        throw new ApiException($GLOBALS['error_message'], previous: $previous, error_code:  $code);
    }

    /**
     * @param null $message
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwInvalidRequestParams($message = null, Throwable|null $previous = null): void {

        throw new ApiException($message ?: self::MESSAGES[self::INVALID_PARAMS], previous: $previous, error_code: self::INVALID_PARAMS);
    }

    /**
     * @param null $message
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwAccessDenied($message = null, Throwable|null $previous = null): void {

        throw new ApiException($message ?: self::MESSAGES[self::ACCESS_DENIED], previous: $previous, error_code: self::ACCESS_DENIED);
    }

    /**
     * @param $message
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwUnknown($message = null, Throwable|null $previous = null): void {

        throw new ApiException($message ?: self::MESSAGES[self::UNKNOWN_ERROR], previous: $previous, error_code: self::UNKNOWN_ERROR);
    }


    /**
     * Исключение для раннего выхода из какого-либо метода.
     *
     * Исключения этого класса интерпретируются как успешные.
     *
     * @param null $message
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwBadRequest($message = null, Throwable|null $previous = null): void {

        throw new ApiException($message ?: self::MESSAGES[self::BAD_REQUEST], previous: $previous, error_code: self::BAD_REQUEST);
    }

    /**
     * Исключение для тех методов БМС, которые вызываются не сотрудником УК.
     *
     * Исключения этого класса интерпретируются как успешные.
     *
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwEmployeeOnlyAllowed(Throwable|null $previous = null): void {

        throw new ApiException('Метод может вызываться только от имени сотрудника УК', previous: $previous, error_code: self::ACCESS_DENIED);
    }

    /**
     * Исключение для тех методов, которые не могут использоваться сотрудником УК.
     *
     * Исключения этого класса интерпретируются как успешные.
     *
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwEmployeeNotAllowed(Throwable|null $previous = null): void {

        throw new ApiException('Метод не может вызываться от имени сотрудника УК', previous: $previous, error_code: self::ACCESS_DENIED);
    }

    /**
     * Исключение для раннего выхода из какого-либо метода.
     *
     * Исключения этого класса интерпретируются как успешные.
     *
     * @param $message
     * @return void
     * @throws ApiReturnException
     */
    public static function throwReturnException($message = null): void {

        throw new ApiReturnException($message ?: self::MESSAGES[self::NO_ERROR], error_code: self::NO_ERROR);
    }

    /**
     * @param null $message
     * @param Throwable|null $previous
     * @return void
     * @throws ApiException
     */
    public static function throwDatabase($message = null, Throwable|null $previous = null): void {

        throw new ApiException($message ?: self::MESSAGES[self::DATABASE_ERROR], previous: $previous, error_code: self::DATABASE_ERROR);
    }

}
