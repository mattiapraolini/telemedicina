<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Resources\Amministratore;
use App\Models\ActionsAmministratore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\AddClinicoRequest;
use App\Http\Requests\AddDisturboRequest;
use App\Http\Requests\AddStrumentoTerapeuticoRequest;
use App\Http\Requests\AddFAQRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Resources\Clinico;
use App\Models\Resources\DisturboMotorio;
use App\Models\Resources\StrumentoTerapeutico;
use App\Models\Resources\Faq;


class AmministratoreController extends Controller
{
    protected $_amministratoreModel;

    public function __construct() {
        $this->_amministratoreModel = new ActionsAmministratore;
        $this->middleware('can:isAmministratore');
    }

    public function index(): View {
        return view('viewsAmministratore/homeAmministratore');
    }

    public function feedback($message){
        return view('viewsAmministratore/feedbackAmministratore')
                    ->with('message', $message);
    }

    /* ----------------------------------------------------------------------
        FUNZIONI PAZIENTI in AREA AMMINISTRATORE
       ---------------------------------------------------------------------- */
    public function showPazienti(): View {
        $pazienti = $this->_amministratoreModel->getAllPazienti();
        return view('viewsAmministratore/pazienti') 
                    ->with('pazienti', $pazienti);
    }

    public function confirmEliminaPazienti(): View {
        $idUtentiDaEliminare = $_GET['sel-patients'];
        $pazientiDaEliminare = [];
        foreach($idUtentiDaEliminare as $idUtente){
            $pazientiDaEliminare[] = $this->_amministratoreModel->getPazienteByIdUtente($idUtente);
        }

        return view('viewsAmministratore/confermaEliminaPazienti')
                    ->with('pazientiDaEliminare', $pazientiDaEliminare);
    }

    public function dropPazienti(): View {
        $idUtentiDaEliminare = $_POST['pazientiDaEliminare'];

        foreach($idUtentiDaEliminare as $id){
            $this->_amministratoreModel->deletePazienteById($id);
        }

        if(count($idUtentiDaEliminare) < 2) {
            $message = "Il paziente è stato cancellato";
        }
        else{
            $message = "I pazienti sono stati cancellati";
        }

        return $this->feedback($message);
    }


    /* ----------------------------------------------------------------------
        FUNZIONI CLINICI in AREA AMMINISTRATORE
       ---------------------------------------------------------------------- */
    public function showClinici(): View {
        $clinici = $this->_amministratoreModel->getAllClinici();
        return view('viewsAmministratore/clinici')
                    ->with('clinici', $clinici);
    }

    public function addClinico(): View {
        return view('viewsAmministratore/aggiungiClinico');
    }

    public function validateNuovoClinico(AddClinicoRequest $request): View {

        $user = new User;
        $user->name = $request->input('nome');
        $user->surname = $request->input('cognome');
        $user->data_di_nascita = $request->input('data_di_nascita');
        $user->email = $request->input('email');
        $user->username = $request->input('username');
        $user->password = Hash::make($request->input('password'));
        $user->tipo = "clinico";
        $user->save();

        $clinico = new Clinico();

        $foreign_key = User::where('username', $user->username)->get()[0]->id;

        $clinico->id_utente = $foreign_key;
        $clinico->ruolo = $request->input('ruolo');
        $clinico->specializzazione = $request->input('specializzazione');
        $clinico->save();

        $message = "Il clinico è stato aggiunto correttamente";
        return $this->feedback($message);
    }

    public function editClinico(): View {
        $utente_selezionato = $_GET['sel-clinici'][0];
        $clinico =  $this->_amministratoreModel->getClinicoByIdUtente($utente_selezionato);
        return view('viewsAmministratore/modificaClinico')
                                ->with('clinico', $clinico);

    }

    public function validateModificaClinico(AddClinicoRequest $request): View {
        $user = User::find($request->input('id'));
        $user->name = $request->input('nome');
        $user->surname = $request->input('cognome');
        $user->username = $request->input('username');
        $user->data_di_nascita = $request->input('data_di_nascita');
        $user->email = $request->input('email');

        if($request->input('password') === $user->password){
            $user->password = $request->input('password');
        }
        else{
            $user->password = Hash::make($request->input('password'));
        }
        $user->save();

        $clinico = Clinico::where('id_utente', $request->input('id'))->get()[0];
        $clinico->ruolo = $request->input('ruolo');
        $clinico->specializzazione = $request->input('specializzazione');
        $clinico->save();

        $message = "Il clinico è stato modificato correttamente";
        return $this->feedback($message);
    }

    public function confirmEliminaClinici(): View {
        $idUtentiDaEliminare = $_GET['sel-clinici'];
        $cliniciDaEliminare = [];

        foreach($idUtentiDaEliminare as $idUtente){
            $cliniciDaEliminare[] = $this->_amministratoreModel->getClinicoByIdUtente($idUtente);
        }

        return view('viewsAmministratore/confermaEliminaClinici')
                                ->with('cliniciDaEliminare', $cliniciDaEliminare);
    }

    public function dropClinici(): View {
        $idUtentiDaEliminare = $_POST['cliniciDaEliminare'];

        foreach($idUtentiDaEliminare as $id){
            $this->_amministratoreModel->deleteClinicoById($id);
        }

        if(count($idUtentiDaEliminare) < 2) {
            $message = "Il clinico è stato cancellato";
        }
        else{
            $message = "I clinici sono stati cancellati";
        }
        
        return $this->feedback($message);
    }

    /* ----------------------------------------------------------------------
        FUNZIONI DISTURBI in AREA AMMINISTRATORE
       ---------------------------------------------------------------------- */
    public function showDisturbi(): View {
        $disturbi = $this->_amministratoreModel->getAllDisturbi();
        return view('viewsAmministratore/disturbi')
                    ->with('disturbi', $disturbi);
    }

    public function addDisturbo(): View {
        return view('viewsAmministratore/aggiungiDisturbo');
    }

    public function validateNuovoDisturbo(AddDisturboRequest $request): View {        
        $disturbo = new DisturboMotorio;

        $disturbo->nome = $request->input('nome');
        $disturbo->descrizione = $request->input('descrizione');
        $disturbo->save();

        $message = "Il disturbo motorio è stato aggiunto correttamente";
        return $this->feedback($message);
    }

    public function editDisturbo(): View {
        $disturbo_selezionato = $_GET['sel-disturbi'][0];
        $disturbo =  $this->_amministratoreModel->getDisturboByCod($disturbo_selezionato);

        return view('viewsAmministratore/modificaDisturbo')
                                ->with('disturbo', $disturbo);

    }

    public function validateModificaDisturbo(AddDisturboRequest $request): View {
        $disturbo = DisturboMotorio::find($request->input('cod_disturbo_motorio'));

        $disturbo->nome = $request->input('nome');
        $disturbo->descrizione = $request->input('descrizione');
        $disturbo->save();

        $message = "Il disturbo è stato modificato correttamente";
        return $this->feedback($message);
    }

    public function confirmEliminaDisturbi(): View {
        $codDisturbiDaEliminare = $_GET['sel-disturbi'];
        $disturbiDaEliminare = [];

        foreach($codDisturbiDaEliminare as $cod_disturbo){
            $disturbiDaEliminare[] = $this->_amministratoreModel->getDisturboByCod($cod_disturbo);
        }

        return view('viewsAmministratore/confermaEliminaDisturbi')
                                ->with('disturbiDaEliminare', $disturbiDaEliminare);
    }

    public function dropDisturbi(): View {
        $codDisturbiDaEliminare = $_POST['disturbiDaEliminare'];

        foreach($codDisturbiDaEliminare as $cod_disturbo){
            $this->_amministratoreModel->deleteDisturboByCod($cod_disturbo);
        }

        if(count($codDisturbiDaEliminare) < 2) {
            $message = "Il disturbo è stato cancellato";
        }
        else{
            $message = "I disturbi sono stati cancellati";
        }
        
        return $this->feedback($message);
    }


    /* ----------------------------------------------------------------------
        FUNZIONI STRUMENTI TERAPEUTICI in AREA AMMINISTRATORE
       ---------------------------------------------------------------------- */
    public function showStrumentiTerapeutici(): View {
        $strumenti = $this->_amministratoreModel->getAllStrumenti();
        return view('viewsAmministratore/strumentiTerapeutici')
                    ->with('strumenti', $strumenti);
    }

    public function addStrumentoTerapeutico(): View {
        return view('viewsAmministratore/aggiungiStrumento');
    }

    public function validateNuovoStrumentoTerapeutico(AddStrumentoTerapeuticoRequest $request): View {        
        $strumento = new StrumentoTerapeutico;

        $strumento->nome = $request->input('nome');
        $strumento->tipo = $request->input('tipo');
        $strumento->descrizione = $request->input('descrizione');
        $strumento->save();

        $message = "Lo strumento terapeutico è stato aggiunto correttamente";
        return $this->feedback($message);
    }

    public function editStrumentoTerapeutico(): View {
        $strumento_selezionato = $_GET['sel-strumenti'][0];
        $strumento =  $this->_amministratoreModel->getStrumentoByCod($strumento_selezionato);

        return view('viewsAmministratore/modificaStrumento')
                                ->with('strumento', $strumento);

    }

    public function validateModificaStrumentoTerapeutico(AddStrumentoTerapeuticoRequest $request): View {
        $strumento = StrumentoTerapeutico::find($request->input('cod_strumento'));

        $strumento->nome = $request->input('nome');
        $strumento->tipo = $request->input('tipo');
        $strumento->descrizione = $request->input('descrizione');
        $strumento->save();

        $message = "Lo strumento terapeutico è stato modificato correttamente";
        return $this->feedback($message);
    }

    public function confirmEliminaStrumentiTerapeutici(): View {
        $codStrumentiDaEliminare = $_GET['sel-strumenti'];
        $strumentiDaEliminare = [];

        foreach($codStrumentiDaEliminare as $cod_strumento){
            $strumentiDaEliminare[] = $this->_amministratoreModel->getStrumentoByCod($cod_strumento);
        }

        return view('viewsAmministratore/confermaEliminaStrumenti')
                                ->with('strumentiDaEliminare', $strumentiDaEliminare);
    }

    public function dropStrumentiTerapeutici(): View {
        $codStrumentiDaEliminare = $_POST['strumentiDaEliminare'];
        foreach($codStrumentiDaEliminare as $cod_strumento){
            $this->_amministratoreModel->deleteStrumentoByCod($cod_strumento);
        }

        if(count($codStrumentiDaEliminare) < 2) {
            $message = "Lo strumento terapeutico è stato cancellato";
        }
        else{
            $message = "I strumenti terapeutici sono stati cancellati";
        }
        
        return $this->feedback($message);
    }


    /* ----------------------------------------------------------------------
        FUNZIONI FAQ in AREA AMMINISTRATORE
       ---------------------------------------------------------------------- */
    public function showFAQ(): View {
        $faqs = $this->_amministratoreModel->getAllFAQ();
        return view('viewsAmministratore/faq')
                                ->with('faqs', $faqs);
    }

    public function addFAQ(): View {
        return view('viewsAmministratore/aggiungiFaq');
    }

    public function validateNuovoFAQ(AddFAQRequest $request): View {        
        $faq = new Faq;

        $faq->domanda = $request->input('domanda');
        $faq->risposta = $request->input('risposta');
        $faq->save();

        $message = "La FAQ è stato aggiunta correttamente";
        return $this->feedback($message);
    }

    public function editFAQ(): View {
        $faq_selezionata = $_GET['sel-faq'][0];
        $faq =  $this->_amministratoreModel->getFAQById($faq_selezionata);

        return view('viewsAmministratore/modificaFaq')
                                ->with('faq', $faq);

    }

    public function validateModificaFAQ(AddFAQRequest $request): View {
        $faq = Faq::find($request->input('id'));

        $faq->domanda = $request->input('domanda');
        $faq->risposta = $request->input('risposta');
        $faq->save();

        $message = "La FAQ è stata modificata correttamente";
        return $this->feedback($message);
    }

    public function confirmEliminaFAQ(): View {
        $idFAQDaEliminare = $_GET['sel-faq'];
        $FAQDaEliminare = [];

        foreach($idFAQDaEliminare as $id){
            $FAQDaEliminare[] = $this->_amministratoreModel->getFAQById($id);
        }

        return view('viewsAmministratore/confermaEliminaFaq')
                                ->with('FAQDaEliminare', $FAQDaEliminare);
    }

    public function dropFAQ(): View {
        $idFAQDaEliminare = $_POST['FAQDaEliminare'];

        foreach($idFAQDaEliminare as $id){
            $this->_amministratoreModel->deleteFAQById($id);
        }

        if(count($idFAQDaEliminare) < 2) {
            $message = "La FAQ è stata cancellata";
        }
        else{
            $message = "Le FAQ sono state cancellate";
        }
        
        return $this->feedback($message);
    }

    /* ----------------------------------------------------------------------
        FUNZIONI STATISTICHE in AREA AMMINISTRATORE
       ---------------------------------------------------------------------- */
    public function showStatistiche(): View {
        $num_pazienti = $this->_amministratoreModel->countPazienti();
        $num_clinici = $this->_amministratoreModel->countClinici();
        $avg_pazientiPerClinici = round(floatval($num_pazienti)/$num_clinici, 2);

        $statistiche_pazienti = $this->_amministratoreModel->getAllPazientiNoPaginate();
        

        foreach($statistiche_pazienti as $paziente){
            $paziente['num_cambi_terapia'] = $this->_amministratoreModel->countTerapieByPaziente($paziente->cod_paziente);
            $num_disturbi_paziente = $this->_amministratoreModel->countDisturbiByPaziente($paziente->cod_paziente);
            $num_eventi = $this->_amministratoreModel->countEventiByPaziente($paziente->cod_paziente);
            if($num_disturbi_paziente == 0){
                $paziente['media_eventi_per_disturbo'] = 0;
            }
            else{
                $paziente['media_eventi_per_disturbo'] = round(floatval($num_eventi)/$num_disturbi_paziente, 2);
            }
        }

        $statistiche_disturbi = $this->_amministratoreModel->getAllDisturbiNoPaginate();

        foreach($statistiche_disturbi as $disturbo){
            $disturbo['num_eventi'] = $this->_amministratoreModel->countEventiByDisturbo($disturbo->cod_disturbo_motorio);
        }
        Log::info("PAZIENTI: ". $statistiche_pazienti);
        Log::info("DISTURBI: ". $statistiche_disturbi);
        Log::info("MEDIA PAZIENTI x CLINICI: ".$avg_pazientiPerClinici);
        return view('viewsAmministratore/statistiche')
                ->with('mediaPazientiPerClinici', $avg_pazientiPerClinici)
                ->with('stats_pazienti', $statistiche_pazienti)
                ->with('stats_disturbi', $statistiche_disturbi);
    }
}
