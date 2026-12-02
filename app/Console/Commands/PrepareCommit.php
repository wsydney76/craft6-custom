<?php

namespace App\Console\Commands;

use CraftCms\Cms\Database\Table;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\confirm;

#[Signature('setup:preparecommit {--force : Prepare without confirmation}')]
#[Description('Truncates all irrelevant data before committing to the repository.')]
class PrepareCommit extends Command
{
    public function handle(): int
    {
        if (!$this->option('force') && !confirm('Delete all agent conversations and messages?')) {
            $this->components->error('Aborted.');

            return self::FAILURE;
        }

        $connection = DB::connection();

        $connection->table(Table::AGENT_CONVERSATION_MESSAGES)->truncate();
        $connection->table(Table::AGENT_CONVERSATIONS)->truncate();

        $this->info('Truncated agent conversations and messages.');

        if (!$this->option('force') && !confirm('Delete CP notifications?')) {
            $this->components->error('Aborted.');

            return self::FAILURE;
        }

        DatabaseNotification::query()->where('type', 'craft-cp')->delete();

        $this->components->info('Deleted CP notifications.');

        return self::SUCCESS;
    }
}
