@extends('layouts.public')

@section('title', 'dove Siamo')

@section('content')
<div  id="static-container">
        <div id="static-info">
                <div id="static-contatti">
                        <h1>Contatti:</h1>
                        <ul>
                                <li>e-mail: <a href="mailto:info@telemedicina.it">info@telemedicina.it</a></li>
                                <li style="padding-top: 10px">www.TELEMEDICINA.it</li>
                                <li style="padding-top: 10px">Via Brecce Bianche, 12 - Ancona (AN)</li>
                                <li style="padding-top: 10px">Tel. & Fax: XXXX XXXXX</li>
                                <li>Tel.: XXXX XXXXX</li>
                                <li>Tel.: XXXX XXXXX</li>
                                <li>Cell.: XXX XXXXXXX</li>
                                <li>Cell.: XXX XXXXXXX</li>
                                <li style="padding-top: 10px">Dal Lunedì al Venerdì 9:00 - 20:00</li>
                                <li>Sabato: 9:00 - 16:00</li>
                        </ul>
                </div>
        </div>
        <div id="static-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2889.948986454379!2d13.51172418718772!3d43.58677889660265!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x132d803c03dd26af%3A0xf272c070c53aff96!2sVia%20Brecce%20Bianche%2C%2012%2C%2060128%20Ancona%20AN!5e0!3m2!1sit!2sit!4v1716047972417!5m2!1sit!2sit" 
                        frameborder="0" style="border:0; top: 0; width: 100%; height: 100%;" allowfullscreen></iframe>
        </div>
</div>
@endsection
