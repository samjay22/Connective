<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'connective:getversion')]
class GetVersion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'connective:getversion';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get current version of connective';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->line(config('connective.app_version'));
    }
}
