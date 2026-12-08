<?php

declare(strict_types=1);

namespace Hxxy\Infrastructure\Legacy;

/**
 * 接过 file 协议，只改写 legacy 目录里被 include 的 PHP。
 * 写入、ini、图片仍走原来的文件。
 */
final class LegacyFileStream
{
    public $context;

    /** @var resource|null */
    private $fp = null;

    private string $buffer = '';

    private int $pos = 0;

    private bool $rewritten = false;

    private static int $depth = 0;

    private static bool $installed = false;

    public static function install(): void
    {
        if (self::$installed) {
            return;
        }
        if (in_array('file', stream_get_wrappers(), true)) {
            stream_wrapper_unregister('file');
        }
        stream_wrapper_register('file', self::class);
        self::$installed = true;
    }

    public function stream_open(string $path, string $mode, int $options, ?string &$opened_path): bool
    {
        $real = self::unwrap($path);
        $opened_path = $real;
        if (LegacySource::shouldRewrite($real, $mode)) {
            $this->rewritten = true;
            $this->buffer = self::native(static fn () => LegacySource::rewriteFile($real));
            $this->pos = 0;
            return true;
        }
        $ctx = $this->context;
        $this->fp = self::native(static function () use ($real, $mode, $ctx) {
            // 旧页面用 fopen 建锁文件，目录不存在时 PHP 8 会把 false 交给 flock，直接中断。
            if (preg_match('/[waxc]/', $mode) === 1) {
                $dir = dirname($real);
                if ($dir !== '' && $dir !== '.' && !is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
            }
            return $ctx ? fopen($real, $mode, false, $ctx) : fopen($real, $mode);
        });
        return is_resource($this->fp);
    }

    public function stream_read(int $count): string
    {
        if ($this->rewritten) {
            $chunk = substr($this->buffer, $this->pos, $count);
            $this->pos += strlen($chunk);
            return $chunk;
        }
        if (!is_resource($this->fp)) {
            return '';
        }
        $data = fread($this->fp, $count);
        return $data === false ? '' : $data;
    }

    public function stream_write(string $data): int
    {
        if (!is_resource($this->fp)) {
            return 0;
        }
        $n = fwrite($this->fp, $data);
        return $n === false ? 0 : $n;
    }

    public function stream_tell(): int
    {
        if ($this->rewritten) {
            return $this->pos;
        }
        if (!is_resource($this->fp)) {
            return 0;
        }
        $n = ftell($this->fp);
        return $n === false ? 0 : $n;
    }

    public function stream_eof(): bool
    {
        if ($this->rewritten) {
            return $this->pos >= strlen($this->buffer);
        }
        return !is_resource($this->fp) || feof($this->fp);
    }

    public function stream_seek(int $offset, int $whence = SEEK_SET): bool
    {
        if ($this->rewritten) {
            $len = strlen($this->buffer);
            if ($whence === SEEK_CUR) {
                $offset += $this->pos;
            } elseif ($whence === SEEK_END) {
                $offset += $len;
            }
            if ($offset < 0 || $offset > $len) {
                return false;
            }
            $this->pos = $offset;
            return true;
        }
        return is_resource($this->fp) && fseek($this->fp, $offset, $whence) === 0;
    }

    public function stream_stat(): array|false
    {
        if ($this->rewritten) {
            return [
                'size' => strlen($this->buffer),
                'mode' => 0100644,
                'mtime' => time(),
            ];
        }
        return is_resource($this->fp) ? fstat($this->fp) : false;
    }

    public function stream_flush(): bool
    {
        return !is_resource($this->fp) || fflush($this->fp);
    }

    public function stream_close(): void
    {
        if (is_resource($this->fp)) {
            fclose($this->fp);
        }
        $this->fp = null;
    }

    public function stream_lock(int $operation): bool
    {
        if (!is_resource($this->fp)) {
            return false;
        }
        // file_put_contents(LOCK_EX) 会先用 0 问这个流能不能锁。
        // 0 不是 flock 的合法参数，PHP 8 会直接抛 ValueError，金银山公告整页中断。
        if ($operation === 0) {
            return true;
        }
        $base = $operation & ~LOCK_NB;
        if ($base !== LOCK_SH && $base !== LOCK_EX && $base !== LOCK_UN) {
            return true;
        }
        // 手机外部存储经常不支持 flock。抢不到锁时旧页面会整页显示「服务器开小差了」。
        // 先试真正的锁；如果同一目录里新建的探针文件也锁不上，说明这个盘不支持锁，放行。
        if (self::$lockSupported === false) {
            return true;
        }
        try {
            $locked = @flock($this->fp, $operation);
        } catch (\Throwable $e) {
            $locked = false;
        }
        if ($locked) {
            self::$lockSupported = true;
            return true;
        }
        if (($operation & LOCK_UN) === LOCK_UN) {
            return true;
        }
        if (self::sameDiskCanLock($this->fp)) {
            return false;
        }
        self::$lockSupported = false;
        return true;
    }

    private static ?bool $lockSupported = null;

    private static function sameDiskCanLock($fp): bool
    {
        $meta = @stream_get_meta_data($fp);
        $uri = is_array($meta) ? (string) ($meta['uri'] ?? '') : '';
        $dir = ($uri !== '' && dirname($uri) !== '') ? dirname($uri) : sys_get_temp_dir();
        $probe = $dir . '/.flock-probe-' . getmypid() . '-' . mt_rand();
        return (bool) self::native(static function () use ($probe) {
            $handle = @fopen($probe, 'c+');
            if (!is_resource($handle)) {
                return false;
            }
            $ok = @flock($handle, LOCK_EX | LOCK_NB);
            if ($ok) {
                flock($handle, LOCK_UN);
            }
            fclose($handle);
            @unlink($probe);
            return $ok;
        });
    }

    public function stream_truncate(int $new_size): bool
    {
        return is_resource($this->fp) && ftruncate($this->fp, $new_size);
    }

    public function stream_cast(int $cast_as): mixed
    {
        return $this->fp;
    }

    public function url_stat(string $path, int $flags): array|false
    {
        $real = self::unwrap($path);
        return self::native(static function () use ($real, $flags) {
            $fn = ($flags & STREAM_URL_STAT_LINK) !== 0 ? 'lstat' : 'stat';
            $stat = @$fn($real);
            return $stat === false ? false : $stat;
        });
    }

    public function mkdir(string $path, int $mode, int $options): bool
    {
        $real = self::unwrap($path);
        return self::native(static fn () => mkdir($real, $mode, ($options & STREAM_MKDIR_RECURSIVE) !== 0));
    }

    public function rmdir(string $path, int $options): bool
    {
        $real = self::unwrap($path);
        return self::native(static fn () => rmdir($real));
    }

    public function rename(string $from, string $to): bool
    {
        return self::native(static fn () => rename(self::unwrap($from), self::unwrap($to)));
    }

    public function unlink(string $path): bool
    {
        $real = self::unwrap($path);
        return self::native(static fn () => unlink($real));
    }

    public function dir_opendir(string $path, int $options): bool
    {
        $real = self::unwrap($path);
        $this->fp = self::native(static fn () => opendir($real));
        return $this->fp !== false;
    }

    public function dir_readdir(): string|false
    {
        if (!is_resource($this->fp)) {
            return false;
        }
        return readdir($this->fp);
    }

    public function dir_rewinddir(): bool
    {
        if (is_resource($this->fp)) {
            rewinddir($this->fp);
        }
        return true;
    }

    public function dir_closedir(): bool
    {
        if (is_resource($this->fp)) {
            closedir($this->fp);
            $this->fp = null;
        }
        return true;
    }

    public function stream_metadata(string $path, int $option, mixed $value): bool
    {
        $real = self::unwrap($path);
        return self::native(static function () use ($real, $option, $value) {
            return match ($option) {
                STREAM_META_TOUCH => touch($real, (int) ($value[0] ?? time()), (int) ($value[1] ?? time())),
                STREAM_META_OWNER_NAME, STREAM_META_OWNER => chown($real, $value),
                STREAM_META_GROUP_NAME, STREAM_META_GROUP => chgrp($real, $value),
                STREAM_META_ACCESS => chmod($real, (int) $value),
                default => false,
            };
        });
    }

    public function stream_set_option(int $option, int $arg1, int $arg2): bool
    {
        return false;
    }

    private static function unwrap(string $path): string
    {
        if (str_starts_with($path, 'file://')) {
            $path = substr($path, 7);
        }
        return $path;
    }

    /**
     * @template T
     * @param callable(): T $fn
     * @return T
     */
    private static function native(callable $fn): mixed
    {
        self::$depth++;
        $restore = self::$depth === 1 && self::$installed;
        if ($restore) {
            stream_wrapper_restore('file');
        }
        try {
            return $fn();
        } finally {
            if ($restore) {
                if (in_array('file', stream_get_wrappers(), true)) {
                    stream_wrapper_unregister('file');
                }
                stream_wrapper_register('file', self::class);
            }
            self::$depth--;
        }
    }
}
