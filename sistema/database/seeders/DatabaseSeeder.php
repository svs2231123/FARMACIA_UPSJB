<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Rol;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Random\Engine\Mt19937;
use Random\Randomizer;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Datos de prueba. Se puede ejecutar varias veces: firstOrCreate
     * busca por el campo único y solo inserta lo que falta.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Roles
            $rolAdmin = Rol::firstOrCreate(
                ['nombre' => 'Administrador'],
                ['descripcion' => 'Acceso total al sistema']
            );
            $rolFarmaceutico = Rol::firstOrCreate(
                ['nombre' => 'Farmacéutico'],
                ['descripcion' => 'Atención al cliente y registro de ventas']
            );

            // 2. Usuarios (contraseña solo para pruebas; el modelo la guarda cifrada)
            $admin = User::firstOrCreate(
                ['email' => 'admin@sanjuan.com'],
                [
                    'rol_id' => $rolAdmin->id,
                    'name' => 'Administrador',
                    'dni' => '40000001',
                    'phone' => '987654321',
                    'password' => '12345678',
                ]
            );
            $vendedor = User::firstOrCreate(
                ['email' => 'vendedor@sanjuan.com'],
                [
                    'rol_id' => $rolFarmaceutico->id,
                    'name' => 'María Quispe',
                    'dni' => '40000002',
                    'phone' => '987654322',
                    'tuition' => 'CQFP-12345',
                    'password' => '12345678',
                ]
            );

            // 3. Categorías
            $categorias = [];
            foreach ([
                'Analgésicos' => 'Alivian el dolor y reducen la fiebre',
                'Antibióticos' => 'Tratan infecciones causadas por bacterias',
                'Vitaminas' => 'Suplementos vitamínicos y minerales',
                'Antigripales' => 'Tratamiento para resfríos y congestión',
                'Gastrointestinales' => 'Antiácidos, digestivos y protectores gástricos',
                'Dermatológicos' => 'Cremas, pomadas y cuidado de la piel',
                'Primeros Auxilios' => 'Alcohol, gasas, vendas y antisépticos',
            ] as $nombre => $descripcion) {
                $categorias[$nombre] = Category::firstOrCreate(
                    ['name' => $nombre],
                    ['description' => $descripcion]
                );
            }

            // 4. Medicamentos: [categoría, nombre, precio, stock]
            $medicamentos = [];
            foreach ([
                ['Analgésicos', 'Paracetamol 500 mg x 10 tabletas', 3.50, 150],
                ['Analgésicos', 'Ibuprofeno 400 mg x 10 tabletas', 6.00, 80],
                ['Antibióticos', 'Amoxicilina 500 mg x 12 cápsulas', 12.50, 4],    // stock bajo
                ['Antibióticos', 'Azitromicina 500 mg x 3 tabletas', 18.00, 0],    // agotado
                ['Vitaminas', 'Vitamina C 1 g x 10 tabletas efervescentes', 15.90, 50],
                ['Vitaminas', 'Complejo B x 30 tabletas', 22.00, 8],               // stock bajo

                ['Analgésicos', 'Naproxeno 550 mg', 8.50, 120],
                ['Antigripales', 'Loratadina 10 mg', 4.00, 90],
                ['Antigripales', 'Panadol Antigripal x 10', 12.00, 75],
                ['Antigripales', 'Cetirizina 10 mg', 5.20, 0],                     // agotado
                ['Gastrointestinales', 'Omeprazol 20 mg', 6.50, 160],
                ['Gastrointestinales', 'Sal de Andrews x 20', 18.00, 60],
                ['Dermatológicos', 'Diclofenaco Gel 1%', 14.90, 45],
                ['Dermatológicos', 'Clotrimazol Crema 1%', 9.80, 9],               // stock bajo
                ['Primeros Auxilios', 'Alcohol Medicinal 70° 500 ml', 7.50, 200],
                ['Primeros Auxilios', 'Gasa Estéril 10x10 cm', 1.50, 180],
                ['Antibióticos', 'Cefalexina 500 mg', 16.50, 6],                   // stock bajo
                ['Vitaminas', 'Vitamina D3 2000 UI', 38.00, 35],
            ] as [$categoria, $nombre, $precio, $stock]) {
                $medicamentos[] = Medicine::firstOrCreate(
                    ['name' => $nombre],
                    [
                        'category_id' => $categorias[$categoria]->id,
                        'price' => $precio,
                        'stock' => $stock,
                    ]
                );
            }

            // 5. Clientes: [DNI, nombre, teléfono, edad]
            $clientes = [];
            foreach ([
                ['70000001', 'Carlos Ramírez Soto', '956123401', 34],
                ['70000002', 'Lucía Fernández Díaz', '956123402', 28],
                ['70000003', 'Jorge Huamán Torres', '956123403', 61],

                ['45872136', 'Rosa Mamani Condori', '987112204', 45],
                ['72659841', 'Luis Alberto Chávez Rojas', '954337810', 23],
                ['41236587', 'Ana María Flores Gutiérrez', '991204563', 52],
                ['76543219', 'Diego Salazar Paredes', '963551278', 19],
                ['43981265', 'Carmen Rosa Vargas Medina', '945870326', 39],
                ['10457823', 'Pedro Pablo Sánchez Cruz', '978465012', 67],
                ['47125896', 'Milagros Espinoza Cárdenas', '932018457', 31],
                ['70894523', 'José Antonio Ccahuana Apaza', '969743185', 26],
            ] as [$dni, $nombre, $telefono, $edad]) {
                $clientes[] = Customer::firstOrCreate(
                    ['dni' => $dni],
                    ['name' => $nombre, 'phone' => $telefono, 'age' => $edad]
                );
            }

            // 6. Ventas iniciales
            // El stock indicado arriba ya es el actual: las ventas de prueba no lo descuentan.
            [$paracetamol, $ibuprofeno, $amoxicilina, $azitromicina, $vitaminaC, $complejoB] = $medicamentos;

            // La venta "de hace un rato" no debe caer en el día anterior
            $haceUnRato = now()->subMinutes(30)->max(today());

            $this->crearVenta(now(), $clientes[0], $vendedor, [[$paracetamol, 4], [$vitaminaC, 1]]);
            $this->crearVenta($haceUnRato, $clientes[1], $admin, [[$amoxicilina, 2], [$ibuprofeno, 1]]);
            $this->crearVenta(now()->subDays(3), $clientes[2], $vendedor, [[$complejoB, 1], [$paracetamol, 6]]);
            $this->crearVenta(now()->subDays(7), $clientes[0], $vendedor, [[$azitromicina, 2], [$ibuprofeno, 3]]);

            // 7. Ventas adicionales (25), repartidas en el tiempo.
            // La semilla fija hace que cada ejecución elija lo mismo y no se dupliquen el mismo día.
            $azar = new Randomizer(new Mt19937(2026));

            foreach ($this->fechasAdicionales($azar) as $fecha) {
                $cliente = $clientes[$azar->getInt(0, count($clientes) - 1)];
                $usuario = [$admin, $vendedor][$azar->getInt(0, 1)];

                // Entre 1 y 4 medicamentos distintos
                $items = [];
                foreach ($azar->pickArrayKeys($medicamentos, $azar->getInt(1, 4)) as $indice) {
                    $items[] = [$medicamentos[$indice], $azar->getInt(1, 4)];
                }

                $this->crearVenta($fecha, $cliente, $usuario, $items);
            }
        });
    }

    /** @return Carbon[] */
    private function fechasAdicionales(Randomizer $azar): array
    {
        $fechas = [];
        $aLaHora = fn (Carbon $dia) => $dia->setTime($azar->getInt(8, 20), $azar->getInt(0, 59));

        // 5 de hoy, en horas distintas y nunca en el futuro
        $apertura = now()->hour >= 9 ? today()->setTime(8, 0) : today();
        $intervalo = intdiv((int) $apertura->diffInSeconds(now()), 6);
        for ($i = 1; $i <= 5; $i++) {
            $fechas[] = $apertura->copy()->addSeconds($intervalo * $i);
        }

        // 12 en los últimos 6 días: 2 por día
        for ($dias = 1; $dias <= 6; $dias++) {
            $fechas[] = $aLaHora(today()->subDays($dias));
            $fechas[] = $aLaHora(today()->subDays($dias));
        }

        // 5 de semanas anteriores del mes actual
        $inicioMes = today()->startOfMonth();
        $limite = today()->subDays(7)->min(today()->startOfWeek()->subDay())->max($inicioMes);
        $diasDisponibles = (int) $inicioMes->diffInDays($limite);
        for ($i = 0; $i < 5; $i++) {
            // Se reparten desde el inicio del mes hasta el límite
            $fechas[] = $aLaHora($inicioMes->copy()->addDays(intdiv($diasDisponibles * $i, 4)));
        }

        // 3 de meses anteriores, sin salir del año actual
        foreach ([2, 4, 6] as $meses) {
            $fechas[] = $aLaHora(today()->subMonthsNoOverflow($meses)->max(today()->startOfYear()));
        }

        return $fechas;
    }

    /** @param array<int, array{0: Medicine, 1: int}> $items */
    private function crearVenta(Carbon $fecha, Customer $cliente, User $usuario, array $items): void
    {
        $detalles = [];
        $total = 0;

        foreach ($items as [$medicamento, $cantidad]) {
            $subtotal = round($medicamento->price * $cantidad, 2);
            $total += $subtotal;
            $detalles[] = [
                'medication_id' => $medicamento->id,
                'amount' => $cantidad,
                'unit_price' => $medicamento->price,
                'subtotal' => $subtotal,
            ];
        }

        // Las ventas no tienen campo único: se considera repetida la del mismo día,
        // cliente y vendedor con los mismos medicamentos y cantidades
        $firma = fn ($filas) => collect($filas)
            ->map(fn ($fila) => $fila['medication_id'] . 'x' . $fila['amount'])
            ->sort()
            ->implode(',');

        $existe = Sale::with('details')
            ->where('customer_id', $cliente->idCliente)
            ->where('user_id', $usuario->id)
            ->whereDate('date', $fecha)
            ->get()
            ->contains(fn (Sale $venta) => $firma($venta->details) === $firma($detalles));

        if ($existe) {
            return;
        }

        $venta = new Sale([
            'customer_id' => $cliente->idCliente,
            'user_id' => $usuario->id,
            'date' => $fecha,
            'total' => round($total, 2),
        ]);
        // Dashboard y Reportes filtran por created_at
        $venta->created_at = $fecha;
        $venta->save();

        $venta->details()->createMany($detalles);
    }
}
