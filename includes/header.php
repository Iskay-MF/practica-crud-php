<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestion Backend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            padding-top: 20px; 
        }
        .navbar-brand { 
            font-weight: bold; letter-spacing: 1px; 
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-5">
    <div class="container">
        <a class="navbar-brand" href="/practica_backend_php/index.php">
            <i class="bi text-info"></i> MI SISTEMA
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/practica_backend_php/index.php">
                        <i class="bi bi-house-door"></i> Inicio
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/practica_backend_php/equipos/index.php">
                        <i class="bi bi-pc-display"></i> Equipos
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/practica_backend_php/eventos/index.php">
                        <i class="bi bi-calendar-event"></i> Eventos
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">