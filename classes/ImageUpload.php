<?php
  declare(strict_types=1);

  class ImageUpload {
    private const MAX_BYTES = 2 * 1024 * 1024;   // 2 MB
    private const ALLOWED = [
      'image/jpeg' => 'jpg',
      'image/png'  => 'png',
      'image/webp' => 'webp',
    ];

    /**
     * Validate an uploaded image and move it into $dir.
     * Returns the new random filename. Throws RuntimeException with a user-facing message.
     */
    public static function save(array $file, string $dir): string {
      $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
      if ($error !== UPLOAD_ERR_OK) {
          throw new RuntimeException('Please choose an image to upload.');
      }
      if (!is_uploaded_file($file['tmp_name'])) {
          throw new RuntimeException('Invalid upload.');
      }
      if ($file['size'] > self::MAX_BYTES) {
          throw new RuntimeException('Image must be 2 MB or smaller.');
      }

      // Check the real file contents, not the name or the browser's claim
      $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
      if (!isset(self::ALLOWED[$mime])) {
          throw new RuntimeException('Only JPG, PNG, or WebP images are allowed.');
      }

      $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED[$mime];
      if (!move_uploaded_file($file['tmp_name'], rtrim($dir, '/') . '/' . $name)) {
          throw new RuntimeException('Could not save the image.');
      }
      return $name;
    }
  }