<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CustomMedia extends Media
{
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'model_id');
    }

    public function getFullUrl(string $conversionName = ''): string
    {

        $url = parent::getFullUrl($conversionName);
        // Corrige todas as barras invertidas reais e codificadas
        $url = str_replace(['\\', '%5C'], '/', $url);
        // Força https
        $url = preg_replace('/^http:/i', 'https:', $url);
        return $url;
    }
}
