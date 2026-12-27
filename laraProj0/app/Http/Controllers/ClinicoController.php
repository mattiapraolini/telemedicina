<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Resources\Clinico;
use App\Models\Resources\Paziente;
use App\Models\Resources\DisturboPaziente;
use App\Models\Resources\StrumentoTerapeutico;
use App\Models\Resources\Terapia;
use App\Models\Resources\Evento;
use App\Models\Resources\Messaggio;
use App\Models\User;
use App\Models\ActionsClinico;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\EditPasswordClinico;
use App\Http\Requests\AddPazienteRequest;
use App\Http\Requests\AddTerapiaRequest;
use App\Http\Requests\RispostaMessaggioRequest;
use App\Http\Requests\SendMessaggioClinicoRequest;
use App\Http\Requests\FilterEventRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use Session;

class ClinicoController extends Controller
{
    protected $_clinicoModel;

    public function __construct(){
        $this->_clinicoModel = new ActionsClinico;
        $this->middleware('can:isClinico');
    }

    public function index(): View {
        $utente = Auth::user();
        $clinico = $this->_clinicoModel->getClinicoByIdUtente($utente->id); 
        $numeroMessaggiNonLetti = $this->_clinicoModel->getNumeroMessaggiNonLetti($clinico->cod_clinico);
        
        return view('viewsClinico/homeClinico')
                    ->with('numeroMessaggiNonLetti',$numeroMessaggiNonLetti);
    }

    public function feedback($message){
        return view('viewsClinico/feedbackClinico')
                    ->with('message', $message);
    }

    public function showDati(): View {
        $id_utente = Auth::user();
        $clinico = $this->_clinicoModel->getClinicoByIdUtente($id_utente->id);

        return view('viewsClinico/dati')
                    ->with('clinico', $clinico);
    }


    public function editDati(): View {
        $utente = Auth::user();
        $clinico = $this->_clinicoModel->getClinicoByIdUtente($utente->id);
        
        return view('viewsClinico/modificaDati')
                    ->with('clinico',$clinico);              
    }

    public function validateModificaDati(EditPasswordClinico $request): View {
        $utente = Auth::user();

        $user = User::find($utente->id);
        
        if($request->input('password') === $user->password){
            $user->password = $request->input('password');
        }
        else{
            $password = Hash::make($request->input('password'));
            $user->password = $password;
        }

        $conferma_password = Hash::make($request->input('conferma_password'));
        $user->save();

        $message = "La password del clinico è stata modificata";
        
        $this->_clinicoModel->newOperazione($utente->id, "Il clinico ".$utente->username. " ha modificato la sua password.");
        return $this->feedback($message);
    }

    public function showPazienti(): View {
        $utente =Auth::user();
        $pazienti_del_clinico = $this->_clinicoModel->getAllPazientiByClinico($utente->id);
        return view('viewsClinico/pazienti')
                    ->with('pazienti_del_clinico', $pazienti_del_clinico);
    }

    public function addPaziente() {
        $utente = Auth::user();
        $disturbi = $this->_clinicoModel->getAllDisturbi();
        $generi = ['Altro', 'Maschio', 'Femmina'];
        return view('viewsClinico/aggiungiPaziente')
                                ->with('disturbi', $disturbi)
                                ->with('generi', $generi);
    }

    public function validateNuovoPaziente(AddPazienteRequest $request): View{
        $utente = Auth::user();

        $user = new User;
        $user->name = $request->input('name');
        $user->surname = $request->input('surname');
        $user->data_di_nascita = $request->input('data_di_nascita');
        $user->email = $request->input('email');
        $user->username = $request->input('username');
        $user->password = Hash::make($request->input('password'));
        $user->tipo = "paziente";
        $user->save();

        $paziente = new Paziente();

        $id_utente = User::where('username', $user->username)->get()[0]->id;

        $paziente->id_utente = $id_utente;
        $paziente->cod_clinico = $this->_clinicoModel->getClinicoByIdUtente($utente->id)->cod_clinico;
                                        
        $paziente->telefono = $request->input('telefono');
        $paziente->indirizzo = $request->input('indirizzo');
        $paziente->nuovaTerapia = false;
        $paziente->genere = $request->input('genere');
        $paziente->save();
        
        $disturbi_motori = $_POST['disturbo'];
        
        $cod_paziente = Paziente::where('id_utente', $id_utente)->get()[0]->cod_paziente;
        
        foreach($disturbi_motori as $disturbo){
            $disturbo_paziente = new DisturboPaziente;
            $disturbo_paziente->cod_paziente = $cod_paziente;
            $disturbo_paziente->cod_disturbo_motorio = $disturbo;
            $disturbo_paziente->save();
        }

        $this->_clinicoModel->newOperazione($utente->id, "Il clinico ".$utente->username." ha aggiunto il paziente ".$user->username. " a quelli che segue.", $cod_paziente);

        $message = 'Dati inseriti correttamente';

        return $this->feedback($message);
    }

    public function showCartellaClinica(FilterEventRequest $request) {
        $paziente_selezionato = $_GET['paziente'];
        $paziente = $this->_clinicoModel->getDatiByPaziente($paziente_selezionato);
        $disturbi = $this->_clinicoModel->getDisturbiAssociati($paziente_selezionato);
        
        if($_GET['fromSelf']){
            if(array_key_exists('disturbo', $_GET)){
                $disturbo = $request->input('disturbo');
            }
            else{
                $disturbo = null;
            }
            $min = $request->input('intens_min');
            $max = $request->input('intens_max');

            
            $eventi = $this->_clinicoModel->getEventiByPaziente($paziente_selezionato, $_GET['fromSelf'], $disturbo, $min, $max); 
        }
        else{
            $eventi = $this->_clinicoModel->getEventiByPaziente($paziente_selezionato, $_GET['fromSelf']); 
        }
        
        $terapia_riabilitativa = $this->_clinicoModel->getTerapiaByPaziente($paziente_selezionato, 'Riabilitativa');
        $terapia_farmacologica = $this->_clinicoModel->getTerapiaByPaziente($paziente_selezionato, 'Farmacologica');

        return view('viewsClinico/cartellaClinicaPaziente')
                                ->with('disturbi', $disturbi)
                                ->with('paziente', $paziente)
                                ->with('eventi', $eventi)
                                ->with('terapia_riabilitativa', $terapia_riabilitativa)
                                ->with('terapia_farmacologica', $terapia_farmacologica);
    }

    public function addTerapia(): View{
        $paziente_selezionato = $_GET['paziente'];
        
        $strumento_riabilitativo = $this->_clinicoModel->getAllStrumentiTerapeutici("Riabilitativa");
        
        $strumento_farmacologico = $this->_clinicoModel->getAllStrumentiTerapeutici("Farmacologica");
        
        
        return view('viewsClinico/aggiungiTerapiaPaziente')
                                            ->with('strumento_riabilitativo', $strumento_riabilitativo)
                                            ->with('strumento_farmacologico', $strumento_farmacologico)
                                            ->with('paziente_selezionato', $paziente_selezionato);
    }

    public function validateNuovaTerapia(AddTerapiaRequest $request): View {
        $utente = Auth::user();
        $this->_clinicoModel->changeLastTerapia($request->input('tipo'), $request->input('cod_paziente'));
        $terapia = new Terapia();

        $terapia->nota = $request->input('nota');
        $terapia->isLast = true;
        $terapia->cod_paziente = $request->input('cod_paziente');
        if(!$request->input('nome_strumento_farmacologico') == ""){
            $terapia->cod_strumento = $request->input('nome_strumento_farmacologico');
        }
        else{
            $terapia->cod_strumento = $request->input('nome_strumento_riabilitativo');
        }

        $terapia->save();
        
        $paziente = Paziente::find($terapia->cod_paziente);
        $paziente->nuovaTerapia = true;
        $paziente->save();

        $utente_paziente = User::find($paziente->id_utente);
        $message = "La terapia è stata aggiunta correttamente";

        $this->_clinicoModel->newOperazione($utente->id, "Il clinico ".$utente->username." ha aggiunto una terapia ".$request->input('tipo')." al paziente ".$utente_paziente->username. ".", $paziente->cod_paziente);
        return $this->feedback($message);
    }

    public function associaDisturbi(): View{
        $paziente_selezionato = $_GET['paziente'];
        $disturbi_associati = $this->_clinicoModel->getDisturbiAssociati($paziente_selezionato);
        $disturbi = $this->_clinicoModel->getAllDisturbi();
        
        $disturbi_non_associati = [];
        

        foreach($disturbi as $disturbo){
            $flag = false;
            foreach($disturbi_associati as $disturbo_assoc){
                if($disturbo->cod_disturbo_motorio == $disturbo_assoc->cod_disturbo_motorio){
                    $flag = true;
                    break;
                }
            }
            if(!$flag){
                $disturbi_non_associati[] = $disturbo;
            }
        }
        
        return view('viewsClinico/associaDisturboPaziente')
                                ->with('disturbi_non_associati', $disturbi_non_associati)
                                ->with('disturbi_associati', $disturbi_associati)
                                ->with('cod_paziente', $paziente_selezionato);
    }

    public function validateAssociazioneDisturbi(Request $request): View{
        $disturbi_associabili = $_POST['check'];
        $cod_paziente = $request->input('cod_paziente');
        $disturbi_associati = $this->_clinicoModel->getDisturbiAssociati($cod_paziente);
        $cod_disturbi_associati = [];
        foreach($disturbi_associati as $disturbo){
            $cod_disturbi_associati[] = $disturbo->cod_disturbo_motorio;
        }

        $cod_disturbi_da_associare = array_diff($disturbi_associabili, $cod_disturbi_associati);
        $cod_disturbi_da_dissociare = array_diff($cod_disturbi_associati, $disturbi_associabili);


        foreach($cod_disturbi_da_associare as $disturbo){
            $disturbo_paziente = new DisturboPaziente;
            $disturbo_paziente->cod_paziente = $cod_paziente;
            $disturbo_paziente->cod_disturbo_motorio = $disturbo;
            $disturbo_paziente->save();
        }

        foreach($cod_disturbi_da_dissociare as $disturbo){
            $this->_clinicoModel->dissociaDisturboById($disturbo, $cod_paziente);
        }

        $message = "I nuovi disturbi sono stati associati correttamente";
        $paziente = Paziente::find($cod_paziente);
        $user = User::find($paziente->id_utente);

        $utente = Auth::user();
        $this->_clinicoModel->newOperazione($utente->id, "Il clinico ".$utente->username." ha associato nuovi disturbi al paziente ".$user->username. " a quelli che segue.", $cod_paziente);
        return $this->feedback($message);
    }

    public function showMessaggi(): View {
        return view('viewsClinico/messaggi');
    }

    public function showMessaggiRicevuti(): View{
        $utente = Auth::user();
        $clinico = $this->_clinicoModel->getClinicoByIdUtente($utente->id);
        $messaggiRicevuti = $this->_clinicoModel->getMessaggiRicevuti($clinico->cod_clinico);
        
        return view('viewsClinico/messaggiRicevuti')
                                ->with('messaggiRicevuti', $messaggiRicevuti);
    }

    public function showMessaggiInviati(): View{
        $utente = Auth::user();
        $clinico = $this->_clinicoModel->getClinicoByIdUtente($utente->id);
        $messaggiInviati = $this->_clinicoModel->getMessaggiinviati($clinico->cod_clinico);

        return view('viewsClinico/messaggiInviati')
                                    ->with('messaggiInviati', $messaggiInviati);
    }

    public function nuovoMessaggio(): View{
        $utente = Auth::user();
        $pazienti_del_clinico = $this->_clinicoModel->getAllPazientiByClinico($utente->id); 
        return view('viewsClinico/nuovoMessaggio')
                                            ->with('pazienti_del_clinico', $pazienti_del_clinico);
    }

    public function validateNuovoMessaggio(SendMessaggioClinicoRequest $request): View{
        $utente = Auth::user();
        $cod_paziente = $_POST['paziente'];
        $clinico = $this->_clinicoModel->getClinicoByIdUtente($utente->id);

        foreach($cod_paziente as $codice_paziente){
            $messaggio = new Messaggio;

            $messaggio->oggetto = $request->input('oggetto');
            $messaggio->corpo = $request->input('corpo');
            $messaggio->letta = false;
            $messaggio->mittente_clinico = true;
            $messaggio->orario = date("Y-m-d H:i:s");
            $messaggio->cod_paziente = $codice_paziente;
            $messaggio->cod_clinico = $clinico->cod_clinico;
            $messaggio->cod_risposta_messaggio = 0;

            $messaggio->save();
            $paziente = Paziente::find($codice_paziente);
            $user = User::find($paziente->id_utente);
    
            $this->_clinicoModel->newOperazione($utente->id, "Il clinico ".$utente->username." ha inviato un messaggio con oggetto: ".$messaggio->oggetto." a ".$user->username. ".", $codice_paziente);
        }

        $message = "Messaggio inviato correttamente";
        return $this->feedback($message);
    }

    public function visualizzaMessaggio(): View{
        $messaggio_selezionato = $_GET['messaggio'];
        $mostra_messaggio = $this->_clinicoModel->getMessaggioByCod($messaggio_selezionato);
        
        if(!$mostra_messaggio->mittente_clinico){
            $this->_clinicoModel->messaggioLetto($messaggio_selezionato);
        }

        $canAnswer = $_GET['canAnswer'];
        return view('viewsClinico/visualizzaMessaggio')
                                    ->with('messaggio', $mostra_messaggio)
                                    ->with('canAnswer', $canAnswer);
    }

    public function rispondiMessaggio(){
        $cod_messaggio = $_GET['cod_messaggio'];
        $messaggio = $this->_clinicoModel->getMessaggioByCod($cod_messaggio); 

        return view('viewsClinico/rispostaMessaggio')
                            ->with('messaggio', $messaggio);
    }

    public function validateRispostaMessaggio(RispostaMessaggioRequest $request): View{
        $cod_messaggio_originale = $request->input('cod_messaggio_originale');
        $messaggio_originale = $this->_clinicoModel->getMessaggioByCod($cod_messaggio_originale); 

        $messaggio = new Messaggio();

        $messaggio->oggetto = "RE: ". $messaggio_originale->oggetto;
        $messaggio->corpo = $request->input('corpo');
        $messaggio->letta = false;
        $messaggio->mittente_clinico = true;
        $messaggio->orario = date('Y-m-d H:i:s');
        $messaggio->cod_paziente = $messaggio_originale->cod_paziente;
        $messaggio->cod_clinico = $messaggio_originale->cod_clinico;
        $messaggio->cod_risposta_messaggio = $messaggio_originale->cod_messaggio;

        $messaggio->save();

        $utente = Auth::user();
        $paziente = Paziente::find($messaggio->cod_paziente);
        $user = User::find($paziente->id_utente);
        $this->_clinicoModel->newOperazione($utente->id, "Il clinico ".$utente->username." ha risposto ad un messaggio con oggetto: ".$messaggio_originale->oggetto." a ".$user->username. ".", $paziente->cod_paziente);

        $message = "Messaggio inviato correttamente";
        return $this->feedback($message);
    }
}
