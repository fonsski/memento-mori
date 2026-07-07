<?php

namespace App\Repositories;

class CoefficientRepository
{
    private array $cache = [];

    /**
     * Load a coefficient file by name and cache it
     */
    public function load(string $name): array
    {
        if (isset($this->cache[$name])) {
            return $this->cache[$name];
        }

        $path = config_path("coefficients/{$name}.json");
        if (!file_exists($path)) {
            $this->cache[$name] = [];
            return [];
        }

        $content = json_decode(file_get_contents($path), true) ?: [];
        $this->cache[$name] = $content;
        return $content;
    }

    /**
     * Get specific factor data
     */
    public function get(string $factor, string $key, $default = null)
    {
        $data = $this->load($factor);
        return $data[$key] ?? $default;
    }

    /**
     * Get entire factor list
     */
    public function all(string $factor): array
    {
        return $this->load($factor);
    }

    /**
     * Clear internal cache (useful for testing)
     */
    public function clearCache(): void
    {
        $this->cache = [];
    }
}
