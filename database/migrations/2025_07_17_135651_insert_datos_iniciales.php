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
            ['id' => 1, 'nombre' => 'CleverAudit', 'clave' => 1, 'logo' => '/img/logo_cleveraudit.png'],
            ['id' => 2,'nombre' => 'CleverConcursal', 'clave' => 1, 'logo' => '/img/logo_cleverconcursal.png'],
            ['id' => 3,'nombre' => 'CleverDocs', 'clave' => 0, 'logo' => '/img/logo_cleverdocs.png'],
            ['id' => 4,'nombre' => 'CleverTime', 'clave' => 0, 'logo' => '/img/logo_clevertime.png'],
            ['id' => 5,'nombre' => 'CleverGest', 'clave' => 1, 'logo' => '/img/logo_clevergest.png'],
            ['id' => 6,'nombre' => 'CleverGpd', 'clave' => 0, 'logo' => null],
            ['id' => 7,'nombre' => 'CleverTrack', 'clave' => 0, 'logo' => null],
            ['id' => 8,'nombre' => 'CleverAudit Demo', 'clave' => 0, 'logo' => null],
            ['id' => 9,'nombre' => 'CleverConcursal Demo', 'clave' => 0, 'logo' => null],
            ['id' => 10,'nombre' => 'CleverSnipper', 'clave' => 1, 'logo' => null],
            ['id' => 99, 'nombre' => 'Generica (interna)', 'clave' => 1, 'logo' => '/img/Logo_CleverBusiness.png'],
            
            
        ]);

        DB::table('grupos')->insert([
            ['id' => 1, 'nombre' => 'Alhos Group', 'aplicacion_id' => 99],
            ['id' => 5, 'nombre' => 'CleverAudit', 'aplicacion_id' => 1],
            ['id' => 6, 'nombre' => 'CleverGest', 'aplicacion_id' => 5],
            ['id' => 7, 'nombre' => 'CleverConcursal', 'aplicacion_id' => 2],
            ['id' => 8, 'nombre' => 'CleverConcursal Demo', 'aplicacion_id' => 9],
            ['id' => 10, 'nombre' => 'CleverDocs', 'aplicacion_id' => 3],
            ['id' => 11, 'nombre' => 'CleverTime', 'aplicacion_id' => 4],
            ['id' => 12, 'nombre' => 'CleverTrack', 'aplicacion_id' => 7],
            ['id' => 13, 'nombre' => 'Formación T01 AUDITORÍA DE CUENTAS CON TÉCNICAS AUTOMATIZADAS SEGÚN RLAC', 'aplicacion_id' => 1],
            ['id' => 14, 'nombre' => 'CleverAudit Demo', 'aplicacion_id' => 8],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('grupos')->whereIn('id', [1, 5, 6, 7, 8, 10, 11, 12, 13, 14])->delete();
        DB::table('aplicaciones')->whereIn('nombre', [
            'CleverAudit',
            'CleverConcursal',
            'CleverDocs',
            'CleverTime',
            'CleverGest',
            'CleverTrack',
            'CleverGpd',
            'CleverAudit Demo',
            'CleverConcursal Demo',
            'CleverSnipper',
            'Generica (interna)',
        ])->delete();
        DB::table('valoraciones')->whereIn('valor', ['Mala', 'Regular', 'Normal', 'Buena', 'Muy buena'])->delete();
        DB::table('roles')->whereIn('nombre', ['Admin', 'User'])->delete();
    }
};
