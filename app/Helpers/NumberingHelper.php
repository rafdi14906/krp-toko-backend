<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NumberingHelper
{
    /**
     * Generate formatted number based on pattern
     * Note: This method should be called within an existing database transaction
     *
     * @param string $pattern
     * @return string
     */
    public static function generate(string $moduleName, string $pattern): string
    {
        // Replace date placeholders
        $formatted = Str::of($pattern)
            ->replace('YY', now()->format('y'))
            ->replace('MM', now()->format('m'))
            ->__toString();

        // Find numbering placeholder
        preg_match('/(X+)$/', $formatted, $matches);

        if (empty($matches)) {
            return $formatted;
        }

        $placeholder = $matches[1];
        $prefix = str_replace($placeholder, '', $formatted);
        $digits = strlen($placeholder);

        // Lock and get the sequence
        $sequence = DB::table('module_numberings')
            ->where('module', $moduleName)
            ->where('prefix', $prefix)
            ->lockForUpdate()
            ->first();

        $nextNumber = 1;

        if ($sequence) {
            $nextNumber = $sequence->last_number + 1;
            DB::table('module_numberings')
            ->where('module', $moduleName)
                ->where('id', $sequence->id)
                ->update(['last_number' => $nextNumber]);
        } else {
            DB::table('module_numberings')->insert([
                'module' => $moduleName,
                'prefix' => $prefix,
                'last_number' => $nextNumber
            ]);
        }

        return $prefix . str_pad($nextNumber, $digits, '0', STR_PAD_LEFT);
    }
}