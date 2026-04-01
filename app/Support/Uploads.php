<?php

namespace App\Support;

use Illuminate\Http\Request;

trait Uploads
{
    protected function uploadImage(Request $request, string $field, string $dir = 'uploads'): ?string
    {
        if (!$request->hasFile($field)) return null;
        $file = $request->file($field);
        if (!$file->isValid()) return null;

        return $file->storePublicly($dir, 'public');
    }
}
