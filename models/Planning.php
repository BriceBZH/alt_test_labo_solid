<?php

class Planning {

    private ?DateTime $startPlanning = null;
    private ?DateTime $endPlanning = null;
    private array $schedule = [];
    private Metrics $metrics;

    public function __construct() {
        $this->metrics = new Metrics();
    }

    /***********************
     * Méthode permettant de recupérer l'heure de début du planning
     ************************/
    public function getStartPlanning() : ?Datetime {
        return $this->startPlanning;
    }

    /***********************
     * Méthode permettant de modifier l'heure de début du planning
     ************************/
    public function setStartPlanning(Datetime $startTime) : void {
        if ($this->startPlanning === null || $startTime < $this->startPlanning) {
            $this->startPlanning = $startTime;
        }     
    }

    /***********************
     * Méthode permettant de recupérer l'heure de fin du planning
     ************************/
    public function getEndPlanning() : ?Datetime {
        return $this->endPlanning;
    }

    /***********************
     * Méthode permettant de modifier l'heure de fin du planning
     ************************/
    public function setEndPlanning(Datetime $endTime) : void {
        if ($this->endPlanning === null || $endTime > $this->endPlanning) {
            $this->endPlanning = $endTime;
        }
    }

    /***********************
     * Méthode permettant de modifier le schedule
     ************************/
    public function setSchedule(array $schedule) : void {
        $this->schedule = $schedule;
    }

    /***********************
     * Méthode permettant de modifier les metrics
     ************************/
    public function setMetrics(Metrics $metrics) : void {
        $this->metrics = $metrics;
    }

    /***********************
     * Méthode permettant de recupérer le planning complet
     ************************/
    public function getPlanning() : array {
        return [
            "schedule" => $this->schedule,
            "metrics" => $this->metrics
        ];
    }
}