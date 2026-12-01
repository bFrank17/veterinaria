<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioVacunacion;
use App\Models\Vacunacion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class EnviarRecordatorios extends Command
{
    protected $signature = 'vetsystem:recordatorios {--dias=3 : Días de anticipación}';

    protected $description = 'Envía recordatorios de vacunación y desparasitación a los propietarios';

    /**
     * Busca las próximas dosis y envía un correo por cada una que no tenga recordatorio.
     */
    public function handle(): int
    {
        $pendientes = Vacunacion::pendientesDeRecordatorio((int) $this->option('dias'))
            ->with('mascota.propietario')
            ->get();

        foreach ($pendientes as $vacunacion) {
            Mail::to($vacunacion->mascota->propietario->email)->send(new RecordatorioVacunacion($vacunacion));
            $vacunacion->marcarRecordatorioEnviado();

            $this->line('Recordatorio enviado a '.$vacunacion->mascota->propietario->email.' ('.$vacunacion->mascota->nombre.')');
        }

        $this->info($pendientes->count().' recordatorio(s) enviado(s).');

        return self::SUCCESS;
    }
}
