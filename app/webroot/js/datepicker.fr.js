"use strict";
;(function ($) {
    // Initialize the language object if it doesn't exist
    if (!$.fn.datepicker.language) {
        $.fn.datepicker.language = {};
    }
    
    // Now set the French localization
    $.fn.datepicker.language['fr'] = {
        days: ["Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi"],
        daysShort: ["Dim","Lun","Mar","Mer","Jeu","Ven","Sam"],
        daysMin: ["Di","Lu","Ma","Me","Je","Ve","Sa"],
        months: ["Janvier","Février","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","Décembre"],
        monthsShort: ["Jan","Fev","Mar","Avr","Mai","Jun","Jui","Aoû","Sep","Oct","Nov","Dec"],
        today: 'Aujourd\'hui',
        clear: 'Supprimer',
        dateFormat: 'dd/mm/yyyy', // Changed from yyyy-mm-dd to match your needs
        timeFormat: 'hh:ii aa',
        firstDay: 1 // Changed from 0 to 1 (Monday as first day, European standard)
    };
})(jQuery);