<?php

namespace App\Support;

/**
 * Team and club shirts. A team's shirt is stored as "colour-pattern", for example "claret-sleeves".
 * The colours and patterns are in resources/theme/shirts.json; resources/theme/shirts.js draws the pictures.
 */
class Shirt
{
    protected static $data;

    public static function data()
    {
        return static::$data ?? static::$data = json_decode(file_get_contents(resource_path('theme/shirts.json')), true);
    }

    public static function all()
    {
        $all = [];

        foreach (array_keys(static::data()['colours']) as $colour) {
            foreach (array_keys(static::data()['patterns']) as $pattern) {
                $all[] = $colour.'-'.$pattern;
            }
        }

        return $all;
    }

    public static function isValid($shirt)
    {
        return is_string($shirt) && in_array($shirt, static::all(), true);
    }

    /**
     * The shirt of a team that has not chosen one. Teams created one after another look different.
     */
    public static function defaultFor($id)
    {
        $colours = array_keys(static::data()['colours']);
        $patterns = array_keys(static::data()['patterns']);
        $id = max(0, (int) $id - 1);
        $colour = $id % count($colours);

        return $colours[$colour].'-'.$patterns[($colour + intdiv($id, count($colours))) % count($patterns)];
    }

    /**
     * The colours of a shirt: p and s on the shirt, deep for buttons, field for large areas, on for text on field.
     */
    public static function colours($shirt)
    {
        return static::data()['colours'][explode('-', $shirt)[0]] ?? reset(static::data()['colours']);
    }

    public static function url($shirt)
    {
        return asset('theme/shirts/'.$shirt.'.svg');
    }

    public static function clubUrl($code)
    {
        $code = strtoupper((string) $code);
        $code = static::data()['aliases'][$code] ?? $code;

        return asset('theme/shirts/clubs/'.(isset(static::data()['clubs'][$code]) ? $code : 'other').'.svg');
    }
}
