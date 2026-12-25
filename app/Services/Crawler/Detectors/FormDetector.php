<?php

namespace App\Services\Crawler\Detectors;

use DOMDocument;
use DOMXPath;

/**
 * FormDetector checks for inputs that may collect personal data.
 */
class FormDetector
{
    public function detect(string $html): array
    {
        $findings = [];

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        $emailInputs = $xpath->query('//input[@type="email"]');
        $telInputs = $xpath->query('//input[@type="tel"]');
        $nameInputs = $xpath->query('//input[contains(translate(@name,"NAME","name"),"name")]');

        $count = ($emailInputs?->length ?? 0) + ($telInputs?->length ?? 0) + ($nameInputs?->length ?? 0);

        if ($count > 0) {
            $findings[] = [
                'type' => 'form',
                'title' => 'Kişisel veri toplayan form tespit edildi',
                'description' => 'Sayfada e-posta, telefon veya isim alanları içeren form girdileri bulundu.',
                'severity' => 'medium',
                'evidence' => 'input[type=email|tel] or name contains "name"',
                'meta' => [
                    'email_inputs' => $emailInputs?->length ?? 0,
                    'tel_inputs' => $telInputs?->length ?? 0,
                    'name_inputs' => $nameInputs?->length ?? 0,
                ],
            ];
        }

        return $findings;
    }
}
