<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use function Laravel\Prompts\{text, confirm};

class MakeServiceCommand extends Command
{
    protected $signature = 'make:service {name?}';
    protected $description = 'Create Service';

    public function handle()
    {
        $name = $this->argument('name') ?? text(
            label: 'What should the service be called?',
            placeholder: 'UserService',
            required: true
        );

        $serviceName = Str::studly($name); // supports subfolders like V1/UserService
        $path = app_path("Services/{$serviceName}.php");
        $directory = dirname($path);

        // Ensure directory exists recursively
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Check if file exists
        if (File::exists($path)) {
            $overwrite = confirm("{$serviceName} already exists. Overwrite?", default: false);
            if (! $overwrite) {
                $this->warn('Cancelled');
                return;
            }
        }

        // Load stub
        $stubPath = base_path("stubs/service.stub");
        if (! File::exists($stubPath)) {
            $this->error("Stub not found: {$stubPath}");
            return;
        }

        $stub = File::get($stubPath);
        $content = str_replace('{{class}}', basename($serviceName), $stub);

        // Replace namespace for subfolder (e.g. App\Services\V1)
        $namespace = 'App\\Services' . (dirname($serviceName) !== '.' ? '\\' . str_replace('/', '\\', dirname($serviceName)) : '');
        $content = str_replace('{{namespace}}', $namespace, $content);

        File::put($path, $content);

        $this->info("✅ Service Created: {$path}");
    }
}
