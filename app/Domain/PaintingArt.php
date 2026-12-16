<?php

namespace App\Domain;

/** Materi 6 - Inheritance: child dari ArtPiece. */
class PaintingArt extends ArtPiece
{
    public function __construct(
        string $title,
        string $artistName,
        int $year,
        float $startingPrice,
        private float $widthCm,
        private float $heightCm,
        private string $medium,
        float $currentBid = 0,
        bool $auctionOpen = false,
    ) {
        parent::__construct($title, $artistName, $year, $startingPrice, $currentBid, $auctionOpen);
    }

    public function getWidthCm(): float { return $this->widthCm; }
    public function getHeightCm(): float { return $this->heightCm; }
    public function getMedium(): string { return $this->medium; }

    public function setWidthCm(float $widthCm): void
    {
        if ($widthCm <= 0) {
            throw new \InvalidArgumentException('Lebar harus lebih dari 0.');
        }
        $this->widthCm = $widthCm;
    }

    public function setHeightCm(float $heightCm): void
    {
        if ($heightCm <= 0) {
            throw new \InvalidArgumentException('Tinggi harus lebih dari 0.');
        }
        $this->heightCm = $heightCm;
    }

    public function setMedium(string $medium): void
    {
        $this->medium = trim($medium);
    }

    public function getCategoryLabel(): string
    {
        return 'Lukisan';
    }

    // Override: nilai asuransi dari luas kanvas
    public function calculateInsuranceValue(): float
    {
        $area = $this->widthCm * $this->heightCm;

        return ($this->getStartingPrice() * 0.5) + ($area * 150);
    }

    public function getDescription(): string
    {
        return parent::getDescription() . sprintf(' - %s, %.0f x %.0f cm', $this->medium, $this->widthCm, $this->heightCm);
    }
}
