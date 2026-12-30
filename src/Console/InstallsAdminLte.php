<?php

namespace Larastart\LaravelStaterkit\Console;

use Illuminate\Filesystem\Filesystem;

trait InstallsAdminLte
{
    /**
     * Install the AdminLTE Admin.
     *
     * @return int|null
     */
    public function installAdminLte()
    {
        $totalSteps = 8;

        $progressBar = $this->output->createProgressBar($totalSteps);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %message%');

        $progressBar->setMessage('Starting installation...');
        $progressBar->start();

        // Controllers...
        (new Filesystem)->ensureDirectoryExists(app_path('Http/Controllers'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/adminlte/app/Http/Controllers', app_path('Http/Controllers'));
        $progressBar->setMessage('Controllers installed...');
        $progressBar->advance();

        // Requests...
        (new Filesystem)->ensureDirectoryExists(app_path('Http/Requests'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/adminlte/app/Http/Requests', app_path('Http/Requests'));
        $progressBar->setMessage('Requests installing...');
        $progressBar->advance();

        // Views...
        (new Filesystem)->ensureDirectoryExists(resource_path('views'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/adminlte/resources/views', resource_path('views'));
        $progressBar->setMessage('Views installing...');
        $progressBar->advance();

        // Components...
        (new Filesystem)->ensureDirectoryExists(app_path('View/Components'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/adminlte/app/View/Components', app_path('View/Components'));
        $progressBar->setMessage('Components installing...');
        $progressBar->advance();

        // Routes...
        copy(__DIR__.'/../../stubs/adminlte/routes/web.php', base_path('routes/web.php'));
        copy(__DIR__.'/../../stubs/adminlte/routes/auth.php', base_path('routes/auth.php'));
        $progressBar->setMessage('Routes installing...');
        $progressBar->advance();

        // "Dashboard" Route...
        if (file_exists(resource_path('views/welcome.blade.php'))) {
            $this->replaceInFile('/home', '/dashboard', resource_path('views/welcome.blade.php'));
            $this->replaceInFile('Home', 'Dashboard', resource_path('views/welcome.blade.php'));
        }
        $progressBar->setMessage('Dashboard route installing...');
        $progressBar->advance();

        // Assets...
        $assets = [
            'dist',
            'plugins',
        ];
        foreach ($assets as $asset) {
            (new Filesystem)->ensureDirectoryExists(public_path($asset));
            (new Filesystem)->copyDirectory(__DIR__.'/../../stubs/adminlte/public/'.$asset, public_path($asset));
            $progressBar->setMessage('Assets installing...');
            $progressBar->advance();
        }
        $progressBar->setMessage('Finalizing...');
        $progressBar->finish();
        $this->line('');

        $this->components->info('AdminLTE installed successfully.');
    }
}
