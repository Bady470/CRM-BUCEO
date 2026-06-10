# CRM Buceo Providencia

Este es un sistema de CRM (Customer Relationship Management) desarrollado para la gestión de clientes, viajes y pagos de la escuela de buceo "Buceo Providencia".

## Sobre el Proyecto

El objetivo de este CRM es centralizar y optimizar la gestión de la información de los clientes (leads), los viajes de buceo ofrecidos, y el estado de los pagos de cada cliente, facilitando el seguimiento y la administración del negocio.

### Características Principales

*   Gestión de Leads/Clientes.
*   Gestión de Viajes y sus costos.
*   Registro y seguimiento de Pagos (reserva, segundo pago, saldo final).
*   Filtrado de pagos por estado (Pendiente, Pagado, Atrasado).

## Tecnologías Utilizadas

*   **Framework:** [Laravel](https://laravel.com/)
*   **Lenguaje:** PHP
*   **Base de Datos:** MySQL
*   **Servidor de Desarrollo:** [Laragon](https://laragon.org/)
*   **Gestor de Dependencias:** [Composer](https://getcomposer.org/)

## Requisitos Previos

Asegúrate de tener instalado lo siguiente en tu entorno de desarrollo local:

*   [Laragon](https://laragon.org/download/) (o un entorno equivalente como XAMPP, WAMP).
*   [Composer](https://getcomposer.org/download/)
*   Git

## Inicialización del Proyecto

Sigue estos pasos para configurar y levantar el proyecto en tu entorno local con Laragon:

1.  **Clonar el repositorio:**
    Abre la terminal de Laragon (o tu terminal preferida) en el directorio `c:\laragon\www` y clona el proyecto.
    ```bash
    git clone <url-del-repositorio> crm-buceo-providencia
    ```

2.  **Navegar al directorio del proyecto:**
    ```bash
    cd crm-buceo-providencia
    ```

3.  **Instalar dependencias de PHP:**
    ```bash
    composer install
    ```

4.  **Crear el archivo de entorno:**
    Copia el archivo de configuración de ejemplo para crear el tuyo.
    ```bash
    copy .env.example .env
    ```

5.  **Generar la clave de la aplicación:**
    ```bash
    php artisan key:generate
    ```

6.  **Configurar la base de datos:**
    Abre el archivo `.env` en la raíz del proyecto y configura los detalles de tu base de datos. Por defecto en Laragon sería algo así:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=crm_buceo_providencia
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    *Nota: Asegúrate de crear primero una base de datos vacía llamada `crm_buceo_providencia` usando HeidiSQL u otra herramienta de administración.*

7.  **Ejecutar las migraciones:**
    Esto creará todas las tablas necesarias en la base de datos.
    ```bash
    php artisan migrate
    ```

## Uso

Una vez terminada la configuración, si tienes Laragon encendido, puedes acceder automáticamente a tu proyecto mediante la URL amigable:

`http://crm-buceo-providencia.test`
