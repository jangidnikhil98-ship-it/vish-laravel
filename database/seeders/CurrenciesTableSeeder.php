<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CurrenciesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('currencies')->insert([
            ['country_id' => 1, 'name' => 'US Dollar', 'code' => 'USD', 'precision' => 2, 'symbol' => '$', 'symbol_native' => '$', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 2, 'name' => 'Euro', 'code' => 'EUR', 'precision' => 2, 'symbol' => '€', 'symbol_native' => '€', 'symbol_first' => 1, 'decimal_mark' => ',', 'thousands_separator' => '.'],
            ['country_id' => 3, 'name' => 'British Pound', 'code' => 'GBP', 'precision' => 2, 'symbol' => '£', 'symbol_native' => '£', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 4, 'name' => 'Japanese Yen', 'code' => 'JPY', 'precision' => 0, 'symbol' => '¥', 'symbol_native' => '¥', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 5, 'name' => 'Swiss Franc', 'code' => 'CHF', 'precision' => 2, 'symbol' => 'Fr', 'symbol_native' => 'Fr', 'symbol_first' => 0, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 6, 'name' => 'Canadian Dollar', 'code' => 'CAD', 'precision' => 2, 'symbol' => '$', 'symbol_native' => '$', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 7, 'name' => 'Australian Dollar', 'code' => 'AUD', 'precision' => 2, 'symbol' => '$', 'symbol_native' => '$', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 8, 'name' => 'Indian Rupee', 'code' => 'INR', 'precision' => 2, 'symbol' => '₹', 'symbol_native' => '₹', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 9, 'name' => 'Chinese Yuan', 'code' => 'CNY', 'precision' => 2, 'symbol' => '¥', 'symbol_native' => '¥', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
            ['country_id' => 10, 'name' => 'Brazilian Real', 'code' => 'BRL', 'precision' => 2, 'symbol' => 'R$', 'symbol_native' => 'R$', 'symbol_first' => 1, 'decimal_mark' => '.', 'thousands_separator' => ','],
        ]);
    }
}
