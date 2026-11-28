<?php

namespace App\Services;

use Closure;
use JsonException;
use RuntimeException;

class JsonFileStore
{
    private const COLLECTIONS = ['teachers', 'plans', 'modalities', 'classes'];

    public function read(string $collection): array
    {
        $path = $this->path($collection);
        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException("Unable to read JSON collection [{$collection}].");
        }

        try {
            $records = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException("JSON collection [{$collection}] is invalid.", previous: $exception);
        }

        if (! is_array($records) || ! array_is_list($records)) {
            throw new RuntimeException("JSON collection [{$collection}] must contain a list.");
        }

        return $records;
    }

    public function update(string $collection, Closure $mutator): mixed
    {
        $path = $this->path($collection);
        $directory = dirname($path);

        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException("Unable to create JSON data directory [{$directory}].");
        }

        $lock = fopen($path.'.lock', 'c');

        if ($lock === false) {
            throw new RuntimeException("Unable to lock JSON collection [{$collection}].");
        }

        $locked = false;

        try {
            if (! flock($lock, LOCK_EX)) {
                throw new RuntimeException("Unable to lock JSON collection [{$collection}].");
            }

            $locked = true;
            $records = $this->read($collection);
            $result = $mutator($records);

            if (! array_is_list($records)) {
                throw new RuntimeException("JSON collection [{$collection}] must remain a list.");
            }

            try {
                $contents = json_encode(
                    $records,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
                ).PHP_EOL;
            } catch (JsonException $exception) {
                throw new RuntimeException("Unable to encode JSON collection [{$collection}].", previous: $exception);
            }

            $temporary = tempnam($directory, $collection.'.');

            if ($temporary === false) {
                throw new RuntimeException("Unable to create a temporary file for [{$collection}].");
            }

            if (file_put_contents($temporary, $contents, LOCK_EX) === false) {
                @unlink($temporary);

                throw new RuntimeException("Unable to write JSON collection [{$collection}].");
            }

            if (! rename($temporary, $path)) {
                @unlink($temporary);

                throw new RuntimeException("Unable to replace JSON collection [{$collection}].");
            }

            return $result;
        } finally {
            if ($locked) {
                flock($lock, LOCK_UN);
            }

            fclose($lock);
        }
    }

    private function path(string $collection): string
    {
        if (! in_array($collection, self::COLLECTIONS, true)) {
            throw new RuntimeException("Unknown JSON collection [{$collection}].");
        }

        return rtrim((string) config('fitness.data_path'), DIRECTORY_SEPARATOR)
            .DIRECTORY_SEPARATOR.$collection.'.json';
    }
}
