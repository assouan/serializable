<?php

declare(strict_types=1);

namespace A;

trait SerializableTrait
{
    public function jsonSerialize() : array
    {
        return $this->to_array();
    }

    public static function from_json(string $json) : static
    {
        return static::from_object(json_decode($json, flags:\JSON_THROW_ON_ERROR));
    }

    public static function from_object(object $object) : static
    {
        return static::from_array((array) $object);
    }
}
