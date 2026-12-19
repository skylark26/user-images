<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Policies\ImagePolicy;

#[UsePolicy(ImagePolicy::class)]
#[Fillable(['filename', 'hash'])]
class Image extends Model
{
    //
}
