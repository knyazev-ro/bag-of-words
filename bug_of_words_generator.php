<?php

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
            $vector = new VectorGenerator($line)->vector();
            foreach($uniqueWords as $word) 
            {
                $matrix[$word][$key] = $vector[$word] ?? 0;
            }
        }
        return $matrix;
    }
}

class InputSimilarity {
    public function __construct(private string $input) {}
    public function similarity(array $matrix): array 
    {
        $matrix_avialable_keys = array_keys($matrix);
        $vec_keys = array_keys($matrix[array_key_first($matrix)]); 
        $vector = (new VectorGenerator($this->input))->vector();
        foreach ($matrix_avialable_keys as $key) {
            $vector[$key] = $vector[$key] ?? 0; 
        }
        
        $vector = array_filter($vector, fn($val, $key) => in_array($key, $matrix_avialable_keys), ARRAY_FILTER_USE_BOTH);        
        
        $similarity = [];
        foreach($matrix as $word => $vectors) {
            foreach($vectors as $idx => $count) {
                $similarity[$word][$idx] = [
                    'AB' => $count * ($vector[$word] ?? 0),
                    'powA' =>  $vector[$word] ** 2,
                    'powB' => $count ** 2
                ];
            } 
        }
        
        $sim_top = [];
        foreach($vec_keys as $key) {
            $cos = array_column($similarity, $key);
            $sumAB = array_sum(array_column($cos, 'AB'));
            $sumPowA = array_sum(array_column($cos, 'powA'));
            $sumPowB = array_sum(array_column($cos, 'powB'));
            if ($sumPowA > 0 && $sumPowB > 0) {
                $sim_top[$key] = round($sumAB / (sqrt($sumPowA) * sqrt($sumPowB)), 2);
            }
            $k = $key+1;
        }

        return ($sim_top);  
    }
}