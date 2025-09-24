<?php

/*
    Una clase abstracta es una clase que no tiene métodos de implementación, a diferencia de una interfaz.
    no puede ser instanciada directamente, pero puede ser extendida por otras clases para implementar sus métodos.
    Puede contener métodos definidos o sin implementar.
    
    Ejemplo:
    Supongamos que tenemos un proyecto en Laravel es un sistema donde maneja
    diferentes CRUD (Crear, Leer, Actualizar, Eliminar) de diferentes entidades.

    Como todas las acciones CRUD se repiten para cada entidad, podemos crear una clase abstracta
    que contenga los métodos CRUD y luego extenderlas para cada entidad y un método abstracto
    para loguear cada acción realizada.
*/

    abstract class BaseCrud
    {
        private Entity $entity;

        public function __construct(Entity $entity)
        {
            $this->entity = $entity;
        }

        public function create(array $data): void
        {
            $this->entity->create($data);
        }

        public function read(int $id): void
        {
            $this->entity->read($id);
        }

        public function update(int $id, array $data): void
        {
            $this->entity->update($id, $data);
        }

        public function delete(int $id): void
        {
            $this->entity->delete($id);
        }

        abstract public function logAction(string $action, int $id): void;
    }

    class Entity
    {
        public function create(array $data): void
        {
            echo "Creando una entidad con los datos $data";
        }

        public function read(int $id): void
        {
            echo "Leyendo la entidad con id $id";
        }

        public function update(int $id, array $data): void
        {
            echo "Actualizando la entidad con id $id con los datos $data";
        }

        public function delete(int $id): void
        {
            echo "Eliminando la entidad con id $id";
        }
    }

    class UserEntity extends Entity{}
    class ProductEntity extends Entity{}

    class UserCrud extends BaseCrud
    {
        public function __construct(UserEntity $user)
        {
            parent::__construct($user);
        }

        public function logAction(string $action, int $id): void
        {
            echo "Usuario $action la entidad con id $id";
        }
    }

    class ProductCrud extends BaseCrud
    {
        public function __construct(ProductEntity $product)
        {
            parent::__construct($product);
        }

        public function logAction(string $action, int $id): void
        {
            echo "Producto $action la entidad con id $id";
        }
    }

    $userService = new UserCrud(new UserEntity());
    $productService = new ProductCrud(new ProductEntity());

    $userService->create(['name' => 'Marco']);
    $userService->logAction('create', 1);

    $productService->delete(10);
    $productService->logAction('delete', 10);