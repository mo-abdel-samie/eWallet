<?php

namespace Codization\EWallet;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Codization\EWallet\Commands\EWalletCommand;

class EWalletServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('ewallet')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_ewallet_table')
            ->hasCommand(EWalletCommand::class);
    }
}
