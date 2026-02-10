# ChemTech WordPress

Sitio web corporativo de **ChemTech S.A.**, desarrollado en **WordPress** con entorno local basado en **Docker**, **Nginx** y **MariaDB**.

Repositorio oficial:
[https://github.com/framosl/Chemtech_Wordpress](https://github.com/framosl/Chemtech_Wordpress)

---

## Descripción

Este proyecto corresponde al rediseño y desarrollo del sitio web institucional de **ChemTech S.A.**, empresa ecuatoriana con más de 30 años de experiencia en soluciones químicas para los sectores:

* Agrícola
* Industrial
* Acuícola

El sitio incluye:

* Página de inicio corporativa
* Sección **Quiénes somos**
* Catálogo de productos (Herbicidas y líneas relacionadas)
* Menú dinámico con subcategorías
* Página de contacto con formulario (WPForms)
* Diseño adaptable y orientado a imagen empresarial

---

## Tecnologías utilizadas

* WordPress
* PHP 8.x
* Nginx
* MariaDB
* Docker / Docker Compose
* HTML5 / CSS3
* JavaScript (animaciones básicas)
* WPForms
* WP Mail SMTP

---

## Requisitos

Antes de ejecutar el proyecto, asegúrate de tener instalado:

* Docker
* Docker Compose
* Git

Verificar instalación:

```bash
docker --version
docker compose version
git --version
```

---

## Instalación y ejecución

1. Clonar el repositorio

```bash
git clone https://github.com/framosl/Chemtech_Wordpress.git
cd Chemtech_Wordpress
```

2. Levantar los contenedores

```bash
docker compose up -d
```

3. Acceder al sitio

Frontend:

```
http://localhost:8090
```

Panel de administración:

```
http://localhost:8090/wp-admin
```

---

## Base de datos

Si necesitas respaldo:

Exportar base de datos:

```bash
docker exec -i chemtech_wordpress-db-1 \
mysqldump -u wpuser -pwppassword wordpress > backup.sql
```

---

## Configuración importante

### Enlaces permanentes

Ir a:

```
WordPress → Ajustes → Enlaces permanentes
```

Seleccionar:

```
Nombre de la entrada
```

---

### Correos (Formulario de contacto)

Plugin utilizado:

* WPForms
* WP Mail SMTP

Configuración recomendada:

* SMTP con Gmail
* Puerto: 587
* Seguridad: TLS

---

## Estructura del proyecto

```
Chemtech_Wordpress/
│
├── docker-compose.yml
├── nginx/
├── wordpress/
├── database/
└── backup.sql
```

---

## Funcionalidades destacadas

* Página “Quiénes somos” con:

  * Imagen corporativa
  * Misión y visión
  * Valores animados dinámicamente
* Catálogo de productos en tarjetas
* Menú con submenús e iconos
* Formulario de contacto funcional
* Diseño optimizado para empresa del sector químico

---

## Despliegue en producción

Para producción se recomienda:

* Hosting con soporte:

  * PHP 8+
  * MySQL/MariaDB
  * SSL
* Dominio propio
* Configurar SMTP real
* Optimización de imágenes y caché

---

## Autor

**Alex Ramos**
Desarrollador del proyecto ChemTech WordPress
GitHub: [https://github.com/framosl](https://github.com/framosl)

---

## Licencia

Este proyecto fue desarrollado con fines académicos y/o corporativos para ChemTech S.A.
