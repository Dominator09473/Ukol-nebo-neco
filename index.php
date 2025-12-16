<?php

// Načteme třídy
require_once 'passenger.php';
require_once 'car.php';

// Vytvoříme auto
$mojeAuto = new Car("Škoda Octavia", "stříbrná", 5);

// Vytvoříme cestující
$c1 = new Passenger("Pepa", 25, "Brno");
$c2 = new Passenger("Lenka", 22, "Praha");
$c3 = new Passenger("Tomáš", 30, "Ostrava");
$c4 = new Passenger("Katka", 28, "Plzeň");
$c5 = new Passenger("Honza", 35, "Brno");
$c6 = new Passenger("Lucka", 19, "Praha");  // tento se nevejde

echo "=== Start jízdy ===\n";

// Nastupování
$mojeAuto->nasednout($c1);
$mojeAuto->nasednout($c2);
$mojeAuto->nasednout($c3);
$mojeAuto->nasednout($c4);
$mojeAuto->nasednout($c5);
$mojeAuto->nasednout($c6);  // auto je plné

// Výpis aktuálního stavu
$mojeAuto->vypisCestujici();

// Někdo vystupuje
echo "=== Někdo vystupuje ===\n";
$c2->vystoupit();
$c5->vystoupit();

// Znovu výpis (po vystoupení se pole nezmění, ale můžeš to rozšířit o odstranění)
$mojeAuto->vypisCestujici();