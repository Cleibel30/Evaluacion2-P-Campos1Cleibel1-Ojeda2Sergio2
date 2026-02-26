# Universidad Politécnica Territorial de Aragua (UPTA)
## PNF en Informática

### Trayecto II Sección 1

### Integrantes del Equipo:
* Sergio Enrique Ojeda Rojas C.I: 31.261.016
* Cleibel Rafael Campos Sanchez C.I: 31.725.668

---

### Enunciado Asignado:
**9. Inmobiliaria Zona:**
Crear entidad Propiedad (Tabla Hija) que dependa de Zona (Tabla Padre) con los siguientes atributos:
* **id:** (Primary Key)
* **direccion:** string (required)
* **precio_alquiler:** numeric
* **habitaciones:** integer (min:1)
* **zona_id:** (Foreign Key)

---

### Instrucciones de Instalación y Ejecución

Sigue estos pasos para levantar el proyecto en tu entorno local:

1.  **Clonar el repositorio y entrar a la carpeta:**
    ```bash
    git clone [URL_DEL_TU_REPOSITORIO]
    cd [NOMBRE_DE_LA_CARPETA]
    ```

2.  **Instalar dependencias de PHP:**
    ```bash
    composer install
    ```

3.  **Instalar dependencias de Frontend:**
    ```bash
    npm install && npm run build
    ```

4.  **Configurar el entorno:**
    * Duplica el archivo de ejemplo para crear tu configuración:
        ```bash
        cp .env.example .env
        ```
    * Abre el archivo `.env` y configura tu base de datos (`DB_DATABASE`).

5.  **Generar la clave de la aplicación:**
    ```bash
    php artisan key:generate
    ```

6.  **Ejecutar migraciones (Crear tablas en la BD):**
    ```bash
    php artisan migrate
    ```

7.  **Iniciar el servidor local:**
    ```bash
    php artisan serve
    ```

El sistema estará disponible en: `http://127.0.0.1:8000/propiedades`

---


### Especificaciones del Sistema
* **Patrón MVC:** Implementación de rutas de recursos para el CRUD de propiedades.
* **Eloquent ORM:** Relación `belongsTo` definida en el Modelo Propiedad.
* **Validación:** Reglas aplicadas en el controlador para garantizar la integridad de los datos de alquiler.
* **Seguridad:** Protección de rutas y formularios mediante directivas `@csrf`.
