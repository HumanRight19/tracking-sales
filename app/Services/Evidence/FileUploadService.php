<?php

namespace App\Services\Evidence;

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Upload evidence file securely.
     */
    public function uploadEvidence(
        UploadedFile $file,
        string $folder = 'lkh',
    ): array {

        /*
        |--------------------------------------------------------------------------
        | GENERATE SECURE FILE NAME
        |--------------------------------------------------------------------------
        */

        $uuid = Str::uuid()->toString();

        $extension =
            strtolower(
                $file->getClientOriginalExtension()
            );

        $fileName =
            $uuid . '.' . $extension;

        /*
        |--------------------------------------------------------------------------
        | DIRECTORY STRUCTURE
        |--------------------------------------------------------------------------
        */

        $directory =
            $folder . '/'
            . now()->format('Y/m');

        /*
        Example:
        lkh/2026/05
        */

        /*
        |--------------------------------------------------------------------------
        | STORE FILE
        |--------------------------------------------------------------------------
        */

        Storage::disk('public')
            ->putFileAs(
                $directory,
                $file,
                $fileName
            );

        /*
        |--------------------------------------------------------------------------
        | HASH
        |--------------------------------------------------------------------------
        */

        $hash = hash_file(
            'sha256',
            $file->getRealPath()
        );

        /*
        |--------------------------------------------------------------------------
        | IMAGE SIZE
        |--------------------------------------------------------------------------
        */

        [$width, $height] =
            @getimagesize(
                $file->getRealPath()
            ) ?: [null, null];

        return [

            'disk' => 'public',

            'directory' => $directory,

            'file_name' => $fileName,

            'file_extension' => $extension,

            'original_file_name' =>
                $file->getClientOriginalName(),

            'mime_type' =>
                $file->getMimeType(),

            'file_size' =>
                $file->getSize(),

            'sha256_hash' =>
                $hash,

            'image_width' =>
                $width,

            'image_height' =>
                $height,
        ];
    }
}