<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use App\Models\Resources\Paziente;
use App\Models\Resources\Evento;
use App\Models\Resources\Messaggio;
use App\Models\Resources\Operazione;
use Illuminate\Support\Facades\Log;


class ActionsPaziente extends Model
{
    public function getPazienteByIdUtente($id) {
        
        $paziente = User::join('pazienti', 'users.id','=','pazienti.id_utente')
                    ->where('users.id', $id)
                    ->get()[0];
        return $paziente;
    }

    public function getTerapiaByPaziente($id, $tipo){
        $paziente_terapia = User::join('pazienti', 'users.id', '=', 'pazienti.id_utente')
                                    ->join('terapie', 'pazienti.cod_paziente', '=', 'terapie.cod_paziente')
                                    ->join('strumenti_terapeutici', 'terapie.cod_strumento', '=', 'strumenti_terapeutici.cod_strumento')
                                    ->where('users.id', $id)
                                    ->where('strumenti_terapeutici.tipo', $tipo)
                                    ->where('terapie.isLast', true)
                                    ->get()->first();
        return $paziente_terapia;    
    }

    public function terapiaVisualizzata($id){
        $paziente = Paziente::where('pazienti.id_utente', $id)
                                ->where('pazienti.nuovaTerapia', true)
                                ->update(array('nuovaTerapia' => false));
    }


    public function getAllEventiByPaziente($id): LengthAwarePaginator{
        $paziente_disturbo = User::join('pazienti', 'users.id', '=', 'pazienti.id_utente')
                                ->join('disturbi_paziente', 'pazienti.cod_paziente', '=', 'disturbi_paziente.cod_paziente')
                                ->join('disturbi_motori', 'disturbi_paziente.cod_disturbo_motorio', '=', 'disturbi_motori.cod_disturbo_motorio')
                                ->join('eventi', 'disturbi_paziente.cod_disturbo_paziente', '=', 'eventi.cod_disturbo_paziente')
                                ->where('pazienti.id_utente', $id)
                                ->orderBy('disturbi_motori.nome', 'asc')
                                ->paginate(10);
        return $paziente_disturbo;
    }

    public function getDisturbiByPaziente($id){
        $paziente_disturbi_associati = User::join('pazienti', 'users.id', '=', 'pazienti.id_utente')
                                ->join('disturbi_paziente', 'pazienti.cod_paziente', '=', 'disturbi_paziente.cod_paziente')
                                ->join('disturbi_motori', 'disturbi_paziente.cod_disturbo_motorio', '=', 'disturbi_motori.cod_disturbo_motorio')
                                ->where('pazienti.id_utente', $id)
                                ->get();
        return $paziente_disturbi_associati;  
    }

    public function getCodDistPazByCodPazECodDistMot($id_utente, $cod_disturbo_motorio){
        
        $cod_disturbo_paziente = User::join('pazienti', 'users.id', '=', 'pazienti.id_utente')
                                    ->join('disturbi_paziente', 'pazienti.cod_paziente', '=', 'disturbi_paziente.cod_paziente')
                                    ->join('disturbi_motori', 'disturbi_motori.cod_disturbo_motorio', '=', 'disturbi_paziente.cod_disturbo_motorio')
                                    ->where('pazienti.id_utente', $id_utente)
                                    ->where('disturbi_paziente.cod_disturbo_motorio', $cod_disturbo_motorio) 
                                    ->select('disturbi_paziente.cod_disturbo_paziente')
                                    ->get()[0]["cod_disturbo_paziente"];
        return $cod_disturbo_paziente;
    }   

    public function getEventoById($id_evento){
        $evento = Evento::join('disturbi_paziente', 'disturbi_paziente.cod_disturbo_paziente', '=', 'eventi.cod_disturbo_paziente')
                        ->join('disturbi_motori', 'disturbi_motori.cod_disturbo_motorio', '=', 'disturbi_paziente.cod_disturbo_motorio')
                        ->where('eventi.cod_evento', $id_evento)
                        ->get()[0];
        return $evento;
    }

    public function deleteEventoById($evento){
        $delete_evento = Evento::where('eventi.cod_evento', $evento)
                                ->delete();
        return;
    }

    public function getMessaggiNonLetti($id){
        $messaggiNonLetti = Messaggio::where('cod_paziente',$id)
                                    ->where('mittente_clinico',true)
                                    ->where('letta',false)
                                    ->get();
        return $messaggiNonLetti;
    }

    public function getNumeroMessaggiNonLetti($id){
        $contMessaggiNonLetti = Messaggio::where('cod_paziente',$id)
                                    ->where('mittente_clinico',true)
                                    ->where('letta',false)
                                    ->count();
        return $contMessaggiNonLetti;
    }
    
    public function getMessaggiRicevuti($id): LengthAwarePaginator {
        $messaggiRicevuti = Messaggio::where('cod_paziente',$id)
                                    ->where('mittente_clinico', true)
                                    ->orderby('messaggi.orario', 'desc')
                                    ->paginate(15);
        return $messaggiRicevuti;
    }

    public function getMessaggioByCod($cod_messaggio){
        $messaggio = Messaggio::where('messaggi.cod_messaggio', $cod_messaggio)->get()->first();
        return $messaggio;
    }

    public function messaggioLetto($messaggio_selezionato){
        $messaggio_letto = Messaggio::where('messaggi.cod_messaggio', $messaggio_selezionato)
                                    ->where('messaggi.letta', false)
                                    ->update(array('letta' => true));
    }

    public function getMessaggiInviati($id): LengthAwarePaginator {
        $messaggiInviati = Messaggio::where('cod_paziente',$id)
                                    ->where('mittente_clinico', false)
                                    ->orderby('messaggi.orario', 'desc')
                                    ->paginate(15);
        return $messaggiInviati;
    }

    public function newOperazione($id, $desc, $cod_clinico = 0){
        $paziente = $this->getPazienteByIdUtente($id);
        $operazione = new Operazione;
        $operazione->cod_paziente = $paziente->cod_paziente;
        $operazione->desc_operazione = $desc;
        $operazione->cod_clinico = $cod_clinico;
        $operazione->isActionofClinico = false;
        $operazione->timestamp = date('Y-m-d H:i:s');
        
        $operazione->save();
    }
    
}
