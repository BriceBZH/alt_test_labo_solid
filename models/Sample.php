<?php

class Sample {

    public function __construct(public string $id, public string $type, public string $priority, public int $analysisTime, public Datetime $arrivalTime, public string $patientId) {
        $this->id = $id;
        $this->type = $type;
        $this->priority = $priority;
        $this->analysisTime = $analysisTime;
        $this->arrivalTime = $arrivalTime;
        $this->patientId = $patientId;
    }
    
    /***********************
     * Méthode permettant de trier les échantillons
     ************************/
    public static function sortSamples(array $samples) : array {
        usort($samples, function($a, $b) {
            $prio = ["STAT" => 3, "URGENT" => 2, "ROUTINE" => 1];
            return $prio[$b->priority] <=> $prio[$a->priority];
        });

        return $samples;
    }

    /***********************
     * Méthode permettant de calculer l'heure de début de l'analyse
     ************************/
    public function getStartTime(Technician $technician) : Datetime {
        return max($this->arrivalTime, $technician->availableFrom);
    }

    /***********************
     * Méthode permettant de calculer l'heure de fin de l'analyse
     ************************/
    public function getEndTime(Datetime $startTime) : Datetime {
        return $endTime = (clone $startTime)->modify("+{$this->analysisTime} minutes");
    }

}