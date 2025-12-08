<?php

namespace Codization\EWallet\Commands;

use Illuminate\Console\Command;

class EWalletCommand extends Command
{
    public $signature = 'ewallet';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
