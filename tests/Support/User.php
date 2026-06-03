<?php

namespace Baconfy\ApiKeys\Tests\Support;

use Baconfy\ApiKeys\Contracts\HasApiKeys as HasApiKeysContract;
use Baconfy\ApiKeys\HasApiKeys;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements HasApiKeysContract
{
    use HasApiKeys;

    protected $guarded = [];
}
