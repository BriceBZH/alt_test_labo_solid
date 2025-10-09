<?php

class Equipment {

    public function __construct(public string $id, public ?string $name, public string $type, public bool $available) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->available = $available;
    }

    /***********************
     * Méthode permettant de trouver un équipement de libre
     ************************/
    public static function getEquipment(array $equipments, string $sampleType) : ?Equipment {
        foreach($equipments as $equipment) {
            if($equipment->type === $sampleType && $equipment->available) {
                return $equipment;
            }
        }
        return null;
    }

    /***********************
     * Méthode permettant de changer le statut de l'équipement (occupé/pas occupé)
     ************************/
    public function free(bool $free) {
        $this->available = $free;
    } 
}