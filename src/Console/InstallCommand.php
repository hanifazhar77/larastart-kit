<?php

namespace Larastart\LaravelStaterkit\Console;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Filesystem\Filesystem;

use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

use function Laravel\Prompts\select;

#[AsCommand(name: 'larastart:install')]
class InstallCommand extends Command implements PromptsForMissingInput
{
    use InstallsStislaAdmin, InstallsAdminLte, InstallsArchitectUi, InstallsTabler;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'larastart:install 
        {stack : The stack to install (stisla, adminlte, architectui, tabler)}
        {--pest : Indicate that Pest should be installed}
        {--composer=global : Absolute path to the Composer binary which should be used to install packages}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the Laravel Staterkit';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        if ($this->argument('stack') === 'stisla') {
            $this->installStislaAdmin();
            return 0;
        }

        if ($this->argument('stack') === 'adminlte') {
            $this->installAdminLte();
            return 0;
        }

        if ($this->argument('stack') === 'architectui') {
            $this->installArchitectUi();
            return 0;
        }

        if ($this->argument('stack') === 'tabler') {
            $this->installTabler();
            return 0;
        }

        $this->components->error('Invalid stack. Supported stacks are [stisla, adminlte, architectui, tabler].');
        return 1;
    }

    /**
     * Determine if the given Composer package is installed.
     *
     * @param  string  $package
     * @return bool
     */
    protected function hasComposerPackage($package)
    {
        $packages = json_decode(file_get_contents(base_path('composer.json')), true);

        return array_key_exists($package, $packages['require'] ?? [])
            || array_key_exists($package, $packages['require-dev'] ?? []);
    }

    /**
     * Installs the given Composer Packages into the application.
     *
     * @param  bool  $asDev
     * @return bool
     */
    protected function requireComposerPackages(array $packages, $asDev = false)
    {
        $composer = $this->option('composer');

        if ($composer !== 'global') {
            $command = ['php', $composer, 'require'];
        }

        $command = array_merge(
            $command ?? ['composer', 'require'],
            $packages,
            $asDev ? ['--dev'] : [],
        );

        return (new Process($command, base_path(), ['COMPOSER_MEMORY_LIMIT' => '-1']))
            ->setTimeout(null)
            ->run(function ($type, $output) {
                $this->output->write($output);
            }) === 0;
    }

    /**
     * Removes the given Composer Packages from the application.
     *
     * @param  bool  $asDev
     * @return bool
     */
    protected function removeComposerPackages(array $packages, $asDev = false)
    {
        $composer = $this->option('composer');

        if ($composer !== 'global') {
            $command = ['php', $composer, 'remove'];
        }

        $command = array_merge(
            $command ?? ['composer', 'remove'],
            $packages,
            $asDev ? ['--dev'] : [],
        );

        return (new Process($command, base_path(), ['COMPOSER_MEMORY_LIMIT' => '-1']))
            ->setTimeout(null)
            ->run(function ($type, $output) {
                $this->output->write($output);
            }) === 0;
    }

    /**
     * Replace a given string within a given file.
     *
     * @param  string  $search
     * @param  string  $replace
     * @param  string  $path
     * @return void
     */
    protected function replaceInFile($search, $replace, $path)
    {
        file_put_contents($path, str_replace($search, $replace, file_get_contents($path)));
    }

    /**
     * Get the path to the appropriate PHP binary.
     *
     * @return string
     */
    protected function phpBinary()
    {
        if (function_exists('Illuminate\Support\php_binary')) {
            return \Illuminate\Support\php_binary();
        }

        return (new PhpExecutableFinder)->find(false) ?: 'php';
    }

    /**
     * Run the given commands.
     *
     * @param  array  $commands
     * @return void
     */
    protected function runCommands($commands)
    {
        $process = Process::fromShellCommandline(implode(' && ', $commands), null, null, null, null);

        if ('\\' !== DIRECTORY_SEPARATOR && file_exists('/dev/tty') && is_readable('/dev/tty')) {
            try {
                $process->setTty(true);
            } catch (RuntimeException $e) {
                $this->output->writeln('  <bg=yellow;fg=black> WARN </> ' . $e->getMessage() . PHP_EOL);
            }
        }

        $process->run(function ($type, $line) {
            $this->output->write('    ' . $line);
        });
    }

    /**
     * Prompt for missing input arguments using the returned questions.
     *
     * @return array
     */
    protected function promptForMissingArgumentsUsing()
    {
        return [
            'stack' => fn() => select(
                label: 'Which admin template would you like to install?',
                options: [
                    'stisla' => 'Stisla',
                    'adminlte' => 'AdminLTE',
                    'architectui' => 'ArchitectUI',
                    'tabler' => 'TablerUI',
                ],
                scroll: 6,
            ),
        ];
    }

    /**
     * Determine if Pest is being used for testing.
     *
     * @return bool
     */
    protected function isUsingPest()
    {
        return $this->hasComposerPackage('pestphp/pest');
    }
}
