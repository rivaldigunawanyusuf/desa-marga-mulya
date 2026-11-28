<?php

namespace App\Services;

class DryingCalculatorService
{
    /**
     * Menghitung perbandingan jual basah vs jemur ke target kadar air standar vs jemur berlebihan (12%).
     * Ongkos jemur dan ongkos angkut diterapkan setara pada skenario penjemuran (Skenario 2 & Skenario 3).
     *
     * @return array<string, mixed>
     */
    public function calculate(
        float $initialWeightKg,
        float $initialMoisturePct,
        float $targetMoisturePct,
        int $wetPricePerKg,
        int $dryPricePerKg,
        float $standardMoisturePct = 14.0,
        int $dryingCostRp = 0,
        int $transportCostRp = 0
    ): array {
        $finalWeight = $initialWeightKg * ((100 - $initialMoisturePct) / (100 - $targetMoisturePct));
        $waterLossKg = $initialWeightKg - $finalWeight;
        $dryMatterKg = $initialWeightKg * ((100 - $initialMoisturePct) / 100);

        $wetGrossValue = (int) round($initialWeightKg * $wetPricePerKg);
        $dryGrossValue = (int) round($finalWeight * $dryPricePerKg);
        $totalDryingAndTransport = $dryingCostRp + $transportCostRp;
        $dryNetValue = $dryGrossValue - $totalDryingAndTransport;
        $netGainVsWet = $dryNetValue - $wetGrossValue;

        $overDryMoisturePct = min(12.0, $standardMoisturePct);
        $overDryWeight = $initialWeightKg * ((100 - $initialMoisturePct) / (100 - $overDryMoisturePct));
        $overDryGrossValue = (int) round($overDryWeight * $dryPricePerKg);
        $overDryNetValue = $overDryGrossValue - $totalDryingAndTransport;

        $standardWeight = $initialWeightKg * ((100 - $initialMoisturePct) / (100 - $standardMoisturePct));
        $standardGrossValue = (int) round($standardWeight * $dryPricePerKg);
        $standardNetValue = $standardGrossValue - $totalDryingAndTransport;
        $overDryLossRp = max(0, $standardGrossValue - $overDryGrossValue);
        $overDryNetLossRp = max(0, $standardNetValue - $overDryNetValue);

        return [
            'initial_weight_kg' => round($initialWeightKg, 1),
            'initial_moisture_pct' => round($initialMoisturePct, 1),
            'target_moisture_pct' => round($targetMoisturePct, 1),
            'standard_moisture_pct' => round($standardMoisturePct, 1),
            'dry_matter_kg' => round($dryMatterKg, 1),
            'final_weight_kg' => round($finalWeight, 1),
            'water_loss_kg' => round($waterLossKg, 1),
            'wet_gross_rp' => $wetGrossValue,
            'dry_gross_rp' => $dryGrossValue,
            'drying_cost_rp' => $dryingCostRp,
            'transport_cost_rp' => $transportCostRp,
            'dry_net_rp' => $dryNetValue,
            'net_gain_vs_wet_rp' => $netGainVsWet,
            'overdry_moisture_pct' => round($overDryMoisturePct, 1),
            'overdry_weight_kg' => round($overDryWeight, 1),
            'overdry_gross_rp' => $overDryGrossValue,
            'overdry_net_rp' => $overDryNetValue,
            'overdry_loss_vs_standard_rp' => $overDryLossRp,
            'overdry_net_loss_vs_standard_rp' => $overDryNetLossRp,
            'is_overdrying' => $targetMoisturePct < $standardMoisturePct,
        ];
    }
}
