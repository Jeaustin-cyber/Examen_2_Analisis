<?php

use App\Models\Cliente;
use App\Models\ItemReserva;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Tour;

function crearSalida(Tour $tour, int $cupos): Salida
{
    return Salida::create([
        'tour_id' => $tour->id,
        'fecha' => now()->addWeek(),
        'cuposDisponibles' => $cupos,
    ]);
}

function crearEscenario(): array
{
    $cliente = Cliente::create(['nombre' => 'María', 'correo' => 'maria@example.com']);
    $tour = Tour::create([
        'nombre' => 'Rincón de la Vieja',
        'precioPorPersona' => 50000,
        'duracionHoras' => 6,
    ]);

    return [$cliente, $tour];
}

test('una reserva válida con dos salidas se registra y descuenta los cupos', function () {
    [$cliente, $tour] = crearEscenario();
    $salidaA = crearSalida($tour, 10);
    $salidaB = crearSalida($tour, 5);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salidaA->id, 'cantidad_personas' => 3],
            ['salida_id' => $salidaB->id, 'cantidad_personas' => 2],
        ],
    ]);

    $respuesta->assertCreated();

    expect(Reserva::count())->toBe(1);
    expect(ItemReserva::count())->toBe(2);
    expect($salidaA->fresh()->cuposDisponibles)->toBe(7);
    expect($salidaB->fresh()->cuposDisponibles)->toBe(3);

    $reserva = Reserva::first();
    expect($reserva->cliente_id)->toBe($cliente->id);
    expect($reserva->total)->toBe(250000.0);

    $this->assertDatabaseHas('item_reservas', [
        'reserva_id' => $reserva->id,
        'salida_id' => $salidaA->id,
        'cantidadPersonas' => 3,
        'precioUnitario' => 50000,
    ]);
});

test('si la segunda salida no tiene cupos no se registra nada y los cupos no cambian', function () {
    [$cliente, $tour] = crearEscenario();
    $salidaA = crearSalida($tour, 10);
    $salidaB = crearSalida($tour, 1);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salidaA->id, 'cantidad_personas' => 3],
            ['salida_id' => $salidaB->id, 'cantidad_personas' => 2],
        ],
    ]);

    $respuesta->assertStatus(422);

    expect(Reserva::count())->toBe(0);
    expect(ItemReserva::count())->toBe(0);
    expect($salidaA->fresh()->cuposDisponibles)->toBe(10);
    expect($salidaB->fresh()->cuposDisponibles)->toBe(1);
});