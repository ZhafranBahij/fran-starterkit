<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OutgoingLetter extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\OutgoingLetterFactory> */
    use HasFactory;

    use InteractsWithMedia;
}
