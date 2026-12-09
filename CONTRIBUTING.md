# Guía de contribución

Gracias por contribuir al proyecto **benchmark-php**.

Este documento describe cómo preparar el entorno de desarrollo, trabajar con el repositorio, utilizar los hooks, ejecutar las comprobaciones, crear Pull Requests y fusionar cambios en la rama principal.

---

## Índice

- [Guía de contribución](#guía-de-contribución)
    - [Índice](#índice)
    - [1. Requisitos previos](#1-requisitos-previos)
    - [2. Preparar el entorno de desarrollo](#2-preparar-el-entorno-de-desarrollo)
    - [3. Flujo de trabajo con Git](#3-flujo-de-trabajo-con-git)
        - [3.1. Elegir una tarea (Issues)](#31-elegir-una-tarea-issues)
        - [3.2. Actualizar la rama principal](#32-actualizar-la-rama-principal)
        - [3.3. Crear una rama de trabajo](#33-crear-una-rama-de-trabajo)
        - [3.4. Realizar cambios y commits](#34-realizar-cambios-y-commits)
        - [3.5. Subir los cambios](#35-subir-los-cambios)
        - [3.6. Crear un Pull Request](#36-crear-un-pull-request)
        - [3.7. Contribuciones externas mediante Fork](#37-contribuciones-externas-mediante-fork)
            - [1. Crear un Fork](#1-crear-un-fork)
            - [2. Clonar el Fork](#2-clonar-el-fork)
            - [3. Configurar el repositorio original como upstream](#3-configurar-el-repositorio-original-como-upstream)
            - [4. Actualizar la rama principal y crear una rama de trabajo](#4-actualizar-la-rama-principal-y-crear-una-rama-de-trabajo)
            - [5. Realizar los cambios](#5-realizar-los-cambios)
            - [6. Subir los cambios a tu Fork](#6-subir-los-cambios-a-tu-fork)
            - [7. Crear un Pull Request](#7-crear-un-pull-request)
            - [8. Primera contribución: aprobación del CI](#8-primera-contribución-aprobación-del-ci)
            - [9. Mantener tu rama actualizada](#9-mantener-tu-rama-actualizada)
            - [10. Revisión e integración](#10-revisión-e-integración)
    - [4. Convenciones de código](#4-convenciones-de-código)
    - [5. Desarrollo de funcionalidades](#5-desarrollo-de-funcionalidades)
        - [5.1. Cómo añadir un algoritmo](#51-cómo-añadir-un-algoritmo)
    - [6. Pruebas y validaciones](#6-pruebas-y-validaciones)
    - [7. Revisión de Pull Requests](#7-revisión-de-pull-requests)
    - [8. Comunicación y colaboración](#8-comunicación-y-colaboración)
    - [9. Agradecimientos](#9-agradecimientos)

---

## 1. Requisitos previos

Antes de comenzar, asegúrate de disponer de las siguientes herramientas:

- Git para el control de versiones.

- PHP 8.3 o superior.

- Extensiones PHP: mbstring, openssl, curl, dom y xml.

- Composer 2 para la gestión de dependencias.

## 2. Preparar el entorno de desarrollo

Clona el repositorio:

```bash
git clone https://github.com/oscarab6/benchmark-php.git
cd benchmark-php
```

Instala las dependencias:

```bash
composer install
```

Activa los hooks de Git configurados en el proyecto:

```bash
git config core.hooksPath .githooks
```

Este último comando debe ejecutarse una sola vez por cada clon del repositorio. El hook de pre-commit ejecutará automáticamente PHP-CS-Fixer para aplicar las correcciones de formato antes de crear un commit.

Para arrancar el servicio en http://localhost:8080:

```bash
composer start
```

## 3. Flujo de trabajo con Git

Se utilizará un flujo de trabajo basado en ramas y Pull Requests, **squash and merge**. No se deben realizar cambios directamente sobre la rama main.

### 3.1. Elegir una tarea (Issues)

Todo el trabajo parte de un Issue:

1. Busca en la pestaña **Issues** uno que no tenga a nadie asignado. Los marcados con `good first issue` son un buen punto de partida.
2. **Comenta en el Issue que vas a trabajar en él** y espera a que un miembro del grupo te lo asigne. Así nadie más empieza la misma tarea.
3. Si quieres proponer algo que no está, abre antes un Issue con la plantilla _Enhancement_ o _Bug_ y espera a que el equipo lo valide.

### 3.2. Actualizar la rama principal

Antes de comenzar una nueva tarea, actualiza tu repositorio local:

```bash
git switch main
git pull origin main
```

### 3.3. Crear una rama de trabajo

Cada nueva funcionalidad, corrección o modificación debe desarrollarse en una rama independiente.
Se recomienda utilizar como prefijo el mismo tipo que llevará el commit:

| Prefijo     | Uso                                                       |
| ----------- | --------------------------------------------------------- |
| `feat/`     | Nuevas funcionalidades                                    |
| `fix/`      | Corrección de errores                                     |
| `docs/`     | Cambios en la documentación                               |
| `test/`     | Incorporación o modificación de pruebas                   |
| `refactor/` | Mejoras internas del código sin cambiar su comportamiento |
| `chore/`    | Configuración y mantenimiento                             |
| `ci/`       | Cambios en el pipeline de integración continua            |

Ejemplos:

```bash
git switch -c feat/quicksort
git switch -c fix/validacion-benchmark
git switch -c docs/actualizacion-readme
```

### 3.4. Realizar cambios y commits

Los commits deben seguir la convención Conventional Commits, utilizando mensajes descriptivos que indiquen claramente el propósito del cambio.

La estructura será:

**tipo(ámbito): descripción breve del cambio**

Los tipos principales que se utilizarán en el proyecto son:
| Tipo | Uso |
|---|---|
| `feat` | Incorporación de nuevas funcionalidades. |
| `fix` | Corrección de errores. |
| `docs` | Cambios en la documentación. |
| `chore` | Tareas de mantenimiento y configuración del proyecto. |
| `test` | Incorporación o modificación de pruebas. |
| `refactor` | Mejoras internas del código sin modificar su comportamiento. |
| `ci` | Cambios en el pipeline de integración continua. |

El ámbito `(scope)` es opcional y permite identificar la parte del proyecto afectada (`algorithms`, `benchmark`, `api`, `readme`…).

**Ejemplos de commits:**

```bash
git commit -m "feat(algorithms): añade QuickSort"
git commit -m "fix(api): devuelve 400 cuando falta el tamaño"
git commit -m "test(algorithms): cubre QuickSort con entradas repetidas"
git commit -m "docs(readme): documenta el arranque local"
git commit -m "chore(build): añade PHP-CS-Fixer para formateo automático"
git commit -m "ci: añade pipeline de CI con lint, test y package"
```

Se recomienda que los mensajes sean breves, claros y estén redactados en español de manera consistente, con el verbo en imperativo ("añade", "corrige").
Cada commit debe representar un cambio lógico y concreto. Se pueden realizar tantos commits como sean necesarios durante el desarrollo de una tarea.

### 3.5. Subir los cambios

Publica tu rama en GitHub:

```bash
git push -u origin nombre-de-tu-rama
```

### 3.6. Crear un Pull Request

Cuando termines tu trabajo, abre un Pull Request hacia la rama main usando la plantilla.
Antes de solicitar la integración, comprueba que:

- Los cambios corresponden al objetivo de la tarea.

- El código cumple las convenciones de estilo y los tests pasan en local (ver [6. Pruebas y validaciones](#6-pruebas-y-validaciones)).

- No se han introducido archivos innecesarios.

- La descripción del Pull Request explica claramente los cambios realizados.

- Si resuelve un Issue, la descripción incluye `Closes #N`, donde `N` es el número del Issue. Así GitHub lo cerrará automáticamente al fusionar.

- **El título del Pull Request sigue la convención de commits** (`tipo(ámbito): descripción`). Al hacer _Squash and merge_, el título se convierte en el mensaje del commit en main. Si el PR tiene varios commits, GitHub propone como título el nombre de la rama: cámbialo antes de fusionar.

Los Pull Requests deberán superar las comprobaciones automáticas de CI y obtener la revisión y aprobación correspondiente de los propietarios del código. El pipeline tiene tres checks obligatorios, encadenados (`lint` → `test` → `docker`):

| Check    | Qué comprueba                                                                                     |
| -------- | ------------------------------------------------------------------------------------------------- |
| `lint`   | `composer validate --strict` y formato con PHP-CS-Fixer                                           |
| `test`   | Todos los tests de PHPUnit. El informe aparece en el resumen (_Summary_) de la ejecución del CI   |
| `docker` | Que la imagen arranca y sirve por HTTP la salud, el benchmark de MergeSort y el error 404 de Slim |

Si main avanza mientras tu Pull Request está abierto, GitHub pedirá actualizar la rama antes de fusionar: pulsa **Update branch** en el Pull Request y espera a que el CI vuelva a pasar.

La integración se realizará mediante Squash and merge, de manera que todos los commits del Pull Request se combinen en un único commit en main.

### 3.7. Contribuciones externas mediante Fork

Los colaboradores externos que no dispongan de permisos de escritura en el repositorio deberán utilizar el flujo de trabajo basado en Forks para proponer cambios.

Este procedimiento permite desarrollar mejoras de forma independiente sin modificar directamente el repositorio original.

#### 1. Crear un Fork

Accede al repositorio original:

[https://github.com/oscarab6/benchmark-php](https://github.com/oscarab6/benchmark-php)

Pulsa el botón **Fork** de GitHub para crear una copia del repositorio en tu propia cuenta.

#### 2. Clonar el Fork

Clona tu copia personal del repositorio:

```bash
git clone https://github.com/USUARIO/benchmark-php.git
cd benchmark-php
```

Sustituye USUARIO por tu nombre de usuario de GitHub. Después, prepara el entorno como en el [apartado 2](#2-preparar-el-entorno-de-desarrollo) (`composer install` y `git config core.hooksPath .githooks`).

#### 3. Configurar el repositorio original como upstream

Añade el repositorio original como remoto para poder sincronizar los cambios:

```bash
git remote add upstream https://github.com/oscarab6/benchmark-php.git
```

Puedes comprobar los remotos configurados mediante:

```bash
git remote -v
```

#### 4. Actualizar la rama principal y crear una rama de trabajo

Sincroniza tu rama principal con los últimos cambios del repositorio original:

```bash
git fetch upstream
git switch main
git merge upstream/main
```

Crea una rama independiente para tu contribución:

```bash
git switch -c feat/nueva-funcionalidad
```

#### 5. Realizar los cambios

Implementa la funcionalidad, corrección o mejora siguiendo las convenciones de código y commits establecidas en este documento.

Comprueba que los cambios funcionan correctamente antes de enviarlos (`composer cs:check` y `composer test`).

#### 6. Subir los cambios a tu Fork

Publica tu rama en tu repositorio personal:

```bash
git push -u origin feat/nueva-funcionalidad
```

#### 7. Crear un Pull Request

Accede a GitHub y crea un Pull Request desde tu rama del Fork hacia el repositorio original.

Comprueba que la configuración sea:

- Base repository: oscarab6/benchmark-php.

- Base branch: main.

- Head repository: tu Fork personal.

- Compare branch: feat/nueva-funcionalidad.

Deja marcada la opción **Allow edits by maintainers**, para que el equipo pueda hacer pequeños ajustes en tu rama si hace falta.

Describe los cambios realizados, enlaza el Issue con `Closes #N` y explica por qué consideras que deberían incorporarse al proyecto.

#### 8. Primera contribución: aprobación del CI

Si es tu primera contribución a este repositorio, GitHub no ejecuta el CI automáticamente: verás el mensaje de que un mantenedor debe aprobar los workflows. Es una medida de seguridad de GitHub para los Pull Requests desde forks. Un miembro del grupo revisará los cambios y pulsará **Approve and run**. A partir de que se fusione tu primera contribución, ya no será necesario.

El informe de tests se publica en el resumen de la ejecución del CI, también en los Pull Requests desde forks: abre el check `test` del Pull Request, pulsa **Summary** y verás cada test con su resultado. También está disponible como artefacto `junit`.

#### 9. Mantener tu rama actualizada

Si main avanza mientras tu Pull Request está abierto, actualiza tu rama con los cambios del repositorio original:

```bash
git fetch upstream
git rebase upstream/main
git push --force-with-lease
```

`--force-with-lease` es necesario porque el rebase reescribe tus commits, pero, a diferencia de `--force`, no sobrescribe cambios que no tengas en local (por ejemplo, un ajuste que haya hecho un mantenedor).

#### 10. Revisión e integración

El equipo mantenedor revisará la propuesta, podrá solicitar modificaciones y comprobará que se cumplen los requisitos del proyecto.

Si el Pull Request es aprobado y supera las comprobaciones correspondientes, se integrará en main mediante **Squash and merge**.

No es necesario disponer de permisos de escritura en el repositorio original para realizar este procedimiento.

## 4. Convenciones de código

El proyecto sigue las convenciones de estilo PSR-12 de PHP. Para mantener la uniformidad del código se utiliza PHP-CS-Fixer. Antes de enviar los cambios, puedes comprobar el formato mediante:

```bash
composer cs:check
```

Si necesitas corregir automáticamente el formato:

```bash
composer cs:fix
```

Ten en cuenta que el hook de pre-commit también ejecuta las correcciones de formato automáticamente.

## 5. Desarrollo de funcionalidades

Al implementar nuevas funcionalidades:

- Mantén una estructura de código clara y organizada.

- Utiliza nombres descriptivos para clases, métodos y variables.

- Evita duplicar código cuando pueda reutilizarse una implementación existente.

- Gestiona adecuadamente los errores y las entradas no válidas.

- Mantén la compatibilidad con PHP 8.3: no uses funcionalidades de versiones posteriores (por ejemplo, _property hooks_ o `array_find()`, de PHP 8.4). El CI usa PHP 8.3 y fallará si lo haces.

- Respeta el contrato de la API acordado con el resto de los grupos del proyecto.

Las nuevas implementaciones de algoritmos deben mantener un comportamiento correcto y permitir evaluar su rendimiento de forma consistente.

### 5.1. Cómo añadir un algoritmo

Todos los algoritmos implementan la interfaz `App\Algorithm\Algorithm` (`src/Algorithm/Algorithm.php`). Usa `MergeSort` como ejemplo.

1. **Crea la clase** en `src/Algorithm/`, por ejemplo `QuickSort.php`, que implemente `Algorithm`:
    - `name()`: el nombre exacto del contrato, en minúsculas (`quicksort`).
    - `maxSize()`: el tamaño máximo admitido. Elígelo para que una petición con ese tamaño no tarde más de unos segundos (5 ejecuciones, incluida la generación de la entrada). Por ejemplo, un algoritmo O(n²) necesita un máximo mucho menor que MergeSort. La imagen Docker corta cada petición a los **30 s** y a los **128 MB** de memoria, pero PHP en la terminal (por ejemplo, con `composer test`) no tiene límite de tiempo: mide el máximo dentro del contenedor, como se explica en _Puesta en marcha con Docker_ del README.
    - `prepareInput(int $size)`: genera la entrada aleatoria. **No se mide**. Recibe el generador `Random\Randomizer` por el constructor, como `MergeSort`, para poder usar una semilla fija en los tests.
    - `execute(mixed $input)`: ejecuta el algoritmo. **Es lo único que se mide**.
2. **Regístrala** en `AlgorithmRegistry::withDefaults()` (`src/Algorithm/AlgorithmRegistry.php`):
    ```php
    return new self(
        new MergeSort(),
        new QuickSort(),
    );
    ```
3. **Añade sus tests unitarios** en `tests/Unit/Algorithm/`, por ejemplo `QuickSortTest.php`, siguiendo `MergeSortTest`: casos conocidos con _data provider_, una entrada aleatoria grande comparada con `sort()` de PHP y la generación de la entrada. Incluye también un test que compruebe que `AlgorithmRegistry::withDefaults()->get('quicksort')` devuelve tu clase. Ponlo en tu fichero de test y no en `AlgorithmRegistryTest`, para que los PR de distintos algoritmos no choquen en el mismo fichero.
4. **No hace falta tocar los tests de integración.** `BenchmarkEndpointTest` comprueba automáticamente que cada algoritmo registrado en `withDefaults()` responde 200 con su medición, así que el tuyo quedará probado de extremo a extremo en cuanto lo registres. El test del 501 elige por sí solo un algoritmo del contrato que siga pendiente (y se salta si ya no queda ninguno).
5. **Actualiza la tabla de algoritmos** del README.
6. Comprueba que todo pasa (`composer cs:check` y `composer test`) y abre el Pull Request enlazando el Issue con `Closes #N`.
7. Si otro PR de algoritmo se fusiona antes que el tuyo, tendrás que actualizar tu rama y aparecerá un conflicto en `withDefaults()` y en la tabla del README, porque todos los algoritmos se añaden en el mismo sitio. Resuélvelo conservando las dos líneas: la del otro algoritmo y la tuya.

## 6. Pruebas y validaciones

Los cambios deben comprobarse antes de solicitar su integración:

```bash
composer cs:check           # formato
composer test               # todos los tests
```

También se pueden ejecutar por separado:

```bash
composer test:unit          # tests/Unit: algoritmos y medición
composer test:integration   # tests/Integration: endpoints de la API
```

Las nuevas funcionalidades deben incluir pruebas que permitan verificar su comportamiento y detectar posibles regresiones. El CI ejecuta las mismas comprobaciones en cada Pull Request, y no se puede fusionar si alguna falla.

## 7. Revisión de Pull Requests

Todos los cambios deben integrarse mediante Pull Requests.

Durante la revisión:

- Los colaboradores pueden comentar y proponer mejoras.

- El autor debe atender las observaciones recibidas.

- Los propietarios del código revisarán los cambios correspondientes.

- No se debe integrar un Pull Request que tenga comprobaciones obligatorias fallidas o revisiones pendientes.

- Antes de pulsar _Squash and merge_, revisa que el título del commit siga la convención.

Una vez aprobado y validado, se utilizará **Squash and merge** para integrarlo en main.

## 8. Comunicación y colaboración

Si tienes dudas sobre una implementación, encuentras un error o quieres proponer una mejora:

- Consulta primero los Issues existentes.

- Si no existe uno relacionado, abre un nuevo Issue describiendo el problema o la propuesta.

- Antes de empezar una tarea, comenta en su Issue para que te la asignen (ver [3.1](#31-elegir-una-tarea-issues)).

- Evita duplicar tareas o implementar cambios que puedan entrar en conflicto con el trabajo de otros colaboradores.

- Coordina con el equipo cualquier modificación que afecte al contrato de la API compartida.

## 9. Agradecimientos

Gracias a todos los colaboradores que participan en el desarrollo de Benchmark PHP.
La colaboración, la revisión del código y el cumplimiento de estas pautas ayudan a mantener un proyecto organizado, mantenible y de calidad.
