<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use App\Payments\DemoPaymentGateway;
use App\Payments\IyzicoPaymentGateway;
use App\Payments\PaymentGateway;
use App\Services\CartService;
use App\Services\StorefrontCache;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, fn () => match (config('marketplace.payment_gateway')) {
            'demo' => new DemoPaymentGateway,
            'iyzico' => new IyzicoPaymentGateway(
                (string) config('services.iyzico.key'),
                (string) config('services.iyzico.secret'),
                (string) config('services.iyzico.base_url'),
            ),
            default => throw new InvalidArgumentException('Tanımsız ödeme sağlayıcısı: '.config('marketplace.payment_gateway')),
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureStorefront();

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)->by((string) $request->ip()));
    }

    private function configureStorefront(): void
    {
        // Misafir sepeti girişte (ve kayıtta) kullanıcı sepetine birleşir.
        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof User) {
                app(CartService::class)->mergeGuestCart($event->user);
            }
        });

        // Vitrini etkileyen bir kayıt değişince önbellek temizlenir.
        foreach ([Product::class, Category::class, Brand::class, Banner::class, Seller::class] as $model) {
            $model::saved(fn () => app(StorefrontCache::class)->flush());
            $model::deleted(fn () => app(StorefrontCache::class)->flush());
        }

        View::composer('components.shop', function ($view) {
            $view->with([
                'menu' => app(StorefrontCache::class)->categoryTree(),
                'cartCount' => app(CartService::class)->count(auth()->user()),
            ]);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(8)->letters()->numbers()
            : null,
        );
    }
}
