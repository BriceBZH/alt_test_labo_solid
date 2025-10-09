<?php

class SampleFactory {
    
    public function samplesArray(array $sampls) : array {
        $samples = [];
        foreach ($sampls as $sample) {
            $samples[] = new Sample($sample["id"], $sample["type"], $sample["priority"], (int)$sample["analysisTime"], new DateTime($sample["arrivalTime"]), $sample["patientId"]);
        }

        return $samples;
    }
}