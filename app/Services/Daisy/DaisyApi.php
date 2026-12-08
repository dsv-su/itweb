<?php

namespace App\Services\Daisy;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use RuntimeException;

class DaisyApi
{
    private Client $client;

    public function __construct(?Client $client = null)
    {
        $this->client = $client ?? $this->createClient();
    }

    private function createClient(): Client
    {
        $path = base_path('systemconfig/it.ini');
        if (!is_file($path)) {
            $path = base_path('systemconfig/it.ini.example');
            if (!is_file($path)) {
                throw new RuntimeException('Missing Daisy configuration file.');
            }
        }

        $ini = parse_ini_file($path, true);
        $config = $ini['Daisy'] ?? null;
        if (!is_array($config)) {
            throw new RuntimeException('Missing or invalid Daisy configuration section.');
        }

        foreach (['daisy_url', 'daisy_username', 'daisy_password'] as $key) {
            if (!is_string($config[$key] ?? null) || trim($config[$key]) === '') {
                throw new RuntimeException("Missing or invalid Daisy configuration key: {$key}");
            }
        }

        return new Client([
            'base_uri' => rtrim(trim($config['daisy_url']), '/') . '/',
            'auth' => [$config['daisy_username'], $config['daisy_password']],
            'timeout' => 10.0,
        ]);
    }

    public function getDaisyPersonId(string $username): ?int
    {
        $path = 'person/username/' . rawurlencode($username) . '@su.se';

        $person = $this->getJson($path);
        if ($person === null) {
            return null;
        }

        if (!is_object($person)) {
            throw new RuntimeException('Expected a Daisy person object.');
        }

        $id = $person->id ?? null;
        if ($id === null) {
            return null;
        }

        if (is_int($id)) {
            return $id;
        }

        if (is_string($id)) {
            $integerId = filter_var($id, FILTER_VALIDATE_INT);
            if ($integerId !== false) {
                return $integerId;
            }
        }

        throw new RuntimeException('Invalid Daisy person ID.');
    }

    public function getDaisyUsername(int|string $id): array
    {
        $path = 'person/' . rawurlencode((string) $id) . '/usernames';
        return $this->getJson($path, associative: true) ?? [];
    }

    public function getDaisyEmployeeUnitName(string $userid): ?string
    {
        $path = 'employee/username/' . rawurlencode($userid);
        $employee = $this->getJson($path);

        foreach ($employee->departments ?? [] as $department) {
            foreach ($department->units ?? [] as $unit) {
                $name = $unit->designation ?? null;
                if (is_string($name) && $name !== '') {
                    return $name;
                }
            }
        }

        return null;
    }

    private function getJson(string $path, bool $associative = false): array|object|null
    {
        try {
            $response = $this->client->get($path, [
                'headers' => ['Accept' => 'application/json'],
                'http_errors' => true,
            ]);
        } catch (ClientException $exception) {
            if ($exception->getResponse()->getStatusCode() === 404) {
                return null;
            }

            throw $exception;
        }

        $data = json_decode((string) $response->getBody(), $associative, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data) && !is_object($data)) {
            throw new RuntimeException('Expected a Daisy JSON array or object.');
        }

        return $data;
    }
}
