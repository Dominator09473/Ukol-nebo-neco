<?php

class Passenger
{
    // Alespoň 3 vlastnosti
    public string $jmeno;
    public int $vek;
    public string $cilovaStanice;

    // Konstruktor
    public function __construct(string $jmeno, int $vek, string $cilovaStanice)
    {
        $this->jmeno = $jmeno;
        $this->vek = $vek;
        $this->cilovaStanice = $cilovaStanice;
    }

    // Další metoda (navíc k konstruktoru)
    public function vystoupit(): void
    {
        echo "{$this->jmeno} vystupuje na stanici {$this->cilovaStanice}.\n";
    }
}