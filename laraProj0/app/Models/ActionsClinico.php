<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Resources\Paziente;
use App\Models\Resources\DisturboMotorio;
use App\Models\Resources\DisturboPaziente;
use App\Models\Resources\StrumentoTerapeutico;
use App\Models\Resources\Clinico;
use App\Models\Resources\Messaggio;
use App\Models\Resources\Operazione;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class ActionsClinico extends Model
{
    public function getClinicoByIdUtente($id) {        
        $clinico = User::join('clinici', 'users.id','=','clinici.id_utente')
                    ->where('users.id', $id)
                    ->get()
                    ->first();
        return $clinico;
    }
    
    public function getAllPazientiByClinico($id) {
       $pazienti_del_clinico = User::join('pazienti', 'pazienti.id_utente', '=', 'users.id')
                                    ->join('clinici', 'clinici.cod_clinico', '=', 'pazienti.cod_clinico')
                                    ->where('clinici.id_utente', $id) 
                                    ->orderby('users.surname', 'asc')
                                    ->get();
        return $pazienti_del_clinico;
    }

    public function getDatiByPaziente($paziente_selezionato){
        $dati_paziente = Paziente::join('users', 'users.id', '=', 'pazienti.id_utente')
                            ->where('pazienti.cod_paziente', $paziente_selezionato)
                            ->get()[0];
        return $dati_paziente;
    }

    public function getEventiByPaziente($paziente_selezionato, $from, $disturbo = 0, $min = 1, $max = 10){
        
        $eventi = Paziente::join('disturbi_paziente', 'pazienti.cod_paziente', '=', 'disturbi_paziente.cod_paziente')
                                    ->join('disturbi_motori', 'disturbi_motori.cod_disturbo_motorio', '=', 'disturbi_paziente.cod_disturbo_motorio')
                                    ->join('eventi', 'eventi.cod_disturbo_paziente', '=', 'disturbi_paziente.cod_disturbo_paziente')
                                    ->where('pazienti.cod_paziente', $paziente_selezionato)
                                    ->where('eventi.intensita', '>=', $min)
                                    ->where('eventi.intensita', '<=', $max);
        if(!$disturbo){
            $eventi = $eventi->orderBy('eventi.orario', 'desc')
                            ->paginate(5);
        }
        else{
            $eventi = $eventi->where('disturbi_paziente.cod_disturbo_motorio', $disturbo)
                            ->orderBy('eventi.orario', 'desc')
                            ->paginate(5);
        }
                                    
        $eventi->appends(['paziente' => $paziente_selezionato, 'fromSelf' => $from, 'intens_min' => $min, 'intens_max' => $max])->links();
        return $eventi;
    }

    public function getTerapiaByPaziente($paziente_selezionato, $tipo){
        $terapia = Paziente::join('terapie', 'pazienti.cod_paziente', '=', 'terapie.cod_paziente')
                                ->join('strumenti_terapeutici', 'terapie.cod_strumento', '=', 'strumenti_terapeutici.cod_strumento')
                                ->where('pazienti.cod_paziente', $paziente_selezionato)
                                ->where('strumenti_terapeutici.tipo', $tipo)
                                ->where('terapie.isLast', true)
                                ->get()->first();                            
        return $terapia;    
    }

    public function getAllStrumentiTerapeutici($tipo){
        $strumenti = StrumentoTerapeutico::where('strumenti_terapeutici.tipo', $tipo)->get();
        return $strumenti;
    }

    public function changeLastTerapia($tipo, $cod_paziente) {
        $ultima_terapia = StrumentoTerapeutico::join('terapie', 'strumenti_terapeutici.cod_strumento', "=", 'terapie.cod_strumento')
                                            ->join('pazienti', 'pazienti.cod_paziente', '=', 'terapie.cod_paziente')
                                            ->where('terapie.cod_paziente', $cod_paziente)
                                            ->where('strumenti_terapeutici.tipo', $tipo)
                                            ->where('terapie.isLast', true)
                                            ->update(array('isLast' => false));
    }
    
    public function getDisturbiAssociati($paziente_selezionato){
        $disturbi_paziente = Paziente::join('disturbi_paziente', 'pazienti.cod_paziente', '=', 'disturbi_paziente.cod_paziente')
                                    ->join('disturbi_motori', 'disturbi_motori.cod_disturbo_motorio', '=', 'disturbi_paziente.cod_disturbo_motorio')
                                    ->where('pazienti.cod_paziente', $paziente_selezionato)
                                    ->get();
        return $disturbi_paziente;
    }

    public function getAllDisturbi(){
       $disturbi_motori = DisturboMotorio::all();
       return $disturbi_motori;
    }

    public function getDisturbiNonAssociati($cod_disturbo_motorio){
        $disturbi_non_associati = DisturboMotorio::where('disturbi_motori.cod_disturbo_motorio', $cod_disturbo_motorio)->get()[0];
        return $disturbi_non_associati;
    }

    public function dissociaDisturboById($cod_disturbo, $cod_paziente){
        $deleteClinico = DisturboPaziente::where('disturbi_paziente.cod_disturbo_motorio', $cod_disturbo)
                                ->where('disturbi_paziente.cod_paziente', $cod_paziente)
                                ->delete();
        return;     
    }
    
    public function getMessaggiRicevuti($id): LengthAwarePaginator{
        $messaggi_ricevuti = Messaggio::join('pazienti', 'pazienti.cod_paziente', '=', 'messaggi.cod_paziente')
                                        ->join('users', 'users.id', '=', 'pazienti.id_utente')
                                        ->where('messaggi.cod_clinico',$id)
                                        ->where('messaggi.mittente_clinico', false)
                                        ->orderby('messaggi.orario', 'desc')
                                        ->paginate(15);
        return $messaggi_ricevuti;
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
    
    public function getMessaggiNonLetti($id){
        $messaggiNonLetti = Messaggio::where('cod_paziente',$id)
                                    ->where('mittente_clinico',false)
                                    ->where('letta',false)
                                    ->get();
        return $messaggiNonLetti;
    }

    public function getNumeroMessaggiNonLetti($id){
        $contMessaggiNonLetti = Messaggio::where('cod_clinico',$id)
                                    ->where('mittente_clinico',false)
                                    ->where('letta',false)
                                    ->count();
        return $contMessaggiNonLetti;
    }

    public function getMessaggiInviati($id): LengthAwarePaginator{
        $messaggiInviati = Messaggio::join('pazienti', 'pazienti.cod_paziente', '=', 'messaggi.cod_paziente')
                                    ->join('users', 'users.id', '=', 'pazienti.id_utente')
                                    ->where('messaggi.cod_clinico', $id)
                                    ->where('messaggi.mittente_clinico', true)
                                    ->orderby('messaggi.orario', 'desc')
                                    ->paginate(15);
        return $messaggiInviati;
    }

    public function newOperazione($id, $desc, $cod_paziente = 0){
        $clinico = $this->getClinicoByIdUtente($id);
        $operazione = new Operazione;
        $operazione->cod_clinico = $clinico->cod_clinico;
        $operazione->desc_operazione = $desc;
        $operazione->cod_paziente = $cod_paziente;
        $operazione->isActionofClinico = true;
        $operazione->timestamp = date('Y-m-d H:i:s');
        
        $operazione->save();
    }
}
