<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Blade Directive @compactCurrency($amount)
        Blade::directive('compactCurrency', function ($expression) {
            return "<?php echo \App\Providers\AppServiceProvider::formatCompactCurrency($expression); ?>";
        });
    }

    public static function formatCompactCurrency($amount, $prefix = '₹'): string
    {
        $num = floatval($amount);
        if ($num >= 1000000000000) {
            $val = round($num / 1000000000000, 2);
            return $prefix . (fmod($val, 1) == 0 ? intval($val) : $val) . 'T';
        }
        if ($num >= 1000000000) {
            $val = round($num / 1000000000, 2);
            return $prefix . (fmod($val, 1) == 0 ? intval($val) : $val) . 'B';
        }
        if ($num >= 1000000) {
            $val = round($num / 1000000, 2);
            return $prefix . (fmod($val, 1) == 0 ? intval($val) : $val) . 'M';
        }
        if ($num >= 1000) {
            $val = round($num / 1000, 1);
            return $prefix . (fmod($val, 1) == 0 ? intval($val) : $val) . 'K';
        }
        return $prefix . number_format($num);
    }
}
