<?php
/** @noinspection PhpMultipleClassDeclarationsInspection */

class ApiException extends Exception
{
    private int|string|null $error_code;

    public function __construct(string $message = "", int $code = 0, Throwable|null $previous = null, int|string|null $error_code = null)
    {
        parent::__construct($message, $code, $previous);
        $this->error_code = $error_code;
    }

    public function getErrorCode(): int|string|null
    {
        return $this->error_code;
    }

    public function withErrorCode(string|int $error_code): self
    {
        $this->error_code = $error_code;
        return $this;
    }
}
