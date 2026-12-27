<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use App\Models\Resources\Paziente;
use App\Models\Resources\Clinico;
use App\Models\Resources\DisturboMotorio;
use App\Models\Resources\Evento;
use App\Models\Resources\DisturboPaziente;
use App\Models\Resources\StrumentoTerapeutico;
use App\Models\Resources\Faq;
use App\Models\Resources\Terapia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class ActionsAmministratore extends Model
{
    public function getAllPazienti(): LengthAwarePaginator {
        $pazienti = User::join("pazienti", "users.id", "=", "pazienti.id_utente")
                        ->orderby('users.surname', 'asc')
                        ->paginate(10);

        return $pazienti;
    }

    public function getPazienteByIdUtente($id) {
        $paziente = User::join("pazienti", "users.id", "=", "pazienti.id_utente")
                        ->where("users.id", $id)
                        ->get()[0];
        return $paziente;
    }

    public function deletePazienteById($id) {
        $deletePaziente = User::where('users.id', $id)
                                ->delete();
        return;
    }


    public function getAllClinici(): LengthAwarePaginator {
        $clinici = User::join("clinici", "users.id", "=", "clinici.id_utente")
                        ->orderby('users.surname', 'asc')
                        ->paginate(10);
        return $clinici;
    }

    public function getClinicoByIdUtente($id) {
        $clinico = User::join("clinici", "users.id", "=", "clinici.id_utente")
                        ->where("users.id", $id)
                        ->get()[0];
        return $clinico;
    }

    public function deleteClinicoById($id) {
        $deleteClinico = User::where('users.id', $id)
                                ->delete();
        return;
    }

    public function getAllDisturbi(): LengthAwarePaginator {
        $disturbi = DisturboMotorio::orderby('disturbi_motori.nome', 'asc')
                                    ->paginate(3);
        return $disturbi;
    }

    public function getDisturboByCod($id) {
        $disturbo = DisturboMotorio::where("disturbi_motori.cod_disturbo_motorio", $id)
                        ->get()[0];
        return $disturbo;
    }

    public function deleteDisturboByCod($id) {
        $deleteClinico = DisturboMotorio::where('disturbi_motori.cod_disturbo_motorio', $id)
                                ->delete();
        return;
    }


    public function getAllStrumenti(): LengthAwarePaginator {
        $strumenti = StrumentoTerapeutico::orderby('strumenti_terapeutici.nome', 'asc')
                                ->paginate(10);

        return $strumenti;
    }

    public function getStrumentoByCod($id) {
        $strumento = StrumentoTerapeutico::where("strumenti_terapeutici.cod_strumento", $id)
                        ->get()[0];
        return $strumento;
    }

    public function deleteStrumentoByCod($id) {
        $deleteStrumento = StrumentoTerapeutico::where('strumenti_terapeutici.cod_strumento', $id)
                                ->delete();
        return;
    }

    public function getAllFAQ(): LengthAwarePaginator {
        $FAQs = Faq::orderby('faq.id', 'desc')
                ->paginate(2);
        return $FAQs;
    }

    public function getFAQById($id) {
        $FAQ = Faq::where("faq.id", $id)
                        ->get()[0];
        return $FAQ;
    }

    public function deleteFAQById($id) {
        $deleteFAQ = Faq::where('faq.id', $id)
                                ->delete();
        return;
    }

    public function countPazienti(){
        return Paziente::all()->count();
    }

    public function countClinici(){
        return Clinico::all()->count();
    }

    public function getAllPazientiNoPaginate(){
        $pazienti = User::join("pazienti", "users.id", "=", "pazienti.id_utente")
                        ->select('pazienti.cod_paziente', 'users.name', 'users.surname',
                                 DB::raw('(SELECT COUNT(terapie.cod_terapia) 
                                           FROM terapie JOIN pazienti ON terapie.cod_paziente = pazienti.cod_paziente
                                           GROUP BY terapie.cod_paziente) as num_cambi_terapia')/*,
                                 DB::raw('(SELECT  
                                           FROM terapie JOIN pazienti ON terapie.cod_pazienti = pazienti.cod_paziente
                                           GROUP BY terapie.cod_paziente) as num_cambi_terapia'),          */)
                        ->get();
        return $pazienti;
    }

    public function getAllDisturbiNoPaginate(){
        $disturbi = DisturboMotorio::select('disturbi_motori.cod_disturbo_motorio', 'disturbi_motori.nome', 'disturbi_motori.descrizione')
                        ->get();
        return $disturbi;
    }

    public function countTerapieByPaziente($paziente){
        $num_terapie = Terapia::where('terapie.cod_paziente', $paziente)->count();
        return $num_terapie;
    }


    public function countDisturbiByPaziente($paziente){
        $num_disturbi_paziente = DisturboPaziente::where('disturbi_paziente.cod_paziente', $paziente)->count();
        return $num_disturbi_paziente;
    }

    public function countEventiByPaziente($paziente){
        $num_eventi = Evento::join('disturbi_paziente', 'disturbi_paziente.cod_disturbo_paziente', '=', 'eventi.cod_disturbo_paziente')
                            ->where('disturbi_paziente.cod_paziente', $paziente)->count();
        return $num_eventi;
    }

    public function countEventiByDisturbo($disturbo){
        $num_eventi = Evento::join('disturbi_paziente', 'disturbi_paziente.cod_disturbo_paziente', '=', 'eventi.cod_disturbo_paziente')
                            ->where('disturbi_paziente.cod_disturbo_motorio', $disturbo)->count();
        return $num_eventi;
    }
}


