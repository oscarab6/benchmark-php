# Microservicio PHP · Benchmark de algoritmos

[![CI](https://github.com/oscarab6/benchmark-php/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/oscarab6/benchmark-php/actions/workflows/ci.yml)

Microservicio en PHP del **proyecto global** de Prácticas Continuas (Máster en Ingeniería del Software, Universidad de Murcia).

Recibe un algoritmo clásico y un tamaño de entrada, lo ejecuta 5 veces y devuelve la **mediana** del tiempo de ejecución en milisegundos. El frontend del proyecto consulta este servicio y los de los demás lenguajes para comparar su rendimiento.

## Algoritmos

| Algoritmo                            | Nombre en la API | Estado             | Tamaño máximo |
| ------------------------------------ | ---------------- | ------------------ | ------------- |
| MergeSort                            | `mergesort`      | ✅ Implementado    | 1.000.000     |
| QuickSort                            | `quicksort`      | ✅ Implementado    | 1.000.000     |
| InsertionSort                        | `insertionsort`  | ⏳ Pendiente (501) | —             |
| SelectionSort                        | `selectionsort`  | ✅ Implementado | 10.000             |
| Fibonacci (`F(n) mod 1.000.000.007`) | `fibonacci`      | ✅ Implementado    | 10.000.000    |
| Multiplicación de matrices           | `matmul`         | ⏳ Pendiente (501) | —             |

¿Quieres implementar alguno? Mira los issues abiertos y la sección _Cómo añadir un algoritmo_ de [CONTRIBUTING.md](CONTRIBUTING.md).

## API

> El contrato es el común del proyecto global y se debe mantener igual en todos los lenguajes.

| Método | Ruta                | Descripción         |
| ------ | ------------------- | ------------------- |
| `POST` | `/api/v1/benchmark` | Mide un algoritmo   |
| `GET`  | `/health`           | Estado del servicio |

### `POST /api/v1/benchmark`

```http
POST /api/v1/benchmark
Content-Type: application/json

{ "algorithm": "mergesort", "size": 10000 }
```

- `algorithm` (texto, obligatorio): nombre del algoritmo. No distingue mayúsculas.
- `size` (entero, obligatorio): tamaño de la entrada, entre 1 y el máximo del algoritmo.

Respuesta `200 OK`:

```json
{
    "language": "php",
    "algorithm": "mergesort",
    "size": 10000,
    "timeMs": 8.304522,
    "runs": 5
}
```

**Cómo se mide:** el algoritmo se ejecuta 5 veces, cada una con una entrada aleatoria nueva. La generación de la entrada no cuenta en el tiempo: solo se mide la ejecución, con `hrtime()`. `timeMs` es la mediana de las 5 ejecuciones en milisegundos, con la precisión del reloj (nanosegundos, es decir, hasta 6 decimales).

Con el tamaño máximo, la petición completa tarda unos segundos, porque son 5 ejecuciones más la generación de las entradas.

### `GET /health`

```json
{ "status": "UP" }
```

### Errores

Todos los errores devuelven un JSON con el motivo:

```json
{ "error": "El tamaño debe estar entre 1 y 1000000 (recibido: 0)" }
```

| Código                      | Cuándo                                                                                                                                                                                                |
| --------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `400 Bad Request`           | El cuerpo no es un objeto JSON, falta la cabecera `Content-Type: application/json`, falta `algorithm` o `size`, `size` no es un entero o está fuera de rango, o el algoritmo no existe en el contrato |
| `501 Not Implemented`       | El algoritmo existe en el contrato, pero aún no está implementado en PHP                                                                                                                              |
| `404 Not Found`             | La ruta no existe                                                                                                                                                                                     |
| `405 Method Not Allowed`    | Método incorrecto (p. ej. `GET /api/v1/benchmark`). La cabecera `Allow` indica los admitidos                                                                                                          |
| `500 Internal Server Error` | Error inesperado. El detalle solo queda en el log del servidor                                                                                                                                        |

## Requisitos para desarrollo local

- Git
- PHP 8.3 o superior, con las extensiones `mbstring`, `openssl`, `curl`, `dom` y `xml`
- Composer 2

## Puesta en marcha con Composer

```bash
git clone https://github.com/oscarab6/benchmark-php.git
cd benchmark-php
composer install
git config core.hooksPath .githooks   # activa el hook de pre-commit (una vez por clon)
```

### Arrancar el servicio

```bash
composer start
```

El servicio queda en http://localhost:8080. Para pararlo, `Ctrl+C`.

## Imagen publicada (ghcr.io)

Cada cambio que entra en `main` y cada versión se publican automáticamente como imagen Docker en GitHub Container Registry. Si solo quieres usar la API, no hace falta clonar el repositorio ni construir nada:

```bash
docker run -d --name benchmark-php -p 127.0.0.1:8080:8080 ghcr.io/oscarab6/benchmark-php:latest
```

Cuando `docker ps --filter name=benchmark-php` muestre `(healthy)`, la API estará en http://localhost:8080.

| Tag            | Qué contiene                         | Cuándo usarlo                                                      |
| -------------- | ------------------------------------ | ------------------------------------------------------------------ |
| `latest`       | Lo último de `main`                  | Desarrollo e integración con el frontend                           |
| `1.0.0`        | La versión `v1.0.0`; no cambia nunca | Despliegues reproducibles                                          |
| `1.0`, `1`     | La última versión 1.0.x y 1.x.x      | Recibir correcciones y algoritmos nuevos sin cambios incompatibles |
| `sha-<commit>` | Un commit concreto de `main`         | Saber exactamente qué código lleva una imagen                      |

Las versiones siguen [SemVer](https://semver.org/lang/es/): un algoritmo nuevo sube la versión menor (`1.1.0`), una corrección sube el parche (`1.0.1`) y solo un cambio incompatible del contrato de la API subiría la versión mayor (`2.0.0`). Las notas de cada versión están en [Releases](https://github.com/oscarab6/benchmark-php/releases).

La publicación la hace el workflow [`release.yml`](.github/workflows/release.yml).

## Puesta en marcha con Docker

Desde la raíz del repositorio, solo necesitas Docker para construir la imagen y arrancar la API en segundo plano.

```bash
docker build -t benchmark-php:local .
docker run -d --name benchmark-php -p 127.0.0.1:8080:8080 benchmark-php:local
docker ps --filter name=benchmark-php
```

Cuando la columna `STATUS` muestre `(healthy)`, la API estará lista en http://localhost:8080. Puedes [probar las dos rutas con curl](#probar-la-api-con-curl).

Puedes parar el contenedor y volver a arrancarlo más tarde.

```bash
docker stop benchmark-php
docker start benchmark-php
```

Cuando termines, para el contenedor y elimínalo. El último comando elimina también la imagen local si quieres liberar espacio.

```bash
docker stop benchmark-php
docker rm benchmark-php
docker image rm benchmark-php:local
```

## Probar la API con curl

```bash
curl http://localhost:8080/health

curl -X POST http://localhost:8080/api/v1/benchmark \
  -H "Content-Type: application/json" \
  -d '{"algorithm": "mergesort", "size": 10000}'
```

## Tests

```bash
composer test               # todos
composer test:unit          # unitarios: algoritmos y medición (tests/Unit)
composer test:integration   # integración: endpoints de la API (tests/Integration)
```

Los tests de integración no levantan ningún servidor: crean la misma aplicación que `public/index.php` y le pasan las peticiones directamente.

Si falla un test unitario, la pieza concreta está mal; si solo fallan los de integración, el problema está en cómo se conectan (rutas, JSON o errores).

## Formato del código

El estilo se basa en PSR-12 y se aplica con PHP-CS-Fixer:

```bash
composer cs:check   # comprueba el formato (falla si algo no cumple)
composer cs:fix     # lo corrige
```

El hook de pre-commit ejecuta `cs:fix` automáticamente en cada commit.

## Integración continua

Cada Pull Request y cada cambio en `main` ejecutan el workflow de [GitHub Actions](.github/workflows/ci.yml), con tres jobs encadenados:

1. `lint`: `composer validate --strict` y comprobación de formato.
2. `test`: todos los tests, con el informe de resultados en el resumen (_Summary_) de la ejecución.
3. `docker`: construye la imagen, espera a que esté `healthy` y comprueba por HTTP la salud, el benchmark de MergeSort y el error 404 de Slim.

Los tres son obligatorios para poder fusionar en `main`.

## Estructura

```
public/index.php        punto de entrada del servidor
src/
├── Algorithm/          interfaz Algorithm, algoritmos y AlgorithmRegistry
├── Benchmark/          medición: BenchmarkService, Statistics (mediana) y reloj
└── Http/               Slim: AppFactory (rutas), controladores y JsonErrorHandler
tests/
├── Unit/
└── Integration/
```

## Cómo contribuir

Consulta [CONTRIBUTING.md](CONTRIBUTING.md).
