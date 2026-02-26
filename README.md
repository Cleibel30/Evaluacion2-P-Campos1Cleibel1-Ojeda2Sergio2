# Universidad Politécnica Territorial de Aragua (UPTA)
## PNF en Informática

### Trayecto II Sección 1

### Integrantes del Equipo:
* Sergio Enrique Ojeda Rojas C.I: 31.261.016
* Cleibel Rafael Campos Sanchez C.I: 31.725.668

---

### Enunciado Asignado:
**9. Inmobiliaria Zona -> Propiedades:**
Crear entidad Propiedad (Tabla Hija) que dependa de Zona (Tabla Padre) con los siguientes atributos:
* **direccion:** string (required)
* **precio_alquiler:** numeric
* **habitaciones:** integer (min:1)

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
    * Abre el archivo `.env` y configura tu base de datos (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

5.  **Generar la clave de la aplicación:**
    ```bash
    php artisan key:generate
    ```

6.  **Ejecutar migraciones (Crear tablas en la BD):**
    *Nota: Se crearán las tablas 'zonas' (padre) y 'propiedades' (hija).*
    ```bash
    php artisan migrate
    ```

7.  **Iniciar el servidor local:**
    ```bash
    php artisan serve
    ```

El sistema estará disponible en: `http://127.0.0.1:8000/propiedades`

---
**Nota:** Este proyecto implementa el patrón MVC, Eloquent ORM para la persistencia de datos y validaciones robustas en los formularios según los requerimientos de la Fase III.