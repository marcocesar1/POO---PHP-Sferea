<?php

/*
    Una excepción es una clase que define un mensaje y un código de error.
    Nos ayudan a tener un control de errores en nuestro código,
    ya que podemos lanzar excepciones cuando algo no es esperado y tomar decisiones en función de ellas.
    Tambíen pueden ser lanzadas por alguna libreria externa como una inserción en una base de datos.
    
    Estas excepciones las podemos manejar con un bloque try/catch.
*/

// Ejemplo de una excepción personalizada
class InvalidInputException extends Exception
{
    public function __construct($message, $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

class UserService
{
    public function create(string $name, string $email, string $password): void
    {
        if (empty($name) || empty($email) || empty($password)) {
            throw new InvalidInputException('Todos los campos son obligatorios');
        }
    }
}

class UserController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function create(string $name, string $email, string $password): void
    {
        try {
            $this->userService->create($name, $email, $password);
        } catch (InvalidInputException $e) {
            echo $e->getMessage();
        }
    }
}