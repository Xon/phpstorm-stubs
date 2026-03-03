<?php

/**
 * Stubs for lz4 extension (https://github.com/kjdev/php-ext-lz4#)
 */

namespace {
    const LZ4_CLEVEL_MIN = 3;
    const LZ4_CLEVEL_MAX = 12;

    const LZ4_CHECKSUM_FRAME = 1;
    const LZ4_CHECKSUM_BLOCK = 2;

    const LZ4_BLOCK_SIZE_64KB  = 4;
    const LZ4_BLOCK_SIZE_256KB = 5;
    const LZ4_BLOCK_SIZE_1MB   = 6;
    const LZ4_BLOCK_SIZE_4MB   = 7;

    /**
     * @link  https://github.com/kjdev/php-ext-lz4#lz4_compress--lz4-compression
     *
     * @param string      $data  The string to compress.
     * @param int         $level The level of compression (1-12, Recommended values are between 4 and 9). (Default to 0, Not High Compression Mode.)
     * @param string|null $extra Prefix to compressed data.
     *
     * @return string|false The compressed string or FALSE if an error occurred.
     *
     * @since 0.3.0
     */
    function lz4_compress(string $data, int $level = 0, string $extra = null): string|false { }

    /**
     * @link  https://github.com/kjdev/php-ext-lz4#lz4_uncompress--lz4-decompression
     *
     * @param string $data    The compressed string.
     * @param int    $maxsize Allocate size output data.
     * @param int    $offset  Offset to decompressed data.
     *
     * @return string|false The original uncompressed data or FALSE on error.
     *
     * @since 0.3.0
     */
    function lz4_uncompress(string $data, int $maxsize = -1, int $offset = -1): string|false { }

    /**
     * @link  https://github.com/kjdev/php-ext-lz4#lz4_compress_frame--lz4-compression-frame-format
     *
     * @param string $data The string to compress.
     * @param int $level The level of compression (1-12, Recommended values are between 4 and 9). (Default to 0, Not High Compression Mode.)
     * @param int $max_block_size any of the LZ4_BLOCK_SIZE_* constants
     * @param int $checksums bitmask of the LZ4_CHECKSUM_* constants
     *
     * @return string|false The original uncompressed data or FALSE on error.
     */
    function lz4_compress_frame(string $data, int $level = 0, int $max_block_size = 0, int $checksums = 0): string|false {}

    /**
     * @link  https://github.com/kjdev/php-ext-lz4#lz4_uncompress_frame--lz4-decompression-frame-format
     *
     * @param string $data  The compressed string.
     *
     * @return string|false Returns the decompressed data or FALSE if an error occurred.
     */
    function lz4_uncompress_frame(string $data): string|false {}
}