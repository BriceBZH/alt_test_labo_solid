<?php

class PlanningService {

    private MetricsCalculator $metricsCalculator;
    private EquipmentFactory $equipmentFactory;
    private TechnicianFactory $technicianFactory;
    private SampleFactory $sampleFactory;

    public function __construct(MetricsCalculator $metricsCalculator, EquipmentFactory $equipmentFactory, TechnicianFactory $technicianFactory, SampleFactory $sampleFactory)
    {
        $this->metricsCalculator = $metricsCalculator;
        $this->technicianFactory = $technicianFactory;
        $this->equipmentFactory = $equipmentFactory;
        $this->sampleFactory = $sampleFactory;
    }

    public function generatePlanning(array $decoded) : ?Planning {
        //technicians
        $technicians = $this->technicianFactory->techniciansArray($decoded["technicians"]);

        //equipements
        $equipments = $this->equipmentFactory->equipmentsArray($decoded["equipment"]);
        
        //samples
        $samples = $this->sampleFactory->samplesArray($decoded["samples"]);

        //trie des samples en fonction du poid
        $samples = Sample::sortSamples($samples);
        
        $schedule = [];
        $totalAnalyse = 0;
        $planning = new Planning();
        foreach($samples as $sample) {
            //on recupère un technicien dispo
            $technician = Technician::getTechnician($technicians, $sample->arrivalTime, $sample->type);
            //heure de début d'analyse entre l'heure d'arrivée du sample et l'heure de dispo du technicien
            $startTime = $sample->getStartTime($technician);
            //calcul l'heure de fin
            $endTime = $sample->getEndTime($startTime);
            //maj de la dispo
            $technician->useHour($endTime);
            //on recupère un equipement dispo
            $equipment = Equipment::getEquipment($equipments, $sample->type);
            $equipment->free(false);

            $schedule[] = new Scheduler($sample->id, $technician->id, $equipment->id, $startTime->format("H:i"), $endTime->format("H:i"), $sample->priority);
            
            //on met à jour les heures du planning
            
            $planning->setStartPlanning($startTime);
            $planning->setEndPlanning($endTime);
            
            $equipment->free(true);
            $totalAnalyse+= $sample->analysisTime;
        }
        //calcul des metrics
        $metrics = $this->metricsCalculator->calculate($planning, $technicians, $equipments, $totalAnalyse);
        $planning->setSchedule($schedule);
        $planning->setMetrics($metrics);
        
        return $planning;
    }
}