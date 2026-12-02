<?php

use Dotenv\Dotenv;

beforeEach(function () {
    $this->envPath = tempnam(sys_get_temp_dir(), 'setup-ai-');
    $this->envContents = "# Local settings\nAPP_NAME=Craft\nAI_ENABLED=false\nOPENAI_API_KEY=old-key\n";

    file_put_contents($this->envPath, $this->envContents);
    $this->app->useEnvironmentPath(dirname($this->envPath))->loadEnvironmentFrom(basename($this->envPath));
});

afterEach(function () {
    unlink($this->envPath);
});

it('preserves the environment file when AI setup is declined', function () {
    $this->artisan('setup:ai')
        ->expectsConfirmation('Enable AI?', 'no')
        ->assertSuccessful()
        ->run();

    expect(file_get_contents($this->envPath))->toBe($this->envContents);
});

it('saves the selected provider and its API key without displaying the key', function (string $provider, string $keyVariable) {
    $apiKey = 'test-key-with-=';

    $this->artisan('setup:ai')
        ->expectsConfirmation('Enable AI?', 'yes')
        ->expectsChoice('Which AI provider?', $provider, array_keys(config('ai.providers')))
        ->expectsQuestion('Enter the API key', $apiKey)
        ->doesntExpectOutputToContain($apiKey)
        ->assertSuccessful()
        ->run();

    $contents = file_get_contents($this->envPath);

    expect($contents)->toContain("# Local settings\nAPP_NAME=Craft\n");
    expect(Dotenv::parse($contents))->toMatchArray([
        'APP_NAME' => 'Craft',
        'AI_ENABLED' => 'true',
        'AI_PROVIDER' => $provider,
        'OPENAI_API_KEY' => 'old-key',
        $keyVariable => $apiKey,
    ]);
})->with([
    'existing OpenAI key' => ['openai', 'OPENAI_API_KEY'],
    'new Azure key' => ['azure', 'AZURE_OPENAI_API_KEY'],
    'new Bedrock key' => ['bedrock', 'AWS_BEARER_TOKEN_BEDROCK'],
]);

it('preserves the environment file when the API key is invalid', function () {
    $this->artisan('setup:ai')
        ->expectsConfirmation('Enable AI?', 'yes')
        ->expectsChoice('Which AI provider?', 'openai', array_keys(config('ai.providers')))
        ->expectsQuestion('Enter the API key', "test-key\nINJECTED=value")
        ->expectsOutputToContain('The API key must be a single line without control characters.')
        ->assertFailed()
        ->run();

    expect(file_get_contents($this->envPath))->toBe($this->envContents);
});
