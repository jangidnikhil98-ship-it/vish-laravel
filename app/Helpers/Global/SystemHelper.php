<?php
  
use App\Models\Currency;

if (! function_exists('includeFilesInFolder')) {
    /**
     * Loops through a folder and requires all PHP files
     * Searches sub-directories as well.
     *
     * @param $folder
     */
    function includeFilesInFolder($folder)
    {
        try {
            $rdi = new RecursiveDirectoryIterator($folder);
            $it = new RecursiveIteratorIterator($rdi);

            while ($it->valid()) {
                if (! $it->isDot() && $it->isFile() && $it->isReadable() && $it->current()->getExtension() === 'php') {
                    require $it->key();
                }

                $it->next();
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
}

if (! function_exists('includeRouteFiles')) {

    /**
     * @param $folder
     */
    function includeRouteFiles($folder)
    {
        includeFilesInFolder($folder);
    }
}


if (! function_exists('get_currency_symbol')) {
    function get_currency_symbol($code)
    {
        // Fetch the currency record based on the currency code
        $currency = Currency::where('code', $code)->first();

        // Return the symbol if found, else return an empty string
        return $currency ? $currency->symbol : '';
    }
}

if (! function_exists('get_order_shipping')) {
    function get_order_shipping($order_id)
    {
       return \App\Models\OrderItems::where('order_id', $order_id)->sum('shipping_cost');
    }
}
