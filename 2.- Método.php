<?php

/*
    Un método es una función que pertenece a una clase.
    Pueden ser publicas, privadas, protected o estáticas.

    Públicas: son las que pueden ser llamadas desde cualquier parte del código.
    Privadas: son las que solo pueden ser llamadas desde el constructor o métodos de la misma clase.
    Protected: son las que solo pueden ser llamadas desde el constructor o métodos de la misma clase o clases que hereden de ella.
    Estáticas: Se pueden llamar sin necesidad de crear una instancia de la clase usando :: antes del nombre del método.
*/

    class Paypal
    {
        private string $apiKey;
        private string $apiPassword;

        public function __construct(string $apiKey, string $apiPassword)
        {
            $this->apiKey = $apiKey;
            $this->apiPassword = $apiPassword;
        }

        private function connect()
        {
            $apiKey = $this->getApiKey();
            $apiPassword = $this->getApiPassword();

            echo "Conectando con PayPal con clave $apiKey y contraseña $apiPassword";
        }

        public function processPayment(float $amount): string
        {
            $this->connect();

            return "Pago realizado con PayPal con monto de $amount";
        }

        private function getApiKey(): string
        {
            return $this->apiKey;
        }

        protected function getApiPassword(): string
        {
            return $this->apiPassword;
        }

        public static function getPayPalVersionApi(): string
        {
            return 'V3';
        }
    }

    $paypal = new Paypal('APIKEY-92292992', 'WQAlXcc.#1');

    // No se puede llamar directamente a un método privado
    echo $paypal->getApiKey();

    // No se puede llamar directamente a un método protected
    echo $paypal->getApiPassword();

    // Ejemplo de llamada a un método estático
    echo Paypal::getPayPalVersionApi();

    // Ejemplo de llamada a un método publico
    echo $paypal->processPayment(100);