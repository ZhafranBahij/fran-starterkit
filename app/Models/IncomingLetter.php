<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class IncomingLetter extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\IncomingLetterFactory> */
    use HasFactory;

    use InteractsWithMedia;
}
