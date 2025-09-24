<?php

/*
    Una interfaz es una clase que define los métodos que deben implementarse por una clase,
    basicamente podemos decir que es un 'contrato' que debe cumplir la clase que la implementa.

    Ejemplo: 
    En un sistema ECommerce donde se pueden realizar pagos por distintos proveedores,
    podemos definir una interfaz PaymentInterface que debe cumplir los método 'pay'
    que recibe un monto y procesa el pago.
    
    Otros casos de uso:
        - Sistema de Logs(Archivo, Base de datos, Datadog)
        - Sistema de Notificaciones(Email, SMS, WhatsApp)

    La ventaja es que podemos tener diferentes implementaciones de esa interfaz
    y poder usarla en distintos sitios del sistema, ademas de que tenemos bajo acoplamiento
    porque no estamos dependiento de ninguna clase concreta.
 */

    interface PaymentInterface
    {
        public function pay(float $amount): void;
    }

    class PayPal implements PaymentInterface
    {
        public function pay(float $amount): void
        {
            echo "Pago realizado con PayPal con monto de $amount";
        }
    }

    class Stripe implements PaymentInterface
    {
        public function pay(float $amount): void
        {
            echo "Pago realizado con Stripe con monto de $amount";
        }
    }

    class MercadoPago implements PaymentInterface
	{
		public function pay($amount): void
		{
			echo "Pago realizado con MercadoPago con monto de $amount";
		}
	}

    class PaymentService
    {
        private PaymentInterface $paymentProvider;

        public function __construct(PaymentInterface $paymentProvider)
        {
            $this->paymentProvider = $paymentProvider;
        }

        public function processPayment(float $amount): void
        {
            $this->paymentProvider->pay($amount);
        }
    }