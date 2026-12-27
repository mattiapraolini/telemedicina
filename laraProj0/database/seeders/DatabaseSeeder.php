<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    const RISPOSTA_FAQ = 'Sed lacus. Donec lectus. Nullam pretium nibh ut turpis. Nam bibendum. In nulla tortor, elementum vel, tempor at, varius non, purus. 
                            Mauris vitae nisl nec metus placerat consectetuer. Donec ipsum. Proin imperdiet est. Phasellus dapibus semper urna. Pellentesque ornare, 
                            orci in consectetuer hendrerit, urna elit eleifend nunc, ut consectetuer nisl felis ac diam. Etiam non felis. Donec ut ante. 
                            In id eros. Suspendisse lacus turpis, cursus egestas at sem. Phasellus pellentesque. Mauris quam enim, molestie in, rhoncus ut, lobortis a, est.';
                            

    public function run(): void
    {
        DB::table('users')->insert([
            ['name' => 'Alex', 'surname' => 'Verdi', 'data_di_nascita' => date('2003-02-05'), 'email' => 'alex@verdi.it', 'username' => 'pazipazi',
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Marco', 'surname' => 'Bianchi', 'data_di_nascita' => date("2002-04-28"), 'email' => 'marco@bianchi.it', 'username' => 'clinclin',
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Mario', 'surname' => 'Rossi', 'data_di_nascita' => date("2002-05-04") ,'email' => 'mario@rossi.it', 'username' => 'adminadmin',
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'amministratore'],
            ['name' => 'Marco', 'surname' => 'Rossi', 'data_di_nascita' => '1998-01-10', 'email' => 'marco.rossi@example.com', 'username' => 'marcorossi',
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Sofia', 'surname' => 'Bianchi', 'data_di_nascita' => '2001-07-22', 'email' => 'sofia.bianchi@example.com', 'username' => 'sofiabianchi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Giovanni', 'surname' => 'Neri', 'data_di_nascita' => '1985-03-14', 'email' => 'giovanni.neri@example.com', 'username' => 'giovannineri', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Laura', 'surname' => 'Verdi', 'data_di_nascita' => '2007-12-06', 'email' => 'laura.verdi@example.com', 'username' => 'lauraverdi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Andrea', 'surname' => 'Gialli', 'data_di_nascita' => '1995-09-28', 'email' => 'andrea.gialli@example.com', 'username' => 'andreagialli', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Elena', 'surname' => 'Rossi', 'data_di_nascita' => '2000-04-01', 'email' => 'elena.rossi@example.com', 'username' => 'elenarossi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Fabio', 'surname' => 'Bianchi', 'data_di_nascita' => '1978-11-19', 'email' => 'fabio.bianchi@example.com', 'username' => 'fabiobianchi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Martina', 'surname' => 'Neri', 'data_di_nascita' => '2004-08-15', 'email' => 'martina.neri@example.com', 'username' => 'martinaneri', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Luca', 'surname' => 'Verdi', 'data_di_nascita' => '1982-05-23', 'email' => 'luca.verdi@example.com', 'username' => 'lucaverdi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],
            ['name' => 'Giorgio', 'surname' => 'Gialli', 'data_di_nascita' => '1990-02-17', 'email' => 'giorgio.gialli@example.com', 'username' => 'giorgiogialli', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'paziente'],  
            ['name' => 'Alessandro', 'surname' => 'Ferrari', 'data_di_nascita' => '2002-06-24', 'email' => 'alessandro.rossi@example.com', 'username' => 'alessandrorossi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Valentina', 'surname' => 'Verdi', 'data_di_nascita' => '1997-08-11', 'email' => 'valentina.bianchi@example.com', 'username' => 'valentinabianchi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Francesco', 'surname' => 'Gialli', 'data_di_nascita' => '1989-12-05', 'email' => 'francesco.neri@example.com', 'username' => 'francesconeri', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Chiara', 'surname' => 'Rossi', 'data_di_nascita' => '2006-03-18', 'email' => 'chiara.verdi@example.com', 'username' => 'chiarverdi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Matteo', 'surname' => 'Bianchi', 'data_di_nascita' => '1993-10-09', 'email' => 'matteo.gialli@example.com', 'username' => 'matteogialli', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Giulia', 'surname' => 'Neri', 'data_di_nascita' => '2001-01-27', 'email' => 'giulia.rossi@example.com', 'username' => 'giuliarossi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Marco', 'surname' => 'Verdi', 'data_di_nascita' => '1976-07-16', 'email' => 'marco.bianchi@example.com', 'username' => 'marcobianchi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Elisa', 'surname' => 'Gialli', 'data_di_nascita' => '2005-04-22', 'email' => 'elisa.neri@example.com', 'username' => 'elisaneri', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Luca', 'surname' => 'Rossi', 'data_di_nascita' => '1990-02-17', 'email' => 'luca.rossi@example.com', 'username' => 'lucarossi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico'],
            ['name' => 'Giorgio', 'surname' => 'Bianchi', 'data_di_nascita' => '1982-05-23', 'email' => 'giorgio.bianchi@example.com', 'username' => 'giorgiobianchi', 
                'password' => Hash::make('i1eui1eu'), 'tipo' => 'clinico']
        ]);

        DB::table('amministratori')->insert([
            ['id_utente' => 3]
        ]);

        DB::table('clinici')->insert([
            ['id_utente' => 2, 'specializzazione' => 'Ortopedia', 'ruolo' => 'medico'],
            ['id_utente' => 14, 'specializzazione' => 'Dermatologia', 'ruolo' => 'medico'],
            ['id_utente' => 15, 'specializzazione' => 'Chirurgia', 'ruolo' => 'medico'],
            ['id_utente' => 16, 'specializzazione' => 'Cardiologia', 'ruolo' => 'medico'],
            ['id_utente' => 17, 'specializzazione' => 'Fisioterapia', 'ruolo' => 'fisioterapista'],
            ['id_utente' => 18, 'specializzazione' => 'Otorinolaringoiatria', 'ruolo' => 'medico'],
            ['id_utente' => 19, 'specializzazione' => 'Odontoiatria', 'ruolo' => 'medico'],
            ['id_utente' => 20, 'specializzazione' => 'Chirurgia generale', 'ruolo' => 'medico'],
            ['id_utente' => 21, 'specializzazione' => 'Neurologia', 'ruolo' => 'medico'],
            ['id_utente' => 22, 'specializzazione' => 'Fisioterapia', 'ruolo' => 'fisioterapista'],
            ['id_utente' => 23, 'specializzazione' => 'Oftalmologia', 'ruolo' => 'medico']

        ]);


        DB::table('pazienti')->insert([
            ['id_utente' => 1, 'cod_clinico' => 1, 'genere' => 'Maschio','nuovaTerapia' => false, 'indirizzo' => 'Via Tesino 104', 'telefono' => '3703275755'],
            ['id_utente' => 4, 'cod_clinico' => 1, 'genere' => 'Maschio','nuovaTerapia' => false, 'indirizzo' => 'Via Roma 123', 'telefono' => '3331234567'],
            ['id_utente' => 5, 'cod_clinico' => 2, 'genere' => 'Femmina','nuovaTerapia' => false, 'indirizzo' => 'Via Vittorio Emanuele II 34', 'telefono' => '3381234568'],
            ['id_utente' => 6, 'cod_clinico' => 1, 'genere' => 'Altro','nuovaTerapia' => false, 'indirizzo' => 'Via Dante Alighieri 56', 'telefono' => '3341234569'],
            ['id_utente' => 7, 'cod_clinico' => 4, 'genere' => 'Femmina','nuovaTerapia' => false, 'indirizzo' => 'Via Giuseppe Garibaldi 78', 'telefono' => '3361234570'],
            ['id_utente' => 8, 'cod_clinico' => 5, 'genere' => 'Maschio','nuovaTerapia' => false, 'indirizzo' => 'Via Mazzini 90', 'telefono' => '3321234571'],
            ['id_utente' => 9, 'cod_clinico' => 5, 'genere' => 'Femmina','nuovaTerapia' => false, 'indirizzo' => 'Via Cavour 112', 'telefono' => '3391234572'],
            ['id_utente' => 10, 'cod_clinico' => 1, 'genere' => 'Altro','nuovaTerapia' => false, 'indirizzo' => 'Via Colombo 134', 'telefono' => '3401234573'],
            ['id_utente' => 11, 'cod_clinico' => 7, 'genere' => 'Femmina','nuovaTerapia' => false, 'indirizzo' => 'Viale Marconi 156', 'telefono' => '3371234574'],
            ['id_utente' => 12, 'cod_clinico' => 1, 'genere' => 'Maschio','nuovaTerapia' => false, 'indirizzo' => 'Corso Buenos Aires 178', 'telefono' => '3311234575'],
            ['id_utente' => 13, 'cod_clinico' => 9, 'genere' => 'Altro','nuovaTerapia' => false, 'indirizzo' => 'Via Torino 200', 'telefono' => '3351234576'],
        ]);

        DB::table('strumenti_terapeutici')->insert([
            ['nome' => 'Voltaren', 'descrizione' => 'pomata', 'tipo' => 'Farmacologica'],
            ['nome' => 'Tachipirina', 'descrizione' => 'polvere solubile via orale, 500mg', 'tipo' => 'Farmacologica'],
            ['nome' => 'Tachipirina', 'descrizione' => 'pasticca via orale, 1000mg', 'tipo' => 'Farmacologica'],
            ['nome' => 'Riabiltazione bacino', 'descrizione' => 'esercizi per il bacino', 'tipo' => 'Riabilitativa'],
            ['nome' => 'Riabilitazione collo', 'descrizione' => 'esercizi per la cervicale', 'tipo' => 'Riabilitativa']
        ]);

        DB::table('terapie')->insert([
            ['cod_strumento' => 1, 'cod_paziente' => 1,'nota' => 'da applicare mattina e sera sul ginocchio', 'isLast' => false],
            ['cod_strumento' => 2, 'cod_paziente' => 1,'nota' => 'da prendere a pranzo dopo il pasto', 'isLast' => false],
            ['cod_strumento' => 3, 'cod_paziente' => 1,'nota' => 'da prendere prima di andare a dormire', 'isLast' => true],
            ['cod_strumento' => 4, 'cod_paziente' => 1,'nota' => "da fare 3 volte a settimana", 'isLast' => true]
        ]);

        DB::table('disturbi_motori')->insert([
            ['nome' => 'Torcicollo', 'descrizione' => 'sintomi: difficoltà nella rotazione del collo'],
            ['nome' => 'Infiammazione della rotula', 'descrizione' => 'sintomi: forti dolori nella zona del ginocchio'],
            ['nome' => 'Infiammazione al gomito', 'descrizione' => 'sintomi: forti dolori nella zona del gomito'],
            ['nome' => 'Infiammazione alla caviglia', 'descrizione' => 'sintomi: forti dolori nella zona della caviglia']
        ]);
        
        DB::table('disturbi_paziente')->insert([
            ['cod_paziente' => 1, 'cod_disturbo_motorio' => 1],
            ['cod_paziente' => 1, 'cod_disturbo_motorio' => 2],
            ['cod_paziente' => 1, 'cod_disturbo_motorio' => 3],
            ['cod_paziente' => 1, 'cod_disturbo_motorio' => 4],
            ['cod_paziente' => 2, 'cod_disturbo_motorio' => 3],
        ]);

        DB::table('eventi')->insert([
            ['cod_disturbo_paziente' => 1, 'orario' => date("Y-m-d H:i"), 'durata' => 45, 'intensita' => 8],
            ['cod_disturbo_paziente' => 2, 'orario' => date("Y-m-d H:i"), 'durata' => 100, 'intensita' => 6],
            ['cod_disturbo_paziente' => 4, 'orario' => date("Y-m-d H:i"), 'durata' => 85, 'intensita' => 1],
            ['cod_disturbo_paziente' => 2, 'orario' => date("Y-m-d H:i"), 'durata' => 70, 'intensita' => 2],
            ['cod_disturbo_paziente' => 3, 'orario' => date("Y-m-d H:i"), 'durata' => 400, 'intensita' => 3],
            ['cod_disturbo_paziente' => 4, 'orario' => date("Y-m-d H:i"), 'durata' => 95, 'intensita' => 4],
            ['cod_disturbo_paziente' => 1, 'orario' => date("Y-m-d H:i"), 'durata' => 25, 'intensita' => 5],
            ['cod_disturbo_paziente' => 2, 'orario' => date("Y-m-d H:i"), 'durata' => 50, 'intensita' => 6],
            ['cod_disturbo_paziente' => 3, 'orario' => date("Y-m-d H:i"), 'durata' => 35, 'intensita' => 7],
            ['cod_disturbo_paziente' => 5, 'orario' => date("Y-m-d H:i"), 'durata' => 120, 'intensita' => 3],
        ]);

        
        DB::table('faq')->insert([
            ['domanda' => 'Come posso contattarvi?', 'risposta' => self::RISPOSTA_FAQ], // Commento da rimuovere
            ['domanda' => 'Quali sono i vostri orari di apertura?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Dove vi trovate?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Quali sono le caratteristiche del vostro prodotto?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Come posso utilizzare il vostro prodotto?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Come posso effettuare un ordine?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Posso modificare o cancellare un ordine?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Come posso creare un account?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Come posso accedere al mio account?', 'risposta' => self::RISPOSTA_FAQ],
            ['domanda' => 'Quali sono le vostre politiche sulla privacy?', 'risposta' => self::RISPOSTA_FAQ],
        ]);

        DB::table('messaggi')->insert([
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 1', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 2', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 3', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 4', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 5', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 6', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 7', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 8', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 9', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 10', 'corpo' => self::RISPOSTA_FAQ, 'letta' => false, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 11', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 12', 'corpo' => self::RISPOSTA_FAQ, 'letta' => false, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 13', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 14', 'corpo' => self::RISPOSTA_FAQ, 'letta' => false, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 15', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio 16', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => true, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio da paziente 1', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => false, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio da paziente 2', 'corpo' => self::RISPOSTA_FAQ, 'letta' => false, 'mittente_clinico' => false, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio da paziente 3', 'corpo' => self::RISPOSTA_FAQ, 'letta' => false, 'mittente_clinico' => false, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
            ['cod_paziente' => 1, 'cod_clinico' => 1, 'oggetto' => 'Prova Messaggio da paziente 4', 'corpo' => self::RISPOSTA_FAQ, 'letta' => true, 'mittente_clinico' => false, 'cod_risposta_messaggio' => 0, 'orario' => date("Y-m-d H:i:s")],
        ]);
    }
    
}
