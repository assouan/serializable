<?php

declare(strict_types=1);

namespace A;

interface Serializable extends \JsonSerializable
{
    public function to_array() : array;

    public static function from_json(string $json) : static;

    public static function from_array(array $data) : static;

    public static function from_object(object $object) : static;
}
