<?php

namespace Larastart\LaravelStaterkit\Console;

use Illuminate\Filesystem\Filesystem;

trait InstallsTabler
{
    /**
     * Install the Tabler Admin.
     *
     * @return int|null
     */
    public function installTabler()
    {
        $totalSteps = 7;

        $progressBar = $this->output->createProgressBar($totalSteps);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %message%');

        $progressBar->setMessage('Starting installation...');
        $progressBar->start();

        // Controllers...
        (new Filesystem)->ensureDirectoryExists(app_path('Http/Controllers'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/tabler/app/Http/Controllers', app_path('Http/Controllers'));
        $progressBar->setMessage('Controllers installed...');
        $progressBar->advance();

        // Requests...
        (new Filesystem)->ensureDirectoryExists(app_path('Http/Requests'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/tabler/app/Http/Requests', app_path('Http/Requests'));
        $progressBar->setMessage('Requests installing...');
        $progressBar->advance();

        // Views...
        (new Filesystem)->ensureDirectoryExists(resource_path('views'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/tabler/resources/views', resource_path('views'));
        $progressBar->setMessage('Views installing...');
        $progressBar->advance();

        // Components...
        (new Filesystem)->ensureDirectoryExists(app_path('View/Components'));
        (new Filesystem)->copyDirectory(__DIR__ . '/../../stubs/tabler/app/View/Components', app_path('View/Components'));
        $progressBar->setMessage('Components installing...');
        $progressBar->advance();

        // Routes...
        copy(__DIR__.'/../../stubs/tabler/routes/web.php', base_path('routes/web.php'));
        copy(__DIR__.'/../../stubs/tabler/routes/auth.php', base_path('routes/auth.php'));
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
        (new Filesystem)->ensureDirectoryExists(public_path('dist'));
        (new Filesystem)->copyDirectory(__DIR__.'/../../stubs/tabler/public/dist', public_path('dist'));
        $progressBar->setMessage('Assets installing...');
        $progressBar->advance();

        $progressBar->setMessage('Finalizing...');
        $progressBar->finish();
        $this->line('');

        $this->components->info('Tabler installed successfully.');
    }
}
