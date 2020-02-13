<?php 
// Helpers function page
function social_url($platform = "facebook"){
	if (empty(config("company.$platform"))) {
		return false;
	}

	return "https://$platform.com/".config("company.$platform");
}

function icon($icon){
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
    return '<svg class="gi" fill="none" stroke="none"><use href="'.asset("images/icons/{$pack}#{$i}").'" xlink:href="'.asset("images/icons/{$pack}#{$i}").'" /></svg>';
}

function get_last_lower($delimiter, $string)
{
    return strtolower(collect(explode($delimiter, $string))->last());
}

function get_last($delimiter, $string)
{
    return collect(explode($delimiter, $string))->last();
}

function get_first($delimiter, $string)
{
    return strtolower(collect(explode($delimiter, $string))->first());
}

function checkbox($val)
{
    return ($val === 'on' || $val === 'y' || $val === 'yes' || $val === '1' || $val === true);
}

function get_price($bib, $hotel, $airport = NULL){
    $price = $bib+$hotel;
    if (!is_null($airport)) {
        $price = $price + $airport;
    }
    return number_format($price, 2, ',', '');
}

function hotel_price($adult_price, $adults, $child_price, $children){
    $price_adult = (double)$adult_price*$adults;
    $price_child = (double)$child_price*$children;

    return number_format($price_adult+$price_child, 2, ',', '');
}

function hotel_price_raw($adult_price, $adults, $child_price, $children){
    $price_adult = (double)$adult_price*$adults;
    $price_child = (double)$child_price*$children;

    return (double)$price_adult+$price_child;
}

function price($prices, $comma = false)
{
    if (!is_array($prices)) {
        $prices = array($prices);
    }

    $total = (double)0;
    foreach ($prices as $price) {
        $total = $total + (floatval($price));
    }

    return $comma ? number_format($total, 2, ',', '') : number_format($total, 2, '.', '');
}

function insurance_property($class, $prop){
    if (!is_null($class) && !empty($class)) {
        return property_exists($class, $prop) ? $class->$prop : false ;
    }

    return false;
}

function get_insurance_price($type, $value)
{
    switch ($type) {
        case 'travel':
            return round(number_format(floatval($value)*2.5, 2), 2);
            break;

        case 'cancellation':
            if (!is_array($value)) {
                throw new Exception("variable value needs to be an array", 1);
            }

            $price = 0;
            foreach ($value as $sub) {
                $price = $price + $sub;
            }
            return number_format(round(floatval($price*0.055)*1.21, 2), 2);
            break;
        
        case 'injury':
            if (!is_array($value)) {
                throw new Exception("variable value needs to be an array", 1);
            }
            $price = 0;
            foreach ($value as $sub) {
                $price = $price + $sub;
            }
            return number_format(round(floatval($price*0.01)*1.21, 2), 2);
            break;
    }
}

function lib_model($model){
    $pieces = explode('-', \Str::kebab(get_last('\\', $model)));
    for ($i=0; $i < count($pieces); $i++) { 
        $pieces[$i] = \Str::plural($pieces[$i]);
    }
        
    return implode('-', $pieces);
}

/**
 * Calculate and return the VAT included price
 * @param double $price the price where the VAT will be calculated over
 * @param double $vat the percentage of the VAT to be calculated
 * @return double 
 */
function vat($price,$vat){
    return (double)price($price*$vat);
}

/**
 * Function to check if the property is set in object, or else fetch it form env file.
 * Return FALSE on failure
 * @param mixed $profile the profile to be searched
 * @param string $prop the property to be found
 * @return string
 */
function profile_property($object, $prop){
    if (is_object($object)) {
        chill();
    }
    if (property_exists($object, $prop)) {
        return $object->$prop;
    }elseif(config()->has("{$object}.{$prop}")){
        return $config("{$object}.{$prop}");
    }else{
        throw new Exception("The property '$prop' is not fond in object '$object', nor is it found in the config files..");
    }
}

/**
 * Function to do nothing at all.
 *  @return void
 */
function chill(){
    return do_nothing();
}

/**
 * Function to do nothing at all.
 *  @return void
 */
function relax(){
    return do_nothing();
}

/**
 * Function to do nothing at all.
 *  @return void
 */
function do_nothing(){
    return;
}