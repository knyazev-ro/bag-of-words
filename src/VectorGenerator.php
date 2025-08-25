<?php

namespace Knyaz\BagOfWords;

class VectorGenerator {

    public function __construct(private string $input) {}

    public function vector(): array 
    {
        $line = str_replace(['.', ',', '!', '?', ';', ':'], '', $this->input);
        $words = explode(' ', strtolower($line));
        $words = array_filter($words, fn($word) => !empty($word)); // Remove empty words
        $vector = array_count_values($words);
        return $vector;
    }
}