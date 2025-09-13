<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class OpenAiExtractor
{
    public function __construct(
        private ?string $apiKey = null,
        private ?string $baseUrl = null,
        private ?string $model = null,
    ){
        $this->apiKey  = $this->apiKey  ?? config('services.openai.key');
        $this->baseUrl = rtrim($this->baseUrl ?? (config('services.openai.base_url') ?: 'https://api.openai.com'), '/');
        $this->model   = $this->model   ?? (config('services.openai.model') ?: 'gpt-5-nano');
    }

private function promptInstructions(): string
    {
        return <<<TXT
            You are an information extractor. Parse the following actor description and return ONLY a JSON object that matches the provided JSON Schema.
            - Do not invent missing facts.
            - If height is present, convert to centimeters (integer).
            - If weight is present, convert to kilograms (integer).
            - Age must be an integer if present.
            - Gender should be one of: male, female, non-binary, other.
            TXT;
    }

    public function promptTemplate(): string
    {
        return $this->promptInstructions() . "\n\nActor description:\n\"\"\"{description}\"\"\"";
    }

    private function buildPrompt(string $description): string
    {
        return $this->promptInstructions() . "\n\nActor description:\n\"\"\"" . $description . "\"\"\"";
    }

public function extract(string $description): array
{
    // Schema STRICT: tutte le chiavi richieste, opzionali ammessi come null
    $jsonSchema = [
        '$schema' => 'http://json-schema.org/draft-07/schema#',
        'type' => 'object',
        'additionalProperties' => false,
        'properties' => [
            'first_name' => ['type' => 'string', 'minLength' => 1],
            'last_name'  => ['type' => 'string', 'minLength' => 1],
            'address'    => ['type' => 'string', 'minLength' => 5],
            'height'     => ['anyOf' => [
                ['type' => 'integer', 'minimum' => 50, 'maximum' => 250],
                ['type' => 'null'],
            ]],
            'weight'     => ['anyOf' => [
                ['type' => 'integer', 'minimum' => 20, 'maximum' => 300],
                ['type' => 'null'],
            ]],
            'gender'     => ['anyOf' => [
                ['type' => 'string', 'enum' => ['male','female','non-binary','other']],
                ['type' => 'null'],
            ]],
            'age'        => ['anyOf' => [
                ['type' => 'integer', 'minimum' => 1, 'maximum' => 120],
                ['type' => 'null'],
            ]],
        ],
        'required' => ['first_name','last_name','address','height','weight','gender','age'],
    ];

    $prompt = $this->buildPrompt($description);

    // ⬇️ Niente temperature/top_p (non supportati dal modello)
    $payload = [
        'model' => config('services.openai.model'),
        'input' => $prompt,
        'text'  => [
            'format' => [
                'type'   => 'json_schema',
                'name'   => 'ActorProfile',
                'strict' => true,
                'schema' => $jsonSchema,
            ],
            'verbosity' => 'low', // ok con Responses; se serve rimuovilo
        ],
    ];

    $res = Http::withToken($this->apiKey)
        ->baseUrl($this->baseUrl)
        ->post('/v1/responses', $payload)
        ->throw();

    \Log::info("stampo response gpt");
    \Log::info($res);

    $json = $res->json();
    $raw  = $this->extractOutputText($json); // usa la helper che abbiamo aggiunto

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        throw new \RuntimeException('AI returned invalid JSON: '.$raw);
    }

    return [
        'first_name' => trim((string) \Illuminate\Support\Arr::get($data, 'first_name', '')),
        'last_name'  => trim((string) \Illuminate\Support\Arr::get($data, 'last_name', '')),
        'address'    => trim((string) \Illuminate\Support\Arr::get($data, 'address', '')),
        'height'     => $this->toNullableInt(\Illuminate\Support\Arr::get($data, 'height')),
        'weight'     => $this->toNullableInt(\Illuminate\Support\Arr::get($data, 'weight')),
        'gender'     => $this->nullIfEmpty(\Illuminate\Support\Arr::get($data, 'gender')),
        'age'        => $this->toNullableInt(\Illuminate\Support\Arr::get($data, 'age')),
        '_raw'       => $raw,
    ];
}



private function extractOutputText(array $json): string
{
    $ot = data_get($json, 'output_text');
    if (is_string($ot) && $ot !== '') {
        return $this->cleanJsonText($ot);
    }

    $output = $json['output'] ?? [];
    foreach ($output as $item) {
        if (($item['type'] ?? '') !== 'message') {
            continue;
        }
        $content = $item['content'] ?? [];
        foreach ($content as $c) {
            if (($c['type'] ?? '') === 'output_text' && isset($c['text']) && is_string($c['text'])) {
                return $this->cleanJsonText($c['text']);
            }
        }
    }

    return '';
}


private function cleanJsonText(string $t): string
{
    $t = trim($t);
    if (preg_match('/^```(?:json)?\s*(.*)```$/is', $t, $m)) {
        return trim($m[1]);
    }
    return $t;
}



    private function toNullableInt($v): ?int {
        if ($v === null || $v === '') return null;
        if (is_numeric($v)) return (int)$v;
        return null;
    }
    private function nullIfEmpty($v): ?string {
        $v = is_string($v) ? trim($v) : '';
        return $v === '' ? null : $v;
    }
}
