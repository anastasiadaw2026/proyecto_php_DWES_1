# CHUCHI -- Gestión de pedidos de sushi

Aplicación web desarrollada en PHP con arquitectura
**Modelo-Vista-Controlador (MVC)**. Permite consultar la carta del
restaurante, gestionar perfiles de usuario, realizar pedidos con
ofertas, generar facturas y consultar el ranking de mejores clientes.
Los usuarios con rol de administrador también pueden gestionar los
platos de la carta.

## Requisitos

-   PHP 8.0 o superior.
-   Servidor web compatible con PHP (por ejemplo, Apache/XAMPP) o el
    servidor integrado de PHP.
-   Permisos de lectura y escritura sobre los archivos de datos que
    modifica la aplicación.

## Puesta en marcha

1.  Copia la carpeta del proyecto en el directorio del servidor web, por
    ejemplo `htdocs` si utilizas XAMPP.
2.  Comprueba que están presentes los archivos de datos incluidos en
    `data/`, especialmente `menu.csv`.
3.  Configura los permisos de escritura para:
    -   `data/usuarios.json`
    -   `data/menu.csv`
    -   `data/pedidos.csv`
    -   La carpeta `img/avatares/`, donde se guardan los avatares
        subidos.
4.  Abre el proyecto desde el navegador, accediendo a la carpeta donde
    se encuentra `index.php`.

También puedes utilizar el servidor integrado de PHP. Desde la carpeta
del proyecto ejecuta:

``` bash
php -S localhost:8000
```

Después, abre `http://localhost:8080` en el navegador.

> **Importante:** la aplicación lee la carta desde `data/menu.csv`. Si
> sustituyes ese archivo por el proporcionado por el profesor, conserva
> el formato descrito más abajo y asegúrate de que las imágenes
> referenciadas estén en `img/platos/`.

## Funcionalidades

### Usuarios y perfiles

-   Inicio y cierre de sesión.
-   Registro y edición de perfiles.
-   Validación de los datos del perfil.
-   Selección de país a partir de `data/paises.csv`.
-   Selección de avatares predeterminados y subida de imágenes propias.

### Carta del restaurante

-   Consulta de platos organizados por categorías.
-   Visualización de precios, imágenes y alérgenos.
-   Gestión administrativa de la carta: añadir platos, modificar datos y
    eliminar platos.
-   Lectura y escritura de la carta en formato CSV.

### Pedidos y ofertas

-   Selección de cantidades de los distintos platos.
-   Validación de cantidades: no se admiten cantidades negativas ni
    superiores a 24 unidades por plato.
-   Los platos de las categorías Nigiri, Maki y Temaki se piden en
    cantidades pares.
-   Comprobación de ofertas antes de finalizar el pedido.
-   Descuento del 25 % en las bandejas que se forman con las cantidades
    correspondientes: 2 piezas de cada variedad de nigiri y 8 piezas de
    cada variedad de maki.
-   Cálculo del importe final y generación de una factura.
-   Registro de los pedidos realizados en `data/pedidos.csv`.

### Mejores clientes

-   Consulta de los cinco clientes con mayor gasto acumulado.
-   Cálculo del número de pedidos y del importe total gastado por cada
    cliente.

## Usuarios y permisos

Los permisos se controlan mediante roles en `middleware/Auth.php`.

  -----------------------------------------------------------------------
  Rol                                 Acceso
  ----------------------------------- -----------------------------------
  Invitado                            Página principal, acceso y
                                      creación/edición del perfil según
                                      el flujo de la aplicación.

  Cliente                             Funciones de usuario, pedidos,
                                      comprobación de ofertas,
                                      finalización de pedidos y mejores
                                      clientes.

  Administrador                       Funciones de cliente y gestión de
                                      la carta.
  -----------------------------------------------------------------------

Los usuarios de prueba son los que estén definidos en
`data/usuarios.json`. Las contraseñas y roles pueden consultarse en ese
archivo.

## Formato de `data/menu.csv`

El archivo utiliza **tabuladores** como separador y contiene cinco
campos por plato:

  Campo         Descripción
  ------------- --------------------------------
  `tipo`        Categoría del plato.
  `nombre`      Nombre del plato.
  `precio`      Precio del producto.
  `imagen`      Nombre del archivo de imagen.
  `alergenos`   Alérgenos separados por comas.

Ejemplo de una línea:

``` text
Nigiri    Salmón    1.95    nigiri_salmon.png    pescado
```

Las categorías contempladas por la aplicación son `Nigiri`, `Maki`,
`Temaki`, `Sashimi`, `Otros platos` y `Bebidas`.

Las fotografías de los platos se buscan en `img/platos/`. Si no se
encuentra la imagen indicada, la vista puede mostrar la imagen de estilo
de la categoría, situada en `img/estilos/`. Los iconos de alérgenos se
encuentran en `img/alergenos/`.

## Estructura del proyecto

``` text
sushi/
├── index.php
├── controllers/
│   └── Controller.php
├── middleware/
│   └── Auth.php
├── model/
│   ├── Modelo.php
│   ├── Usuario.php
│   ├── Menu.php
│   └── Pedido.php
├── views/
│   └── View.php
├── templates/
│   ├── t_landing.php
│   ├── t_perfil.php
│   ├── t_pedido.php
│   ├── t_factura.php
│   ├── t_carta.php
│   ├── t_mejores.php
│   └── t_error.php
├── data/
│   ├── usuarios.json
│   ├── menu.csv
│   ├── paises.csv
│   ├── pedidos.csv
│   └── avatares.txt
├── css/
│   └── estilo.css
└── img/
    ├── alergenos/
    ├── avatares/
    ├── estilos/
    └── platos/
```

## Organización MVC

-   **Modelo (`model/`):** contiene la lógica de acceso y tratamiento de
    los datos. `Usuario`, `Menu` y `Pedido` heredan de `Modelo`.
-   **Vista (`views/` y `templates/`):** genera el HTML y presenta las
    distintas páginas.
-   **Controlador (`controllers/`):** procesa las acciones solicitadas,
    coordina los modelos y selecciona las plantillas.
-   **Middleware (`middleware/Auth.php`):** determina si el usuario
    puede ejecutar cada acción según su rol.
-   **Controlador frontal (`index.php`):** inicia la sesión, identifica
    la acción solicitada, comprueba los permisos y delega su ejecución
    en el controlador.

## Archivos de datos

  -----------------------------------------------------------------------
  Archivo                             Uso
  ----------------------------------- -----------------------------------
  `data/usuarios.json`                Usuarios, credenciales, roles y
                                      datos de perfil.

  `data/menu.csv`                     Platos de la carta.

  `data/paises.csv`                   Países disponibles en el perfil.

  `data/pedidos.csv`                  Histórico de pedidos (usuario,
                                      fecha e importe).

  `data/avatares.txt`                 Relación de avatares
                                      predeterminados.
  -----------------------------------------------------------------------

## Tecnologías

-   PHP.
-   HTML.
-   CSS.
-   Sesiones de PHP para mantener el estado de autenticación y del
    pedido.
-   JSON y CSV para el almacenamiento de datos.

La lógica de la aplicación no depende de JavaScript propio. La
autenticación y el estado de la aplicación se gestionan mediante
sesiones de PHP.

## Registro de cambios

El siguiente historial presenta una propuesta de evolución por versiones
para documentar el desarrollo del proyecto:

-   **1.0:** creación de la estructura inicial y organización del
    proyecto mediante el patrón MVC.
-   **1.1:** incorporación del sistema de usuarios, autenticación,
    cierre de sesión y control de roles.
-   **1.2:** desarrollo de los perfiles, validación de datos personales,
    selección de países y gestión de avatares.
-   **1.3:** incorporación de la carta del restaurante, lectura del menú
    desde CSV y presentación de imágenes y alérgenos.
-   **1.4:** desarrollo del sistema de pedidos, validación de cantidades
    y cálculo de importes.
-   **1.5:** incorporación de la comprobación de ofertas, aplicación de
    descuentos, finalización de pedidos y generación de facturas.
-   **1.6:** incorporación del histórico y ranking de mejores clientes,
    junto con la gestión administrativa de la carta. Versión completa
    del proyecto.

------------------------------------------------------------------------

**Proyecto:** CHUCHI -- Gestión de pedidos de sushi\
**Versión documentada:** 1.6\
**Arquitectura:** Modelo-Vista-Controlador (MVC)
