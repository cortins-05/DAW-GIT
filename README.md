# API REST de Nutrición — TMB, Calorías y Macronutrientes

**Repositorio GitHub:** https://github.com/cortins-05/DAW-GIT.git

---

## Descripción

API REST desarrollada en **PHP puro (sin frameworks)** que permite calcular la Tasa Metabólica Basal (TMB), las calorías diarias totales (TDEE) y la distribución óptima de macronutrientes a partir de los datos físicos y de actividad del usuario.

---

## Tecnologías usadas

| Tecnología | Versión mínima |
|------------|----------------|
| PHP        | 8.0+           |
| Servidor   | PHP Built-in (`php -S`) |

No requiere frameworks, Composer ni dependencias externas.

---

## Características principales

- Routing limpio y desacoplado de la lógica de negocio
- Validación de todos los campos de entrada con mensajes de error descriptivos
- Respuestas siempre en JSON con códigos HTTP semánticos (200, 400, 404, 422)
- Código documentado con bloques **PHPDoc** en todas las funciones y archivos
- Endpoint `/api/plan` que ejecuta el flujo completo en una sola petición
- Manejo de errores centralizado sin warnings sin controlar

---

## Requisitos

- PHP 8.0 o superior instalado y disponible en el PATH
- Sin extensiones adicionales requeridas

---

## Instalación

```bash
# Clonar el repositorio
git clone https://github.com/cortins-05/DAW-GIT.git
cd DAW-GIT

# Arrancar el servidor de desarrollo desde la carpeta /api
php -S localhost:8000 -t api/
```

---

## Uso — Endpoints

### POST `/api/tmb`

Calcula la Tasa Metabólica Basal con la fórmula **Mifflin-St Jeor**.

**Request:**
```json
{
  "peso": 70,
  "altura": 175,
  "edad": 22,
  "sexo": "hombre"
}
```

**Response `200`:**
```json
{ "tmb": 1731.25 }
```

**Ejemplo curl:**
```bash
curl -X POST http://localhost:8000/api/tmb \
  -H "Content-Type: application/json" \
  -d '{"peso":70,"altura":175,"edad":22,"sexo":"hombre"}'
```

---

### POST `/api/calorias`

Calcula las calorías diarias totales (TDEE) a partir de la TMB y el nivel de actividad.

**Niveles de actividad válidos:** `sedentario` · `ligero` · `moderado` · `activo` · `muy_activo`

**Request:**
```json
{
  "tmb": 1731.25,
  "actividad": "moderado"
}
```

**Response `200`:**
```json
{ "calorias": 2683.44 }
```

**Ejemplo curl:**
```bash
curl -X POST http://localhost:8000/api/calorias \
  -H "Content-Type: application/json" \
  -d '{"tmb":1731.25,"actividad":"moderado"}'
```

---

### POST `/api/macros`

Calcula la distribución de macronutrientes en gramos.

| Macro         | Cálculo                                                         |
|---------------|-----------------------------------------------------------------|
| Proteínas     | `peso × 2` g                                                    |
| Grasas        | `(calorías × 25%) ÷ 9` g                                       |
| Carbohidratos | `(calorías - kcal_proteínas - kcal_grasas) ÷ 4` g              |

**Request:**
```json
{
  "peso": 70,
  "calorias": 2683.44
}
```

**Response `200`:**
```json
{
  "proteinas": 140.0,
  "grasas": 74.54,
  "carbohidratos": 286.71
}
```

**Ejemplo curl:**
```bash
curl -X POST http://localhost:8000/api/macros \
  -H "Content-Type: application/json" \
  -d '{"peso":70,"calorias":2683.44}'
```

---

### POST `/api/plan` *(endpoint completo)*

Ejecuta el flujo completo en una sola petición: calcula TMB, calorías y macros.

**Request:**
```json
{
  "peso": 70,
  "altura": 175,
  "edad": 22,
  "sexo": "hombre",
  "actividad": "moderado"
}
```

**Response `200`:**
```json
{
  "tmb": 1731.25,
  "calorias": 2683.44,
  "macros": {
    "proteinas": 140.0,
    "grasas": 74.54,
    "carbohidratos": 286.71
  }
}
```

**Ejemplo curl:**
```bash
curl -X POST http://localhost:8000/api/plan \
  -H "Content-Type: application/json" \
  -d '{"peso":70,"altura":175,"edad":22,"sexo":"hombre","actividad":"moderado"}'
```

---

## Códigos de respuesta HTTP

| Código | Significado                               |
|--------|-------------------------------------------|
| 200    | OK — operación completada con éxito       |
| 400    | Bad Request — JSON mal formado            |
| 404    | Not Found — ruta no existe                |
| 422    | Unprocessable Entity — error de validación |

---

## Estructura del proyecto

```
/
├── README.md              ← Esta documentación
└── /api
    ├── index.php          ← Punto de entrada, despacha al router
    ├── routes.php         ← Tabla de rutas y función route()
    ├── /handlers
    │   ├── tmb.php        ← POST /api/tmb — cálculo de TMB
    │   ├── calorias.php   ← POST /api/calorias — cálculo de TDEE
    │   ├── macros.php     ← POST /api/macros — distribución de macros
    │   └── plan.php       ← POST /api/plan — flujo completo
    └── /utils
        ├── validator.php  ← Funciones de validación reutilizables
        └── response.php   ← Funciones de respuesta JSON
```

---

## Documentación del código

Todo el código PHP está documentado con bloques **PHPDoc**. Ejemplo de las funciones principales:

```php
/**
 * Calcula la TMB usando la fórmula Mifflin-St Jeor
 *
 * @param float  $peso   Peso del usuario en kilogramos.
 * @param float  $altura Altura del usuario en centímetros.
 * @param int    $edad   Edad del usuario en años.
 * @param string $sexo   Sexo del usuario: 'hombre' o 'mujer'.
 * @return float TMB calculada en kcal/día.
 */
function calcularTMB(float $peso, float $altura, int $edad, string $sexo): float { ... }

/**
 * Envía una respuesta JSON con el código de estado HTTP indicado.
 *
 * @param array $data   Datos a serializar como JSON.
 * @param int   $status Código de estado HTTP (por defecto 200).
 * @return void
 */
function jsonResponse(array $data, int $status = 200): void { ... }
```

---

## Historial de commits

| # | Tipo | Descripción |
|---|------|-------------|
| 1 | `feat` | **Commit inicial del proyecto** — Estructura base: index.php, routes.php, utils/ (response, validator) y handlers (tmb, calorias, macros) |
| 2 | `docs` | **Añadir documentación completa** — README.md con descripción, ejemplos curl, tabla de endpoints, estructura del proyecto |
| 3 | `feat` | **Mejoras finales** — Endpoint `/api/plan` que encadena TMB → calorías → macros en una única petición |

---

## Autor

**Lucas Ortins Mendez**  
Proyecto desarrollado como ejercicio de **DAW** (Desarrollo de Aplicaciones Web).  
API construida en PHP 8 puro, sin frameworks, con separación de responsabilidades y documentación PHPDoc completa.
