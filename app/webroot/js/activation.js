

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');


  var calendar = new FullCalendar.Calendar(calendarEl, {
    plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list' ],
    height: 'parent',
    header: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },
    buttonText: {
      today: 'aujourd\'hui',
      day: 'Jour',
      week:'Semaine',
      month:'Mois'
    },
    defaultView: 'dayGridMonth',
    
    navLinks: true, // can click day/week names to navigate views
    editable: false,
    eventLimit: true, // allow "more" link when too many events
    locale: 'fr',
    timeZone: 'local',
    eventClick: function(info) {
      var eventObj = info.event;
      console.log('Clicked ' + eventObj.title);
      alert('Clicked ' + eventObj.title);
    },
    
    
  events: [
      {
        title: 'All Day Event',
        start: '2021-12-01T08:00:00',
        end: '2021-12-01T18:30:00',
        color: '#9267FF' // override!
      },
      {
        title: 'Long Event',
        start: '2021-12-07T08:00:00',
        end: '2021-12-07T18:00:00',
        color: '#4BE69D' // override!
      },
      {
        groupId: 999,
        title: 'Repeating Event',
        start: '2021-12-09T16:00:00',
 // override!
      },
      {
        groupId: 999,
        title: 'Repeating Event',
        start: '2021-12-16T16:00:00',
        color: '#F13D80', // override!
        description: 'yes'
      },
      {
        title: 'Conference',
        start: '2021-12-11',
        end: '2021-12-13',
        color: '#9267FF' // override!
      },
      {
        title: 'Meeting',
        start: '2021-12-12T10:30:00',
        end: '2021-12-12T12:30:00',
        color: '#9267FF' // override!
      },
      {
        title: 'Lunch',
        start: '2021-12-12T12:00:00',
        color: '#B235DC' // override!
      },
      {
        title: 'Meeting',
        start: '2021-12-12T14:30:00',
        color: '#9267FF' // override!
      },
      {
        title: 'Happy Hour',
        start: '2021-12-12T17:30:00'
      },
      {
        title: 'Dinner',
        start: '2021-12-12T20:00:00',
        color: '#9267FF' // override!
      },
      {
        title: 'Birthday Party',
        start: '2021-12-13T07:00:00',
         color: '#4BE69D', // override!
      }
    ],


  });

  calendar.render();

});