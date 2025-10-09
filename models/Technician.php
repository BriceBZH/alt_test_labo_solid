<?php

class Technician {

    public function __construct(public string $id, public ?string $name, public string $speciality, public Datetime $startTime, public DateTime $endTime, public ?DateTime $availableFrom) {
        $this->id = $id;
        $this->name = $name;
        $this->speciality = $speciality;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->availableFrom = $startTime;
    }

    /***********************
     * Méthode permettant de trouver un technicien libre
     ************************/
    public static function getTechnician(array $technicians, Datetime $hour, string $sampleType) : ?Technician {
        foreach($technicians as $technician) {
            if(($technician->speciality === $sampleType || $technician->speciality === "GENERAL") && ($technician->startTime <= $hour && $technician->endTime > $hour)) {
                return $technician;
            }
        }
        return null;
    }

    /***********************
     * Méthode permettant de mettre à jour l'heure de dispo du technicien
     ************************/
    public function useHour(Datetime $availableFrom) {
        $this->availableFrom = $availableFrom;
    }
}