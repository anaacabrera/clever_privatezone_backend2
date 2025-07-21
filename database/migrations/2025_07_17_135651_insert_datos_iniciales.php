<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('roles')->insert([
            ['nombre' => 'Admin'],
            ['nombre' => 'User'],
        ]);

        // Valoraciones
        DB::table('valoraciones')->insert([
            ['valor' => 'Mala'],
            ['valor' => 'Regular'],
            ['valor' => 'Normal'],
            ['valor' => 'Buena'],
            ['valor' => 'Muy buena'],
        ]);

        // Aplicaciones
        DB::table('aplicaciones')->insert([
            ['nombre' => 'CleverAudit', 'clave' => 1, 'logo' => '/img/logo_cleveraudit.png'],
            ['nombre' => 'CleverConsursal', 'clave' => 1, 'logo' => '/img/logo_cleverconcursal.png'],
            ['nombre' => 'CleverDocs', 'clave' => 0, 'logo' => '/img/logo_cleverdocs.png'],
            ['nombre' => 'CleverTime', 'clave' => 0, 'logo' => '/img/logo_clevertime.png'],
            ['nombre' => 'CleverGest', 'clave' => 1, 'logo' => '/img/logo_clevergest.png'],
            ['nombre' => 'CleverGpd', 'clave' => 0, 'logo' => null],
            ['nombre' => 'CleverAudit Demo', 'clave' => 0, 'logo' => null],
            ['nombre' => 'CleverConcursal Demo', 'clave' => 0, 'logo' => null],
            ['nombre' => 'CleverSnipper', 'clave' => 1, 'logo' => null],
        ]);

        // Usuario administrador
        DB::table('usuarios')->insert([
            [
                'userName' => 'admin',
                'email' => 'anacabrerallorente11@gmail.com',
                'passwd' => '$2y$12$pgSdq37pYnv1aS06uFekAO.RWheq4nYbDSGNadpOvwgn8zUHfE9na',
                'nombre' => 'Ana',
                'apellido' => 'Cabrera',
                'CIF' => null,
                'paisCompany' => null,
                'telefono' => null,
                'direccion' => null,
                'localidad' => null,
                'provincia' => null,
                'CP' => null,
                'activo' => true,
                'cta_contable' => '1',
                'createdAtDate' => '2025-07-15',
                'createdAtTime' => '11:18:07',
                'rol_id' => 1,
            ]
        ]); //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('usuarios')->where('userName', 'administrador')->delete();
        DB::table('aplicaciones')->whereIn('nombre', [
            'CleverAudit',
            'CleverConsursal',
            'CleverDocs',
            'CleverTime',
            'CleverGest',
            'CleverGpd',
            'CleverAudit Demo',
            'CleverConcursal Demo',
            'CleverSnipper',
        ])->delete();
        DB::table('valoraciones')->whereIn('valor', ['Mala', 'Regular', 'Normal', 'Buena', 'Muy buena'])->delete();
        DB::table('roles')->whereIn('nombre', ['Admin', 'User'])->delete();
    }
};
