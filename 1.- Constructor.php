<?php

/*
    Un constructor es un método especial que se ejecuta automáticamente cuando
    se crea una nueva instancia de una clase. Lo podemos usar para inicializar los atributos
    de nuestra clase.

    Cuando nuestra case esta heredada de otra clase, el constructor de la clase padre se ejecuta
    automáticamente antes del constructor de la clase hija con la palabra reservada 'parent'.
*/

    // Ejemplo de constructor
    class Person
    {
        private string $name;
        private int $age;

        public function __construct(string $name, int $age)
        {
            $this->name = $name;
            $this->age = $age;
        }

        public function getData(): array
        {
            return [
                'name' => $this->name,
                'age' => $this->age,
            ];
        }
    }

    // Ejemplo de constructor heredado
    class Teacher extends Person
    {
        private string $certificate;
        private int $yearsOfExperience;

        public function __construct(string $name, int $age, string $certificate, int $yearsOfExperience)
        {
            parent::__construct($name, $age);
            $this->certificate = $certificate;
            $this->yearsOfExperience = $yearsOfExperience;
        }

        public function getData(): array
        {
            $data = parent::getData();
            $data['certificate'] = $this->certificate;
            $data['yearsOfExperience'] = $this->yearsOfExperience;
            return $data;
        }
    }

    $teacher = new Teacher('Marco', 25, 'C.A.D.E', 3);