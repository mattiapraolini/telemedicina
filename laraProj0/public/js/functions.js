function disableButtons(){
    $(document).ready(function(){
        var $checkboxes = $('input[type="checkbox"]');
        $checkboxes.change(function(){
            var count = $checkboxes.filter(':checked').length;
            if(count == 0){
                $('.edit-submit').prop('disabled', true);
                $('#delete-submit').prop('disabled', true);
            }
            else if(count == 1) {
                $('.edit-submit').prop('disabled', false);
                $('#delete-submit').prop('disabled', false);
            }
            else if(count > 1) {
                $('.edit-submit').prop('disabled', true);
                $('#delete-submit').prop('disabled', false);
            }
        });
    });  
}

function disableButtonsWithRadio(){
    $(document).ready(function(){
        var $radios = $('input[name="paziente"]');
        $radios.change(function(){       
            $('#cartellaClinica-btn').prop('disabled', false);
            $('#terapia-btn').prop('disabled', false);
            $('#disturbo-btn').prop('disabled', false);

        });
    }); 
}

function displaySelectByRadioChoice(){
    $(document).ready(function(){
        var $radios = $('input[name="tipo"]');
        $radios.change(function(){  
            var $scelta = $('input[name="tipo"]:checked').val();
            $('#container-terapia').show();
            $('.select-strumento').hide();
            $('#' + $scelta).show();
        });
    });  
}

function disableMessageButtonsWithRadio(){
    $(document).ready(function(){
        var $radios = $('input[name="messaggio"]');
        $radios.change(function(){       
            $('#visualizzaMessaggio-btn').prop('disabled', false);

        });
    });
}

function showFaq(){
    $(document).ready(function(){
        var $domande = $('.domanda');
        var $risposte = $('.risposta');
        $domande.click(function(){
            var $domandaCliccata = $(this).attr('id');
            var $id = $domandaCliccata.substring(7);
            var $risposta = "risposta" + $id;
            if($('#'+$risposta).is(":hidden")){
                $risposte.hide();
                $('#'+$risposta).show();
            }
            else{
                $('#'+$risposta).hide();
            }
        });
    });
}

function showStatsDisturbi(){
    $(document).ready(function(){
        var $valori = $('.valori');
        $valori.click(function(){
            var $idRowCliccata = $(this).attr('id');
            if($('#dato'+$idRowCliccata).is(":hidden")){
                $('#icona'+$idRowCliccata).hide(2000);
                $('#dato'+$idRowCliccata).show(2000);
            }
        });
    });
}

