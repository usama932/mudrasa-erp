<?php

namespace Modules\SchoolManagement\Providers;

use App\Enums\Hooks\AdminFilterHook;
use App\Enums\Hooks\AuthFilterHook;
use App\Models\User;
use App\Support\Facades\Hook;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\SchoolManagement\Models\FeePayment;
use Modules\SchoolManagement\Models\Teacher;
use Modules\SchoolManagement\Services\ModuleService;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class SchoolManagementServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'SchoolManagement';

    protected string $nameLower = 'schoolmanagement';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerModuleVendor();
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->name, config('modules.paths.generator.migration.path', 'database/migrations')));

        // Bootstrap module services (menu, permissions, etc.)
        $this->app->booted(function () {
            $this->app->make(ModuleService::class)->bootstrap();
        });

        $this->protectUsersWithRecords();
    }

    /**
     * Deleting a user removes, through the database, the fee lines they collected
     * and their teacher record. Refuse instead: such staff are made inactive.
     */
    protected function protectUsersWithRecords(): void
    {
        User::deleting(function (User $user) {
            if (FeePayment::where('collected_by', $user->id)->exists() || Teacher::where('user_id', $user->id)->exists()) {
                throw new HttpResponseException(back()->with('error', bi('This user has collected fees or is a teacher, so deleting would erase those records. Make them inactive under Staff instead.')));
            }
        });
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $helperFile = __DIR__ . '/../../app/Helpers/bilingual.php';
        if (file_exists($helperFile)) {
            require_once $helperFile;
        }

        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(LivewireServiceProvider::class);

        // The module has a public website at "/", so core must not send "/" to /admin.
        // Core checks this in AppServiceProvider::boot(), so add it before any provider boots.
        $this->app->booting(function () {
            Hook::addFilter(AdminFilterHook::ADMIN_SITE_ONLY, fn () => false);

            // "/" is the website now: after login (or sign-up) staff go to the admin dashboard instead.
            $toDashboard = fn ($path) => in_array(rtrim((string) $path, '/'), ['', rtrim(url('/'), '/')], true) ? '/admin' : $path;
            Hook::addFilter(AuthFilterHook::LOGIN_REDIRECT_PATH, $toDashboard);
            Hook::addFilter(AuthFilterHook::REGISTER_REDIRECT_PATH, $toDashboard);
        });
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->nameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->nameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->name, config('modules.paths.generator.lang.path', 'lang')), $this->nameLower);
            $this->loadJsonTranslationsFrom(module_path($this->name, config('modules.paths.generator.lang.path', 'lang')));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $relativeConfigPath = config('modules.paths.generator.config.path');
        $configPath = module_path($this->name, $relativeConfigPath);

        if (is_dir($configPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($configPath));

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $relativePath = str_replace($configPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $configKey = $this->nameLower . '.' . str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $relativePath);
                    $key = ($relativePath === 'config.php') ? $this->nameLower : $configKey;

                    $this->publishes([$file->getPathname() => config_path($relativePath)], 'config');
                    $this->mergeConfigFrom($file->getPathname(), $key);
                }
            }
        }
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->nameLower);
        $sourcePath = module_path($this->name, config('modules.paths.generator.views.path', 'resources/views'));

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->nameLower);

        $componentNamespace = $this->module_namespace($this->name, $this->app_path(config('modules.paths.generator.component-class.path')));
        Blade::componentNamespace($componentNamespace, $this->nameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    /**
     * Load the module's own vendor autoloader (self-contained module packages).
     */
    protected function registerModuleVendor(): void
    {
        $vendorAutoload = __DIR__ . '/../../vendor/autoload.php';
        if (file_exists($vendorAutoload)) {
            require_once $vendorAutoload;
        }
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->nameLower)) {
                $paths[] = $path.'/modules/'.$this->nameLower;
            }
        }

        return $paths;
    }
}
