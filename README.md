# Mini Servicio de Pedidos - Prueba Técnica

Este proyecto es una API REST desarrollada en Laravel 12 para la gestión y procesamiento asíncrono de pedidos.

![alt text](image.png)

## 🛠️ Tecnologías y Plus Técnicos
- Laravel 12 + PHP 8.4
- Livewire 3: Panel administrativo con actualización en tiempo real (Polling).
- Procesamiento Asíncrono: Uso de colas (Queues) para consumo de APIs externas.
- Docker (Sail): Entorno de desarrollo estandarizado.

## Instalación y Configuración

1. **Levantar el entorno con Docker:**
   ```bash
   ./vendor/bin/sail up -d

2. **Instalar dependencias de PHP:**
    ```bash
    ./vendor/bin/sail composer install

3. **Configurar el archivo .env:**
   **Asegúrate de tener configurado:**
   ```bash
    DB_CONNECTION=mysql
    QUEUE_CONNECTION=database
    APP_PORT=8080 (o el puerto configurado)

4. **Ejecutar migraciones:**
    ```bash
    ./vendor/bin/sail artisan migrate

**IMPORTANTE: Ejecutar el trabajador de colas:**
**Para procesar los pedidos en segundo plano, deja esta terminal abierta:**
```bash
./vendor/bin/sail artisan queue:work
```



**📑 Documentación de la API (Via Postman)**

1. Registrar un pedido
    ```bash
    URL: POST /api/orders
    Body (JSON):
    {
        "customer_name": "Tu Nombre",
        "customer_email": "correo@ejemplo.com",
        "total_amount": 100.00
    }
    ```
1. Listar pedidos
    ```bash 
    URL: GET /api/orders
2. Detalle de pedido
   ```bash
    URL: GET /api/orders/{id}

**🖥️ Vista de Usuario (Panel Livewire)**
Puedes visualizar los pedidos en tiempo real en: http://localhost:8080/orders-list

**🏗️ Requisitos de Arquitectura Cumplidos**

- Service Layer: La lógica de negocio reside en OrderService.
- Desacoplamiento: El consumo de la API externa está aislado en ExternalApiService.
- Inyección de Dependencias: Utilizada en controladores, servicios y Jobs.
- API Resources: Transformación de datos estandarizada para las respuestas JSON.
- Clean Controllers: Controladores livianos que delegan responsabilidades.
