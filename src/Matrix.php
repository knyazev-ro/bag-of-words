<?php

namespace Knyaz\BagOfWords;

class Matrix {
    public function __construct(private array $data) {}

    public function matrix(): array
    {
        $line = str_replace(['.', ',', '!', '?', ';', ':'], '', implode(' ', $this->data));
        $words = explode(' ', strtolower($line));
        $words = array_filter($words, fn($word) => !empty($word)); // Remove empty words
        $uniqueWords = array_unique($words);
        $matrix = [];

        foreach($this->data as $key => $line) 
        {
            $vector = (new VectorGenerator($line))->vector();
            foreach($uniqueWords as $word) 
            {
                $matrix[$word][$key] = $vector[$word] ?? 0;
            }
        }
        return $matrix;
    }
}
