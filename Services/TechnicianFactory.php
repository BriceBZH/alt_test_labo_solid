<?php

class TechnicianFactory {

    public function techniciansArray(array $techs) : array {
        $technicians = [];
        foreach ($techs as $technician) {
            $techName = $technician['name'] ?? "";
            $technicians[] = new Technician($technician["id"], $techName, $technician["speciality"], new DateTime($technician["startTime"]), new DateTime($technician["endTime"]), new DateTime());
        }

        return $technicians;
    }
    
}