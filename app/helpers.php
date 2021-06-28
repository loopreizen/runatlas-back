<?php

use Illuminate\Support\Str;
// Helpers function page
if (!function_exists('social_url')) {
    function social_url($platform = "facebook")
    {
        if (empty(config("company.$platform"))) {
            return false;
        }

        return "https://$platform.com/" . config("company.$platform");
    }
}

if (!function_exists('icon')) {
    function icon($icon)
    {
        $i = str_replace("'", "", $icon);
        $i = str_replace('"', "", $i);

        $packs = explode('-', $i);
        switch (strtolower($packs[0])) {
            case 'h':
                $pack = 'gih.svg';
                break;

            case 'ft':
                $pack = 'gift.svg';
                break;

            case 'ra':
                $pack = 'rai.svg';
                break;

            default:
                $pack = 'gib.svg';
                break;
        }
        return '<svg class="gi" fill="none" stroke="none"><use href="' . asset("/images/icons/{$pack}#{$i}") . '" xlink:href="' . asset("/images/icons/{$pack}#{$i}") . '" /></svg>';
    }
}

if (!function_exists('get_last')) {
    function get_last($delimiter, $string)
    {
        return strtolower(collect(explode($delimiter, $string))->last());
    }
}

if (!function_exists('get_first')) {
    function get_first($delimiter, $string)
    {
        return strtolower(collect(explode($delimiter, $string))->first());
    }
}

if (!function_exists('checkbox')) {
    function checkbox($val)
    {
        return ($val === 'on' || $val === 'y' || $val === 'yes' || $val === '1' || $val === true);
    }
}

if (!function_exists('get_price')) {
    function get_price($bib, $hotel, $airport = NULL)
    {
        $price = $bib + $hotel;
        if (!is_null($airport)) {
            $price = $price + $airport;
        }
        return number_format($price, 2, ',', '');
    }
}

if (!function_exists('hotel_price')) {
    function hotel_price($adult_price, $adults, $child_price, $children)
    {
        $price_adult = (float)$adult_price * $adults;
        $price_child = (float)$child_price * $children;

        return number_format($price_adult + $price_child, 2, ',', '');
    }
}

if (!function_exists('hotel_price_raw')) {
    function hotel_price_raw($adult_price, $adults, $child_price, $children)
    {
        $price_adult = (float)$adult_price * $adults;
        $price_child = (float)$child_price * $children;

        return (float)$price_adult + $price_child;
    }
}

if (!function_exists('price')) {
    function price($prices, $comma = false)
    {
        if (!is_array($prices)) {
            $prices = array($prices);
        }

        $total = (float)0;
        foreach ($prices as $price) {
            $total = $total + (floatval($price));
        }

        return $comma ? number_format($total, 2, ',', '') : number_format($total, 2, '.', '');
    }
}

if (!function_exists('insurance_property')) {
    function insurance_property($class, $prop)
    {
        if (!is_null($class) && !empty($class)) {
            return property_exists($class, $prop) ? $class->$prop : false;
        }

        return false;
    }
}

if (!function_exists('get_insurance_price')) {
    function get_insurance_price($type, $value)
    {
        switch ($type) {
            case 'travel':
                return round(number_format(floatval($value) * 2.5, 2), 2);
                break;

            case 'cancellation':
                if (!is_array($value)) {
                    throw new Exception("variable value needs to be an array", 1);
                }

                $price = 0;
                foreach ($value as $sub) {
                    $price = $price + $sub;
                }
                return number_format(round(floatval($price * 0.055) * 1.21, 2), 2);
                break;

            case 'injury':
                if (!is_array($value)) {
                    throw new Exception("variable value needs to be an array", 1);
                }
                $price = 0;
                foreach ($value as $sub) {
                    $price = $price + $sub;
                }
                return number_format(round(floatval($price * 0.01) * 1.21, 2), 2);
                break;
        }
    }
}

if(!function_exists('csvToArray'))
{
    function csvToArray($filename = "", $delimiter = ","): ?array
    {
        if (!file_exists($filename) || !is_readable($filename)) {
            echo "$filename not found.. Did you upload it to the server?";
            return false;
        }

        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (!$header)
                    $header = $row;
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }

        return $data;
    }
}

if(!function_exists('lib_model')){
    function lib_model($model)
    {
        $pieces = explode('-', Str::kebab(get_last('\\', $model)));
        for ($i = 0; $i < count($pieces); $i++) {
            $pieces[$i] = Str::plural($pieces[$i]);
        }

        return implode('-', $pieces);
    }
}

if (!function_exists('is_odd')) {
    function is_odd($num)
    {
        return (($num % 2) !== 0);
    }
}

if (!function_exists('is_even')) {
    function is_even($num)
    {
        return (($num % 2) === 0);
    }
}

if (!function_exists('object_image_exists')){
    function object_image_exists($object, $prop)
    {
        return (!is_null($object) && property_exists($object, $prop) && $object->{$prop} !== "0");
    }
}

if(!function_exists('words')){
    /**
     * Limit the number of words in a string.
     *
     * @param  string  $value
     * @param  int     $words
     * @param  string  $end
     * @return string
     */
    function words($value, $words = 100, $end = "..."){
        return \Illuminate\Support\Str::words($value, $words, $end);
    }
}

/**
 * Calculate and return the VAT included price
 * @param double $price the price where the VAT will be calculated over
 * @param double $vat the percentage of the VAT to be calculated
 * @return double 
 */
if (!function_exists('vat')) {
    function vat($price, $vat)
    {
        return (float)price($price * $vat);
    }
}

/**
 * Function to check if the property is set in object, or else fetch it form env file.
 * Return FALSE on failure
 * @param mixed $profile the profile to be searched
 * @param string $prop the property to be found
 * @return string
 */
if (!function_exists('profile_property')) {
    function profile_property($object, $prop)
    {
        if (is_object($object)) {
            chill();
        }
        if (property_exists($object, $prop)) {
            return $object->$prop;
        } elseif (config()->has("{$object}.{$prop}")) {
            return config("{$object}.{$prop}");
        } else {
            throw new Exception("The property '$prop' is not fond in object '$object', nor is it found in the config files..");
        }
    }
}

/**
 * Function to return parsed date
 * @param string $str 
 * @return \Carbon\Carbon::parse
 */
if (!function_exists('cpdate')) {
    function cpdate($str)
    {
        return \Carbon\Carbon::parse($str);
    }
}


/**
 * Function to do nothing at all.
 *  @return void
 */
if (!function_exists('chill')) {
    function chill()
    {
        return do_nothing();
    }
}

/**
 * Function to do nothing at all.
 *  @return void
 */
if (!function_exists('relax')) {
    function relax()
    {
        return do_nothing();
    }
}

/**
 * Function to do nothing at all.
 *  @return void
 */
if (!function_exists('do_nothing')) {
    function do_nothing()
    {
        return;
    }
}
