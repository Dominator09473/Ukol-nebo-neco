<?php

class Car
{
    // Alespoň 3 vlastnosti
    public string $znacka;
    public string $barva;
    public int $kapacita;

    // Nová vlastnost pro uložení cestujících – výchozí prázdné pole
    public array $cestujici = [];

    // Konstruktor
    public function __construct(string $znacka, string $barva, int $kapacita)
    {
        $this->znacka = $znacka;
        $this->barva = $barva;
        $this->kapacita = $kapacita;
    }

    // Další metoda (navíc k konstruktoru)
    public function vypisCestujici(): void
    {
        echo "V autě {$this->znacka} ({$this->barva}) jedou tito cestující:\n";
        if (empty($this->cestujici)) {
            echo "  Auto je prázdné.\n";
        } else {
            foreach ($this->cestujici as $osoba) {
                echo "  - {$osoba->jmeno} ({$osoba->vek} let, cíl: {$osoba->cilovaStanice})\n";
            }
        }
        echo "\n";
    }

    // Metoda pro nastoupení cestujícího (tady zanořujeme objekt)
    public function nasednout(Passenger $cestujici): void
    {
        if (count($this->cestujici) >= $this->kapacita) {
            echo "Auto je plné! {$cestujici->jmeno} se nevejde.\n";
            return;
        }

        $this->cestujici[] = $cestujici;  // přidáme objekt do pole
        echo "{$cestujici->jmeno} nastoupil/a do auta.\n";
    }
}