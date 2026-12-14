<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class MediaController extends BaseController
{
    private const ALLOWED_DIRS = ['logos', 'photos'];

    public function show(string $category, string $filename): ResponseInterface
    {
        if (! in_array($category, self::ALLOWED_DIRS, true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $cleanName = basename($filename);
        if ($cleanName !== $filename || ! preg_match('/^[a-zA-Z0-9._-]+$/', $cleanName)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $fullPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $category . DIRECTORY_SEPARATOR . $cleanName;
        if (! is_file($fullPath)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($fullPath) ?: 'application/octet-stream';
        if (! str_starts_with($mime, 'image/')) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody((string) file_get_contents($fullPath));
    }
}
