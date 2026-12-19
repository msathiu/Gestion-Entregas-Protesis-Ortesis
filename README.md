# Sistema de Gestión de Prótesis y Órtesis

Aplicación web para la gestión y entrega de prótesis y órtesis, desarrollada con **PHP**, **Apache**, **PostgreSQL** y **Docker**.

## Requisitos previos

- [Docker](https://docs.docker.com/get-docker/)
- Docker Compose (v2)

## Estructura del proyecto

```text
BaseDatos2/
├── database/
│   ├── init/        # Scripts SQL de inicialización (esquema, roles, datos)
│   └── queries/     # Consultas SQL del proyecto
├── src/             # Código fuente de la aplicación PHP
├── Dockerfile
├── docker-compose.yml
├── .env
└── .gitignore
