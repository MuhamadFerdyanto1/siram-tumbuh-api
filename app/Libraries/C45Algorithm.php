<?php
namespace App\Libraries;

class C45Algorithm {
    private $dataset;
    private $attributes;
    private $targetAttribute;
    
    public function __construct($dataset, $attributes, $targetAttribute) {
        $this->dataset = $dataset;
        $this->attributes = $attributes;
        $this->targetAttribute = $targetAttribute;
    }
    
    public function buildTree() {
        return $this->_buildTree($this->dataset, $this->attributes);
    }
    
    private function _buildTree($data, $attributes) {
        $targetValues = array_column($data, $this->targetAttribute);
        
        // Jika dataset kosong, kembalikan null (seharusnya di-handle sebelumnya)
        if (empty($targetValues)) {
            return null;
        }

        // Jika semua instansi memiliki nilai target yang sama, jadikan daun (leaf)
        if (count(array_unique($targetValues)) === 1) {
            return ['type' => 'result', 'value' => $targetValues[0]];
        }
        
        // Jika tidak ada atribut tersisa, kembalikan nilai target yang paling dominan
        if (empty($attributes)) {
            $valueCounts = array_count_values($targetValues);
            arsort($valueCounts);
            return ['type' => 'result', 'value' => array_key_first($valueCounts)];
        }
        
        // Cari atribut terbaik untuk dijadikan node
        $bestAttribute = '';
        $maxGain = -1;
        
        $baseEntropy = $this->calculateEntropy($data);
        
        foreach ($attributes as $attribute) {
            $gain = $this->calculateGain($data, $attribute, $baseEntropy);
            if ($gain > $maxGain) {
                $maxGain = $gain;
                $bestAttribute = $attribute;
            }
        }
        
        // Jika tidak ada gain (Information Gain <= 0), kembalikan dominan
        if ($maxGain <= 0) {
            $valueCounts = array_count_values($targetValues);
            arsort($valueCounts);
            return ['type' => 'result', 'value' => array_key_first($valueCounts)];
        }
        
        $tree = [
            'type' => 'node',
            'attribute' => $bestAttribute,
            'children' => []
        ];
        
        // Pisahkan data berdasarkan atribut terbaik
        $remainingAttributes = array_values(array_diff($attributes, [$bestAttribute]));
        $partitions = $this->partitionData($data, $bestAttribute);
        
        foreach ($partitions as $attrValue => $subset) {
            if (empty($subset)) {
                $valueCounts = array_count_values($targetValues);
                arsort($valueCounts);
                $tree['children'][$attrValue] = ['type' => 'result', 'value' => array_key_first($valueCounts)];
            } else {
                $tree['children'][$attrValue] = $this->_buildTree($subset, $remainingAttributes);
            }
        }
        
        return $tree;
    }
    
    private function calculateEntropy($data) {
        $targetValues = array_column($data, $this->targetAttribute);
        $total = count($targetValues);
        if ($total === 0) return 0;
        
        $counts = array_count_values($targetValues);
        $entropy = 0;
        
        foreach ($counts as $count) {
            $prob = $count / $total;
            $entropy -= $prob * log($prob, 2);
        }
        
        return $entropy;
    }
    
    private function calculateGain($data, $attribute, $baseEntropy) {
        $partitions = $this->partitionData($data, $attribute);
        $total = count($data);
        $newEntropy = 0;
        
        foreach ($partitions as $subset) {
            $subsetCount = count($subset);
            $prob = $subsetCount / $total;
            $newEntropy += $prob * $this->calculateEntropy($subset);
        }
        
        return $baseEntropy - $newEntropy;
    }
    
    private function partitionData($data, $attribute) {
        $partitions = [];
        foreach ($data as $row) {
            $val = $row[$attribute];
            if (!isset($partitions[$val])) {
                $partitions[$val] = [];
            }
            $partitions[$val][] = $row;
        }
        return $partitions;
    }
}
