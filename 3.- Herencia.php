<?php

/*
    La herencia es otro pilar de la programación orientada a objetos,
    permite que una clase herede atributos y métodos de otra clase con la palabra reservada 'extends'.

    Aunque la clase padre puede tener métodos y atributos propios,
    la clase hija puede sobreescribirlos o agregar nuevos.

    Ejemplo:
    En un sistema de gestión de empleados podemos tener distintos tipos de empleados,
    por ejemplo: programadores, doctores, etc.
    Podemos definir una clase 'Employee' que tenga atributos comunes a todos los empleados,
    y luego definir clases 'Programmer' y 'Doctor' que hereden de 'Employee' y agregan atributos específicos
    de cada tipo de empleado.
*/

    class Employee
    {
        private string $name;
        private string $email;

        public function __construct(string $name, string $email)
        {
            $this->name = $name;
            $this->email = $email;
        }

        public function getData(): array
        {
            return [
                'name' => $this->name,
                'email' => $this->email,
            ];
        }
    }

    class Programmer extends Employee
    {
        private string $programmingLanguage;

        public function __construct(string $name, string $email, string $programmingLanguage)
        {
            parent::__construct($name, $email);
            $this->programmingLanguage = $programmingLanguage;
        }

        public function getData(): array
        {
            $data = parent::getData();
            $data['programmingLanguage'] = $this->programmingLanguage;
            return $data;
        }
    }

    class Doctor extends Employee
    {
        private string $specialization;

        public function __construct(string $name, string $email, string $specialization)
        {
            parent::__construct($name, $email);
            $this->specialization = $specialization;
        }

        public function getData(): array
        {
            $data = parent::getData();
            $data['specialization'] = $this->specialization;
            return $data;
        }
    }

    $programmer = new Programmer('Martin', 'correo@ejemplo.com', 'PHP');
    $doctor = new Doctor('Joel', 'correo@ejemplo.com', 'Medicina');

    print_r($programmer->getData());
    print_r($doctor->getData());