<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Resources\Paziente;
use App\Models\Resources\Clinico;
use App\Models\Resources\Evento;
use App\Models\Resources\Messaggio;
use App\Models\Resources\Operazione;
use App\Models\User;
use App\Models\ActionsPaziente;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\EditDatiRequest;
use App\Http\Requests\AddEventoRequest;
use App\Http\Requests\SendMessaggioRequest;
use App\Http\Requests\RispostaMessaggioRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Session;


class PazienteController extends Controller
{
    protected $_pazienteModel;
    protected $_userModel;
    //protected $_eventModel;

    public function __construct(){
        $this->_pazienteModel = new ActionsPaziente;
        $this->middleware('can:isPaziente');
    }

    public function index(): View {
        $id_utente = Auth::user();
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($id_utente->id);
        $numeroMessaggiNonLetti = $this->_pazienteModel->getNumeroMessaggiNonLetti($paziente->cod_paziente);
    
        return view('viewsPaziente/homePaziente')
                                ->with('paziente', $paziente)
                                ->with('numeroMessaggiNonLetti', $numeroMessaggiNonLetti);
    }

    public function feedback($message){
        return view('viewsPaziente/feedbackPazienti')
                                ->with('message', $message);
    }

    public function showDati(): View {
        $id_utente = Auth::user();
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($id_utente->id);

        return view('viewsPaziente/dati')
                    ->with('paziente', $paziente);
    }

    public function editDati(): View{
        $utente = Auth::user();
        $generi = ['Maschio', 'Femmina', 'Altro'];
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($utente->id);
        return view('viewsPaziente/modificaDati')
                                    ->with('paziente', $paziente)
                                    ->with('generi', $generi);
    }

    public function validateModificaDati(EditDatiRequest $request): View {
        $utente = Auth::user();

        $user = User::find($utente->id);
        $user->name = $request->input('name');
        $user->surname = $request->input('surname');
        $user->data_di_nascita = $request->input('data_di_nascita');
        $user->email = $request->input('email');


        if($request->input('password') === $user->password){
            $user->password = $request->input('password');
        }
        else{
            $password = Hash::make($request->input('password'));
            Log::info('[PublicController > validateDati > password 3 '.$password);
            $user->password = $password;
        }
        $conferma_password = Hash::make($request->input('conferma_password'));
        $user->save();

        $paziente = Paziente::where('id_utente', $utente->id)->get()[0];
        $paziente->telefono = $request->input('telefono');
        $paziente->genere = $request->input('genere');
        $paziente->nuovaTerapia = false;
        $paziente->indirizzo = $request->input('indirizzo');
        $paziente->save();

        $message = "I dati del paziente sono stati modificati correttamente";

        $this->_pazienteModel->newOperazione($utente->id, "Il paziente ".$utente->username. " ha modificato i suoi dati");
        return $this->feedback($message);
    }

    public function showCartellaClinica(): View {
        $utente =Auth::user();
        $this->_pazienteModel->terapiaVisualizzata($utente->id);
        
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($utente->id);
        $eventi = $this->_pazienteModel->getAllEventiByPaziente($utente->id);
        $terapia_riabilitativa = $this->_pazienteModel->getTerapiaByPaziente($utente->id, 'Riabilitativa');
        $terapia_farmacologica = $this->_pazienteModel->getTerapiaByPaziente($utente->id, 'Farmacologica');
        return view('viewsPaziente/cartellaClinica')
                                    ->with('paziente', $paziente)
                                    ->with('eventi', $eventi)
                                    ->with('terapia_riabilitativa', $terapia_riabilitativa)
                                    ->with('terapia_farmacologica', $terapia_farmacologica);
    }

    public function showEventi(): View {
        $utente = Auth::user();
        $paziente_eventi_disturbo = $this->_pazienteModel->getAllEventiByPaziente($utente->id);
        return view('viewsPaziente/eventi')
                                    ->with('paziente_eventi_disturbo', $paziente_eventi_disturbo);
    }

    public function addEvento(){
        $utente = Auth::user();
        $disturbi_paziente = $this->_pazienteModel->getDisturbiByPaziente($utente->id);
        return view('viewsPaziente/aggiungiEvento')
                                    ->with('disturbi_paziente', $disturbi_paziente);
    }

    public function validateNuovoEvento(AddEventoRequest $request): View {
        $utente = Auth::user();
        $codice_disturbo_motorio = $request->input('nome');
        $cod_disturbo_paziente = $this->_pazienteModel->getCodDistPazByCodPazECodDistMot($utente->id, $codice_disturbo_motorio);
        
        $evento = new Evento;
        $evento->fill($request->validated());
        $evento->cod_disturbo_paziente = $cod_disturbo_paziente;
        $evento->save();

        $message = 'Dati inseriti correttamente';
        $this->_pazienteModel->newOperazione($utente->id, "Il paziente ".$utente->username. " ha aggiunto un nuovo evento di disturbo");

        return $this->feedback($message);
    }

    public function confirmEliminaEventi(){
        $idEventiSelezionati = $_GET['check'];
        $eventiDaEliminare = [];
        foreach($idEventiSelezionati as $id_eve){
            $eventiDaEliminare[] = $this->_pazienteModel->getEventoById($id_eve);
        }

        return view('viewsPaziente/confermaEliminaEventi')
                                ->with('eventiDaEliminare', $eventiDaEliminare);
    }

    public function dropEventi(): View{
        $eventi_da_eliminare = $_POST['eventiDaEliminare'];
        foreach($eventi_da_eliminare as $evento){
            $this->_pazienteModel->deleteEventoById($evento);
        }
        $message = "Disturbi eliminati correttamente";
        $utente = Auth::user();
        $this->_pazienteModel->newOperazione($utente->id, "Il paziente ".$utente->username. " ha eliminato uno o più eventi di disturbo");
        return $this->feedback($message);
    }

    public function showMessaggi(): View {
        return view('viewsPaziente/messaggi');
    }

    public function showMessaggiRicevuti(): View{
        $utente = Auth::user();
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($utente->id);
        $messaggiRicevuti = $this->_pazienteModel->getMessaggiRicevuti($paziente->cod_paziente);

        return view('viewsPaziente/messaggiRicevuti')
                                    ->with('messaggiRicevuti', $messaggiRicevuti);
    }

    public function visualizzaMessaggio():View{
        $messaggio_selezionato = $_GET['messaggio'];
        $mostra_messaggio = $this->_pazienteModel->getMessaggioByCod($messaggio_selezionato);
        if($mostra_messaggio->mittente_clinico){
            $this->_pazienteModel->messaggioLetto($messaggio_selezionato);
        }

        $canAnswer = $_GET['canAnswer'];
        return view('viewsPaziente/visualizzaMessaggio')
                                    ->with('messaggio', $mostra_messaggio)
                                    ->with('canAnswer', $canAnswer);
    }

    public function rispondiMessaggio():View{
        $cod_messaggio = $_GET['cod_messaggio'];
        $messaggio = $this->_pazienteModel->getMessaggioByCod($cod_messaggio); 

        return view('viewsPaziente/rispostaMessaggio')
                            ->with('messaggio', $messaggio);
    }

    public function validateRispostaMessaggio(RispostaMessaggioRequest $request): View{
        $cod_messaggio_originale = $request->input('cod_messaggio_originale');
        $messaggio_originale = $this->_pazienteModel->getMessaggioByCod($cod_messaggio_originale); 

        $messaggio = new Messaggio();

        $messaggio->oggetto = "RE: ". $messaggio_originale->oggetto;
        $messaggio->corpo = $request->input('corpo');
        $messaggio->letta = false;
        $messaggio->mittente_clinico = false;
        $messaggio->orario = date('Y-m-d H:i:s');
        $messaggio->cod_paziente = $messaggio_originale->cod_paziente;
        $messaggio->cod_clinico = $messaggio_originale->cod_clinico;
        $messaggio->cod_risposta_messaggio = $messaggio_originale->cod_messaggio;

        $messaggio->save();

        $message = "Messaggio inviato correttamente";
        $utente = Auth::user();
        $clinico = Clinico::find($messaggio->cod_clinico);
        $user = User::find($clinico->id_utente);
        $this->_pazienteModel->newOperazione($utente->id, "Il paziente ".$utente->username. " ha risposto ad un messaggio con oggetto: ".$messaggio_originale->oggetto." a ".$user->username. ".", $clinico->cod_clinico);
        return $this->feedback($message);
    }

    public function showMessaggiInviati(): View{
        $utente = Auth::user();
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($utente->id);
        
        $messaggiInviati = $this->_pazienteModel->getMessaggiinviati($paziente->cod_paziente);

        return view('viewsPaziente/messaggiInviati')
                                    ->with('messaggiInviati', $messaggiInviati);
    }

    public function nuovoMessaggio(): View{
        return view('viewsPaziente/nuovoMessaggio');
    }

    public function validateNuovoMessaggio(SendMessaggioRequest $request): View{
        $utente = Auth::user();
        $paziente = $this->_pazienteModel->getPazienteByIdUtente($utente->id);
        $messaggio = new Messaggio();

        $messaggio->oggetto = $request->input('oggetto');
        $messaggio->corpo = $request->input('corpo');
        $messaggio->letta = false;
        $messaggio->mittente_clinico = false;
        $messaggio->orario = date("Y-m-d H:i:s");
        $messaggio->cod_paziente = $paziente->cod_paziente;
        $messaggio->cod_clinico = $paziente->cod_clinico;
        $messaggio->cod_risposta_messaggio = 0;

        $messaggio->save();

        $message = "Messaggio inviato correttamente";

        $clinico = Clinico::find($messaggio->cod_clinico);
        $user = User::find($clinico->id_utente);
        $this->_pazienteModel->newOperazione($utente->id, "Il paziente ".$utente->username. " ha inviato un messaggio con oggetto: ".$messaggio->oggetto." a ".$user->username. ".", $clinico->cod_clinico);
        return $this->feedback($message);
    }

}
