<?php

namespace App\Domain;

/** Materi 6 - Inheritance: child kedua dari ArtPiece. */
class SculptureArt extends ArtPiece
{
    private const MATERIAL_FACTOR = [
        'perunggu' => 80_000,
        'marmer' => 60_000,
        'kayu' => 25_000,
    ];

    public function __construct(
        string $title,
        string $artistName,
        int $year,
        float $startingPrice,
        private float $weightKg,
        private string $material,
        float $currentBid = 0,
        bool $auctionOpen = false,
    ) {
        parent::__construct($title, $artistName, $year, $startingPrice, $currentBid, $auctionOpen);
    }

    public function getWeightKg(): float { return $this->weightKg; }
    public function getMaterial(): string { return $this->material; }

    public function setWeightKg(float $weightKg): void
    {
        if ($weightKg <= 0) {
            throw new \InvalidArgumentException('Berat harus lebih dari 0.');
        }
        $this->weightKg = $weightKg;
    }

    public function setMaterial(string $material): void
    {
        $this->material = trim($material);
    }

    public function getCategoryLabel(): string
    {
        return 'Patung';
    }

    // Override: nilai asuransi dari berat & material
    public function calculateInsuranceValue(): float
    {
        $factor = self::MATERIAL_FACTOR[strtolower($this->material)] ?? 30_000;

        return ($this->getStartingPrice() * 0.7) + ($this->weightKg * $factor);
    }

    public function getDescription(): string
    {
        return parent::getDescription() . sprintf(' - %s, %.1f kg', $this->material, $this->weightKg);
    }
}
