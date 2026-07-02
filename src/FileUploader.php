<?php

declare(strict_types=1);

namespace App;

class FileUploader
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Upload an image file securely.
     *
     * @return array{success: bool, filename?: string, error?: string}
     */
    public function upload(array $file, ?string $oldFilename = null): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => $this->uploadErrorMessage($file['error'])];
        }

        if ($file['size'] > $this->config['upload_max_size']) {
            $maxMb = round($this->config['upload_max_size'] / 1048576, 1);
            return ['success' => false, 'error' => "File exceeds maximum size of {$maxMb}MB."];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedMimes[$mimeType])) {
            return ['success' => false, 'error' => 'Invalid image type. Allowed: JPG, PNG, GIF, WEBP.'];
        }

        $extension = $allowedMimes[$mimeType];
        if (!in_array($extension, $this->config['allowed_image_types'], true)) {
            return ['success' => false, 'error' => 'File extension not allowed.'];
        }

        // Verify it's actually an image
        if (@getimagesize($file['tmp_name']) === false) {
            return ['success' => false, 'error' => 'File is not a valid image.'];
        }

        $uploadDir = dirname(__DIR__) . '/assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'error' => 'Failed to save uploaded file.'];
        }

        // Delete old file if replacing
        if ($oldFilename) {
            $this->delete($oldFilename);
        }

        return ['success' => true, 'filename' => $filename];
    }

    public function delete(string $filename): bool
    {
        $filename = basename($filename);
        $path = dirname(__DIR__) . '/assets/uploads/' . $filename;

        if (file_exists($path) && is_file($path)) {
            return unlink($path);
        }

        return false;
    }

    private function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File is too large.',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION => 'Upload blocked by extension.',
            default => 'Unknown upload error.',
        };
    }
}
