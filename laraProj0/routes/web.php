<?php

use App\Http\Controllers\AmministratoreController;
use App\Http\Controllers\ClinicoController;
use App\Http\Controllers\PazienteController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* ROTTE PUBBLICHE */

Route::view('/', 'home')
        ->name('home');

Route::view('/doveSiamo', 'doveSiamo')
        ->name('doveSiamo');

Route::view('/chiSiamo', 'chiSiamo')
        ->name('chiSiamo');

Route::view('/servizi', 'servizi')
        ->name('servizi');

Route::get('/FAQ', [PublicController::class, 'showFAQ'])
        ->name('FAQ');


/* ROTTE PAZIENTE */
Route::get('/paziente', [PazienteController::class, 'index']) 
        ->name('paziente');


Route::get('/paziente/dati', [PazienteController::class, 'showDati']) 
        ->name('paz_iTuoiDati');

        Route::get('/paziente/dati/modifica', [PazienteController::class, 'editDati']) 
                ->name('paz_modificaDati');

        Route::post('/paziente/dati/modifica', [PazienteController::class, 'validateModificaDati'])
                ->name('paz_validateModificaDati');


Route::get('/paziente/cartellaClinica', [PazienteController::class, 'showCartellaClinica']) 
        ->name('paz_cartellaClinica');

Route::get('/paziente/eventi', [PazienteController::class, 'showEventi']) 
        ->name('paz_eventi');

        Route::get('/paziente/eventi/nuovo', [PazienteController::class, 'addEvento']) 
                ->name('paz_aggiungiEvento');

        Route::post('/paziente/eventi/nuovo', [PazienteController::class, 'validateNuovoEvento'])
                ->name('paz_validateNuovoEvento');


        Route::get('/paziente/eventi/confermaElimina', [PazienteController::class, 'confirmEliminaEventi']) 
                ->name('paz_confEliminaEventi');

        Route::post('/paziente/eventi/confermaElimina', [PazienteController::class, 'dropEventi'])
                ->name('paz_eliminaEventi');


Route::get('/paziente/messaggi', [PazienteController::class, 'showMessaggi']) 
        ->name('paz_messaggi');

Route::get('/paziente/messaggi/ricevuti', [PazienteController::class, 'showMessaggiRicevuti'])
        ->name('paz_messaggiRicevuti');

Route::get('/paziente/messaggi/inviati', [PazienteController::class, 'showMessaggiInviati'])
        ->name('paz_messaggiInviati');

Route::get('/paziente/messaggi/leggi', [PazienteController::class, 'visualizzaMessaggio'])
        ->name('paz_visualizzaMessaggio');

Route::get('/paziente/messaggi/rispondi', [PazienteController::class, 'rispondiMessaggio'])
        ->name('paz_rispondiMessaggio');

Route::post('/paziente/messaggi/rispondi', [PazienteController::class, 'validateRispostaMessaggio'])
        ->name('paz_validateRispostaMessaggio');
        
Route::get('/paziente/messaggi/nuovo', [PazienteController::class, 'nuovoMessaggio'])
        ->name('paz_nuovoMessaggio');

Route::post('/paziente/messaggi/nuovo', [PazienteController::class, 'validateNuovoMessaggio'])
        ->name('paz_validateNuovoMessaggio');
        
        
Route::get('/paziente/feedback', [PazienteController::class, 'feedback'])
        ->name('paz_feedback');



        
/* ROTTE CLINICO */
Route::get('/clinico', [ClinicoController::class, 'index']) 
        ->name('clinico');

Route::get('/clinico/dati', [ClinicoController::class, 'showDati']) 
        ->name('clin_iTuoiDati');

        Route::get('/clinico/modificaDati', [ClinicoController::class, 'editDati'])
                ->name('clin_modificaDati');
                
        Route::post('/clinico/modificaDati', [ClinicoController::class, 'validateModificaDati'])
                ->name('clin_validateModificaDati');

Route::get('/clinico/pazienti', [ClinicoController::class, 'showPazienti']) 
        ->name('clin_pazienti');

        Route::get('/clinico/pazienti/nuovo', [ClinicoController::class, 'addPaziente']) 
                ->name('clin_aggiungiPaziente');

        Route::post('/clinico/pazienti/nuovo', [ClinicoController::class, 'validateNuovoPaziente'])
                ->name('clin_validateNuovoPaziente');

Route::get('/clinico/pazienti/cartellaClinica', [ClinicoController::class, 'showCartellaClinica'])
        ->name('clin_showCartellaClinica');

        Route::get('/clinico/pazienti/modificaTerapia', [ClinicoController::class, 'addTerapia'])
                ->name('clin_aggiungiTerapia');
                
        Route::post('/clinico/pazienti/modificaTerapia', [ClinicoController::class, 'validateNuovaTerapia'])
                ->name('clin_validateNuovaTerapia');

        Route::get('/clinico/pazienti/associaDisturbi', [ClinicoController::class, 'associaDisturbi'])
                ->name('clin_associaDisturbi');

        Route::post('/clinico/pazienti/associaDisturbi', [ClinicoController::class, 'validateAssociazioneDisturbi'])
                ->name('clin_validateAssociazioneDisturbi');

Route::get('/clinico/messaggi', [ClinicoController::class, 'showMessaggi']) 
        ->name('clin_messaggi');

Route::get('/clinico/messaggi/ricevuti', [ClinicoController::class, 'showMessaggiRicevuti'])
        ->name('clin_messaggiRicevuti');

Route::get('/clinico/messaggi/inviati', [ClinicoController::class, 'showMessaggiInviati'])
        ->name('clin_messaggiInviati');
        
Route::get('/clinico/messaggi/nuovo', [ClinicoController::class, 'nuovoMessaggio'])
        ->name('clin_nuovoMessaggio');

Route::post('/clinico/messaggi/nuovo', [ClinicoController::class, 'validateNuovoMessaggio'])
        ->name('clin_validateNuovoMessaggio');

Route::get('/clinico/messaggi/leggi', [ClinicoController::class, 'visualizzaMessaggio'])
        ->name('clin_visualizzaMessaggio');

        Route::get('/clinico/messaggi/rispondi', [ClinicoController::class, 'rispondiMessaggio'])
        ->name('clin_rispondiMessaggio');

        Route::post('/clinico/messaggi/rispondi', [ClinicoController::class, 'validateRispostaMessaggio'])
        ->name('clin_validateRispostaMessaggio');

Route::get('/clinico/feedback', [ClinicoController::class, 'feedback'])
        ->name('clin_feedback');



/* ROTTE AMMINISTRATORE */
Route::get('/amministratore', [AmministratoreController::class, 'index']) 
        ->name('amministratore');

        // sezione pazienti
Route::get('/amministratore/pazienti', [AmministratoreController::class, 'showPazienti']) 
        ->name('amm_pazienti');

        Route::get('/amministratore/pazienti/confermaElimina', [AmministratoreController::class, 'confirmEliminaPazienti']) 
                ->name('amm_confEliminaPazienti');

        Route::post('/amministratore/pazienti/confermaElimina', [AmministratoreController::class, 'dropPazienti']) 
                ->name('amm_eliminaPazienti');


        // sezione clinici
Route::get('/amministratore/clinici', [AmministratoreController::class, 'showClinici']) 
        ->name('amm_clinici');

        Route::get('/amministratore/clinici/nuovo', [AmministratoreController::class, 'addClinico']) 
                ->name('amm_nuovoClinico');

        Route::post('/amministratore/clinici/nuovo', [AmministratoreController::class, 'validateNuovoClinico']) 
                ->name('amm_validateNuovoClinico');

        Route::get('/amministratore/clinici/modifica', [AmministratoreController::class, 'editClinico']) 
                ->name('amm_modificaClinico');

        Route::post('/amministratore/clinici/modifica', [AmministratoreController::class, 'validateModificaClinico']) 
                ->name('amm_validateModificaClinico');

        Route::get('/amministratore/clinici/confermaElimina', [AmministratoreController::class, 'confirmEliminaClinici']) 
                ->name('amm_confEliminaClinici');
        
        Route::post('/amministratore/clinici/confermaElimina', [AmministratoreController::class, 'dropClinici']) 
                ->name('amm_eliminaClinici');

        // sezione disturbi
Route::get('/amministratore/disturbi', [AmministratoreController::class, 'showDisturbi']) 
        ->name('amm_disturbi');

        Route::get('/amministratore/disturbi/nuovo', [AmministratoreController::class, 'addDisturbo']) 
                ->name('amm_nuovoDisturbo');

        Route::post('/amministratore/disturbi/nuovo', [AmministratoreController::class, 'validateNuovoDisturbo']) 
                ->name('amm_validateNuovoDisturbo');

        Route::get('/amministratore/disturbi/modifica', [AmministratoreController::class, 'editDisturbo']) 
                ->name('amm_modificaDisturbo');

        Route::post('/amministratore/disturbi/modifica', [AmministratoreController::class, 'validateModificaDisturbo']) 
                ->name('amm_validateModificaDisturbo');

        Route::get('/amministratore/disturbi/confermaElimina', [AmministratoreController::class, 'confirmEliminaDisturbi']) 
                ->name('amm_confEliminaDisturbi');

        Route::post('/amministratore/disturbi/confermaElimina', [AmministratoreController::class, 'dropDisturbi']) 
                ->name('amm_eliminaDisturbi');


Route::get('/amministratore/strumentiTerapeutici', [AmministratoreController::class, 'showStrumentiTerapeutici']) 
        ->name('amm_strumenti');

        Route::get('/amministratore/strumentiTerapeutici/nuovo', [AmministratoreController::class, 'addStrumentoTerapeutico']) 
                ->name('amm_nuovoStrumento');

        Route::post('/amministratore/strumentiTerapeutici/nuovo', [AmministratoreController::class, 'validateNuovoStrumentoTerapeutico']) 
                ->name('amm_validateNuovoStrumento');

        Route::get('/amministratore/strumentiTerapeutici/modifica', [AmministratoreController::class, 'editStrumentoTerapeutico']) 
                ->name('amm_modificaStrumento');

        Route::post('/amministratore/strumentiTerapeutici/modifica', [AmministratoreController::class, 'validateModificaStrumentoTerapeutico']) 
                ->name('amm_validateModificaStrumento');

        Route::get('/amministratore/strumentiTerapeutici/confermaElimina', [AmministratoreController::class, 'confirmEliminaStrumentiTerapeutici']) 
                ->name('amm_confEliminaStrumenti');

        Route::post('/amministratore/strumentiTerapeutici/confermaElimina', [AmministratoreController::class, 'dropStrumentiTerapeutici']) 
                ->name('amm_eliminaStrumenti');

Route::get('/amministratore/faq', [AmministratoreController::class, 'showFAQ']) 
        ->name('amm_faq');

        Route::get('/amministratore/faq/nuovo', [AmministratoreController::class, 'addFAQ']) 
                ->name('amm_nuovoFAQ');

        Route::post('/amministratore/faq/nuovo', [AmministratoreController::class, 'validateNuovoFAQ']) 
                ->name('amm_validateNuovoFAQ');

        Route::get('/amministratore/faq/modifica', [AmministratoreController::class, 'editFAQ']) 
                ->name('amm_modificaFAQ');

        Route::post('/amministratore/faq/modifica', [AmministratoreController::class, 'validateModificaFAQ']) 
                ->name('amm_validateModificaFAQ');

        Route::get('/amministratore/faq/confermaElimina', [AmministratoreController::class, 'confirmEliminaFAQ']) 
                ->name('amm_confEliminaFAQ');

        Route::post('/amministratore/faq/confermaElimina', [AmministratoreController::class, 'dropFAQ']) 
                ->name('amm_eliminaFAQ');

Route::get('/amministratore/statistiche', [AmministratoreController::class, 'showStatistiche']) 
        ->name('amm_statistiche');

      //sezione feeedback  
Route::get('/amministratore/feedback', [AmministratoreController::class, 'feedback'])
        ->name('amm_feedback');
        
/* ROTTE di LOGIN */
require __DIR__.'/auth.php';


