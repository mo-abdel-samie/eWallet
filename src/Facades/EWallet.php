<?php

namespace Codization\EWallet\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Codization\EWallet\EWallet
 */
class EWallet extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Codization\EWallet\EWallet::class;
    }
}
