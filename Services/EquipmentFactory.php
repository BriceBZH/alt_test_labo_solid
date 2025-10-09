<?php

class EquipmentFactory {
    
    public function equipmentsArray(array $equips) : array {
        $equipments = [];
        foreach ($equips as $equipment) {
            $equipName = $equipment['name'] ?? ""; 
            $equipments[] = new Equipment($equipment["id"], $equipName, $equipment["type"], (bool)$equipment["available"]);
        }

        return $equipments;
    }
}