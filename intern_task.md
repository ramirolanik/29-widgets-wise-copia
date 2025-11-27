# Tarea: Integración con la API de Wise

## Objetivo

Tu misión es construir una nueva funcionalidad desde cero. El objetivo es crear una página que se conecte a una API externa (la API de Wise), obtenga una lista de "tipos" y la muestre en un menú desplegable (`<select>`).

Esta tarea te enseñará el proceso completo de integrar un servicio.

## El Reto: Construir un Nuevo Servicio

Tendrás que crear un **nuevo Servicio de Laravel** (`WiseService`) que será el responsable de toda la comunicación con la API de Wise.

## El Flujo de la Aplicación

Recuerda cómo funciona una aplicación Laravel:

1.  **Ruta:** La URL que visita el usuario.
2.  **Controlador:** Recibe la petición y dirige el trabajo.
3.  **Servicio:** Contiene la lógica de negocio (en este caso, hablar con la API).
4.  **Vista:** Muestra la información al usuario.

Tu trabajo es construir todas estas piezas.

## El Paso a Paso

### Paso 1: La Configuración

Toda API necesita credenciales. En Laravel, estas se guardan en archivos de configuración para mantener el código limpio y seguro.

*   **Objetivo:** Añadir la configuración para la API de Wise.
*   **Pistas:**
    *   Abre el archivo `config/services.php`.
    *   Añade una nueva entrada para 'wise' que contenga su `url` y `apikey`. Puedes usar los otros servicios en el archivo como ejemplo para la estructura. Los valores que necesitas son:
        *   `url`: `https://api.wcx.cloud/core/v1/`
        *   `apikey`: fe12bd2b81324f14becbfe3fbe210c6a

### Paso 2: Crear el `WiseService`

Acá es donde vas a hacer la peticion a la API. Recorda, que Laravel tiene muchos comandos para crear este tipo de archivos, no es necesario que los crees manualmente.

*   **Objetivo:** Crear una nueva clase `WiseService` que se encargue de la comunicación con la API.
*   **Pistas:**
    *   Crea un nuevo archivo en `app/Services/WiseService.php`.
    *   Dentro, crea la clase `WiseService`.
    *   En el constructor (`__construct`), lee la configuración que añadiste en `config/services.php` para tener la URL y la API key listas para usar. La función `config('services.wise.url')` te será útil.
    *   Necesitarás usar el cliente HTTP de Laravel. Asegúrate de importar `use Illuminate\Support\Facades\Http;` al principio del archivo.

### Paso 3: Autenticación con la API

La API de Wise requiere un token de autenticación para cada petición. Tu primer paso dentro del servicio será obtener ese token.

*   **Objetivo:** Crear un método dentro de `WiseService` para obtener un token.
*   **Detalles de la API para autenticación:**
    *   **Endpoint:** `[url_base]/authenticate?user=svc_chat`
    *   **Método:** GET
    *   **Header requerido:** `x-api-key` (con el valor de tu configuración).
    *   **Respuesta:** Un JSON que contiene el token (ej: `{"token": "ey..."}`).
*   **Tu Tarea:**
    *   Crea un método `private function getToken()`.
    *   Dentro de este método, usa `Http::withHeaders(...)` para construir la petición.
    *   Realiza la llamada con `->get(...)`.
    *   Procesa la respuesta JSON y devuelve solo el token.

### Paso 4: Obtener los Datos

Una vez que tienes un método para obtener el token, puedes usarlo para hacer la petición de datos real.

*   **Objetivo:** Crear un método *público* en `WiseService` que devuelva la lista de tipos.
*   **Detalles de la API para obtener tipos:**
    *   **Endpoint:** `[url_base]/cases/types?fields=id%2Cname%2Cparent_id`
    *   **Método:** GET
    *   **Headers requeridos:**
        *   `x-api-key`
        *   `Authorization` con el valor `Bearer [el_token_que_obtuviste]`
*   **Tu Tarea:**
    *   Crea un método `public function getTypes()`.
    *   Dentro, primero llama a `$this->getToken()` para obtener un token fresco.
    *   Construye la nueva petición HTTP con los dos headers requeridos.
    *   Realiza la llamada y devuelve los datos.

### Paso 5: Conectar Todo (Ruta, Controlador, Vista)

Ahora que tu servicio está listo, úsalo.

1.  **Ruta:** Crea una nueva ruta en `routes/web.php` que apunte a un nuevo método en `WidgetController`.
2.  **Controlador:**
    *   Crea ese nuevo método en `WidgetController`.
    *   Asegúrate de que `WiseService` esté inyectado en el constructor del controlador para que puedas usarlo con `$this->wiseService`.
    *   Llama a tu método `$this->wiseService->getTypes()`.
    *   Pasa los datos que recibas a una nueva vista.
3.  **Vista:**
    *   Crea un nuevo archivo Blade en `resources/views`.
    *   Construye el HTML con un `<select>`.
    *   Usa un bucle `@foreach` para crear un `<option>` por cada tipo que recibiste del controlador.