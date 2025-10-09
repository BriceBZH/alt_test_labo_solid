<?php

class MetricsCalculator {
    public function calculate(Planning $planning, array $technicians, array $equipments, float $totalAnalyse) : Metrics {
        $totalTime = ($planning->getEndPlanning()->getTimestamp() - $planning->getStartPlanning()->getTimestamp()) / 60;
        $ressources = min(count($technicians), count($equipments));
        $efficiency = round(($totalAnalyse / ($totalTime * $ressources)) * 100, 1);
        $metrics = new Metrics($totalTime, $efficiency, 0);

        return $metrics;
    }
}