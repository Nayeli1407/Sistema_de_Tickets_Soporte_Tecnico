<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ticket de Soporte</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 12px;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>TICKET DE SOPORTE</h1>

    <div class="box">
        <div><span class="label">N° Ticket:</span> {{ $ticket->id }}</div>
        <div><span class="label">Fecha:</span> {{ $ticket->created_at->format('d/m/Y H:i') }}</div>
        <div><span class="label">Estado:</span> {{ ucfirst($ticket->status) }}</div>
    </div>

    <div class="box">
        <div><span class="label">Cliente:</span> {{ $ticket->user->name }}</div>
        <div><span class="label">Correo:</span> {{ $ticket->user->email }}</div>
    </div>

    <div class="box">
        <div><span class="label">Técnico asignado:</span>
            {{ $ticket->technician?->name ?? 'No asignado' }}
        </div>
    </div>

    <div class="box">
        <div class="label">Descripción del problema</div>
        <p>{{ $ticket->form->description }}</p>
    </div>

    <div class="box">
        <div><span class="label">Prioridad:</span> {{ ucfirst($ticket->priority) }}</div>
        <div><span class="label">Categoría:</span> {{ $ticket->form->category->name ?? '-' }}</div>
    </div>

</body>

</html>
