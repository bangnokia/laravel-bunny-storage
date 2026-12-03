<?php

namespace Bangnokia\LaravelBunnyStorage;

use DateTimeImmutable;
use DateTimeInterface;
use League\Flysystem\Config;
use PlatformCommunity\Flysystem\BunnyCDN\BunnyCDNAdapter;

class BunnyStorageAdapter extends BunnyCDNAdapter
{
    private string $pathPrefix = '';

    /**
     * Prefix the disk root onto URL paths, so temporary URLs are signed against the full path.
     */
    public function setPathPrefix(string $prefix): static
    {
        $this->pathPrefix = trim($prefix, '/');

        return $this;
    }

    public function getUrl(string $path): string
    {
        return parent::publicUrl($this->prefixPath($path), new Config);
    }

    public function getTemporaryUrl(string $path, DateTimeInterface|int $expiration, array $options = []): string
    {
        $path = $this->prefixPath($path);

        if (method_exists(BunnyCDNAdapter::class, 'getTemporaryUrl')) {
            return parent::getTemporaryUrl($path, $expiration, $options);
        }

        $expiresAt = $expiration instanceof DateTimeInterface
            ? $expiration
            : (new DateTimeImmutable('now'))->modify('+'.$expiration.' minutes');

        return parent::temporaryUrl($path, $expiresAt, new Config($options));
    }

    private function prefixPath(string $path): string
    {
        return $this->pathPrefix === '' ? $path : $this->pathPrefix.'/'.ltrim($path, '/');
    }
}
