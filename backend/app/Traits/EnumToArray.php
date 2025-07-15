<?php

namespace App\Traits;

trait EnumToArray
{
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function array(): array
    {
        return array_combine(self::values(), self::names());
    }

    public static function optionList(): array
    {
        return array_column(self::cases(), 'value');
    }
    public static function searchValue($value)
    {
        return array_search($value, self::optionList());
    }

    public static function allOptions()
    {
        $list = [];
        foreach(self::names() as $name){
            $list[] = constant("self::$name")->options();
        }
        return $list;
    }

    function findOptionById(int $id)
    {
        foreach (self::cases() as $case) {
            $options = $case->options();
            if ($options['id'] === $id) {
                return $case;
            }
        }
        return null; // Return null if no matching case is found
    }

    public static function getNameByValue(int $value): ?string
    {
        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case->name;
            }
        }
        return null;
    }
}
