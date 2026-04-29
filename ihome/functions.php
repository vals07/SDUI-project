<?php

/*
 * Заглушки legacy-функций, используемых SDUI-модулем
 * Реализация находится в рабочем проекте
 */

/*
 * Функции по получению и валидации входящих параметров
 */
function getparam(string $name, int $lower = 0): mixed {
    // Тело метода
}

/**
 * Получает значение параметра через getparam($param). Если оно пустое, возвращает значение по умолчанию
 *
 * @param string $param Название параметра
 * @param mixed $default Значение по умолчанию
 */
function standart_getparam(string $param, mixed $default): mixed {
    // Тело метода
}

/**
 * Проверяет, является ли $param массивом целочисленных значений
 * Возвращает только элементы, которые являются целым числом
 *
 * @param mixed $param Значение, которое нужно проверить
 * @return int[]
 */
function validateParamArrayInt(mixed $param): array {
    // Тело метода
}

function crypt_rtsp(string $rtsp): string {
    // Тело метода
}

/*
 * Функции-адаптеры, возникшие при переходе проекта с PHP 7.4 на PHP 8.1
 */
function count_adapter(mixed $value, int $mode = COUNT_NORMAL): int {
    // Тело метода
}

function in_array_adapter(mixed $needle, mixed $haystack, bool $strict = false): bool {
    // Тело метода
}

function implode_adapter(string $separator, mixed $array): string {
    // Тело метода
}

?>
