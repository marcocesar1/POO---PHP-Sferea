<?php

/*
    This hace referencia a la clase actual
    Super hace referencia a la clase padre de la clase actual y es usado para acceder a atributos
    y métodos de la clase padre con la palabra reservada 'parent'.
*/

    class Vehicle
    {
        private string $brand;
        private string $model;

        public function __construct(string $brand, string $model)
        {
            $this->brand = $brand;
            $this->model = $model;
        }

        public function printData(): void
        {
            echo "Este vehículo es de la marca $this->brand y el modelo $this->model";
        }
    }

    class Bus extends Vehicle
    {
        public function __construct(string $brand, string $model)
        {
            parent::__construct($brand, $model);
        }

        public function printData(): void
        {
            parent::printData();
            echo "Este vehículo es un bus";
        }
    }

    $bus = new Bus('Mercedes', 'S-Class');
    $bus->printData();