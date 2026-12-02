<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Foundation\Application;
use Illuminate\Support\Env;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;

#[Signature('setup:ai')]
#[Description('Configure AI in the environment file')]
class SetupAi extends Command
{
    public function handle(Application $app): int
    {
        if (!confirm('Enable AI?', default: false)) {
            return self::SUCCESS;
        }

        $providers = config('ai.providers', []);

        if ($providers === []) {
            $this->components->error('No AI providers are configured.');

            return self::FAILURE;
        }

        $provider = select('Which AI provider?', array_keys($providers));
        $keyVariable = $providers[$provider]['key_env'] ?? null;

        if (!$keyVariable) {
            $this->components->error('The selected provider has no API key environment variable configured.');

            return self::FAILURE;
        }

        $apiKey = password(
            'Enter the API key',
            required: true,
            validate: fn (string $value): ?string => preg_match('/[\x00-\x1f\x7f]/', $value)
                ? 'The API key must be a single line without control characters.'
                : null,
        );

        Env::writeVariables([
            'AI_ENABLED' => 'true',
            'AI_PROVIDER' => $provider,
            $keyVariable => $apiKey,
        ], $app->environmentFilePath(), overwrite: true);

        $this->components->info('AI settings saved.');

        return self::SUCCESS;
    }
}
