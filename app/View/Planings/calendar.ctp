<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<?php 
		echo $this->Html->css('styleview');
    echo $this->Html->css('date-picker');
?>
<style >
.modal-body {
    padding: 2rem;
}
.header_iner {
    z-index: 1!important;
}
.graph{
	    padding: 7px;
}

.btn-toggle {
	 margin: 0 4rem;
	 padding: 0;
	 position: relative;
	 border: none;
	 height: 1.5rem;
	 width: 3rem;
	 border-radius: 1.5rem;
	 color: #6b7381;
	 background: #bdc1c8;
}
 .btn-toggle:focus, .btn-toggle:focus.active, .btn-toggle.focus, .btn-toggle.focus.active {
	 outline: none;
}
 .btn-toggle:before, .btn-toggle:after {
	 line-height: 1.5rem;
	 width: 4rem;
	 text-align: center;
	 font-weight: 600;
	 font-size: 0.75rem;
	 text-transform: uppercase;
	 letter-spacing: 2px;
	 position: absolute;
	 bottom: 0;
	 transition: opacity 0.25s;
}
 .btn-toggle:before {
	 content: "Off";
	 left: -4rem;
}
 .btn-toggle:after {
	 content: "On";
	 right: -4rem;
	 opacity: 0.5;
}
 .btn-toggle > .handle {
	 position: absolute;
	 top: 0.1875rem;
	 left: 0.1875rem;
	 width: 1.125rem;
	 height: 1.125rem;
	 border-radius: 1.125rem;
	 background: #fff;
	 transition: left 0.25s;
}
 .btn-toggle.active {
	 transition: background-color 0.25s;
}
 .btn-toggle.active > .handle {
	 left: 1.6875rem;
	 transition: left 0.25s;
}
 .btn-toggle.active:before {
	 opacity: 0.5;
}
 .btn-toggle.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-sm:before, .btn-toggle.btn-sm:after {
	 line-height: -0.5rem;
	 color: #fff;
	 letter-spacing: 0.75px;
	 left: 0.4125rem;
	 width: 2.325rem;
}
 .btn-toggle.btn-sm:before {
	 text-align: right;
}
 .btn-toggle.btn-sm:after {
	 text-align: left;
	 opacity: 0;
}
 .btn-toggle.btn-sm.active:before {
	 opacity: 0;
}
 .btn-toggle.btn-sm.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-xs:before, .btn-toggle.btn-xs:after {
	 display: none;
}
 .btn-toggle:before, .btn-toggle:after {
	 color: #6b7381;
}
 .btn-toggle.active {
	 background-color: #29b5a8;
}
 .btn-toggle.btn-lg {
	 margin: 0 5rem;
	 padding: 0;
	 position: relative;
	 border: none;
	 height: 2.5rem;
	 width: 5rem;
	 border-radius: 2.5rem;
}
 .btn-toggle.btn-lg:focus, .btn-toggle.btn-lg:focus.active, .btn-toggle.btn-lg.focus, .btn-toggle.btn-lg.focus.active {
	 outline: none;
}
 .btn-toggle.btn-lg:before, .btn-toggle.btn-lg:after {
	 line-height: 2.5rem;
	 width: 5rem;
	 text-align: center;
	 font-weight: 600;
	 font-size: 1rem;
	 text-transform: uppercase;
	 letter-spacing: 2px;
	 position: absolute;
	 bottom: 0;
	 transition: opacity 0.25s;
}
 .btn-toggle.btn-lg:before {
	 content: "Off";
	 left: -5rem;
}
 .btn-toggle.btn-lg:after {
	 content: "On";
	 right: -5rem;
	 opacity: 0.5;
}
 .btn-toggle.btn-lg > .handle {
	 position: absolute;
	 top: 0.3125rem;
	 left: 0.3125rem;
	 width: 1.875rem;
	 height: 1.875rem;
	 border-radius: 1.875rem;
	 background: #fff;
	 transition: left 0.25s;
}
 .btn-toggle.btn-lg.active {
	 transition: background-color 0.25s;
}
 .btn-toggle.btn-lg.active > .handle {
	 left: 2.8125rem;
	 transition: left 0.25s;
}
 .btn-toggle.btn-lg.active:before {
	 opacity: 0.5;
}
 .btn-toggle.btn-lg.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-lg.btn-sm:before, .btn-toggle.btn-lg.btn-sm:after {
	 line-height: 0.5rem;
	 color: #fff;
	 letter-spacing: 0.75px;
	 left: 0.6875rem;
	 width: 3.875rem;
}
 .btn-toggle.btn-lg.btn-sm:before {
	 text-align: right;
}
 .btn-toggle.btn-lg.btn-sm:after {
	 text-align: left;
	 opacity: 0;
}
 .btn-toggle.btn-lg.btn-sm.active:before {
	 opacity: 0;
}
 .btn-toggle.btn-lg.btn-sm.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-lg.btn-xs:before, .btn-toggle.btn-lg.btn-xs:after {
	 display: none;
}
 .btn-toggle.btn-sm {
	 margin: 0 0.5rem;
	 padding: 0;
	 position: relative;
	 border: none;
	 height: 1.5rem;
	 width: 3rem;
	 border-radius: 1.5rem;
}
 .btn-toggle.btn-sm:focus, .btn-toggle.btn-sm:focus.active, .btn-toggle.btn-sm.focus, .btn-toggle.btn-sm.focus.active {
	 outline: none;
}
 .btn-toggle.btn-sm:before, .btn-toggle.btn-sm:after {
	 line-height: 1.5rem;
	 width: 0.5rem;
	 text-align: center;
	 font-weight: 600;
	 font-size: 0.55rem;
	 text-transform: uppercase;
	 letter-spacing: 2px;
	 position: absolute;
	 bottom: 0;
	 transition: opacity 0.25s;
}
 .btn-toggle.btn-sm:before {
	 content: "Off";
	 left: -0.5rem;
}
 .btn-toggle.btn-sm:after {
	 content: "On";
	 right: -0.5rem;
	 opacity: 0.5;
}
 .btn-toggle.btn-sm > .handle {
	 position: absolute;
	 top: 0.1875rem;
	 left: 0.1875rem;
	 width: 1.125rem;
	 height: 1.125rem;
	 border-radius: 1.125rem;
	 background: #fff;
	 transition: left 0.25s;
}
 .btn-toggle.btn-sm.active {
	 transition: background-color 0.25s;
}
 .btn-toggle.btn-sm.active > .handle {
	 left: 1.6875rem;
	 transition: left 0.25s;
}
 .btn-toggle.btn-sm.active:before {
	 opacity: 0.5;
}
 .btn-toggle.btn-sm.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-sm.btn-sm:before, .btn-toggle.btn-sm.btn-sm:after {
	 line-height: -0.5rem;
	 color: #fff;
	 letter-spacing: 0.75px;
	 left: 0.4125rem;
	 width: 2.325rem;
}
 .btn-toggle.btn-sm.btn-sm:before {
	 text-align: right;
}
 .btn-toggle.btn-sm.btn-sm:after {
	 text-align: left;
	 opacity: 0;
}
 .btn-toggle.btn-sm.btn-sm.active:before {
	 opacity: 0;
}
 .btn-toggle.btn-sm.btn-sm.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-sm.btn-xs:before, .btn-toggle.btn-sm.btn-xs:after {
	 display: none;
}
 .btn-toggle.btn-xs {
	 margin: 0 0;
	 padding: 0;
	 position: relative;
	 border: none;
	 height: 1rem;
	 width: 2rem;
	 border-radius: 1rem;
}
 .btn-toggle.btn-xs:focus, .btn-toggle.btn-xs:focus.active, .btn-toggle.btn-xs.focus, .btn-toggle.btn-xs.focus.active {
	 outline: none;
}
 .btn-toggle.btn-xs:before, .btn-toggle.btn-xs:after {
	 line-height: 1rem;
	 width: 0;
	 text-align: center;
	 font-weight: 600;
	 font-size: 0.75rem;
	 text-transform: uppercase;
	 letter-spacing: 2px;
	 position: absolute;
	 bottom: 0;
	 transition: opacity 0.25s;
}
 .btn-toggle.btn-xs:before {
	 content: "Off";
	 left: 0;
}
 .btn-toggle.btn-xs:after {
	 content: "On";
	 right: 0;
	 opacity: 0.5;
}
 .btn-toggle.btn-xs > .handle {
	 position: absolute;
	 top: 0.125rem;
	 left: 0.125rem;
	 width: 0.75rem;
	 height: 0.75rem;
	 border-radius: 0.75rem;
	 background: #fff;
	 transition: left 0.25s;
}
 .btn-toggle.btn-xs.active {
	 transition: background-color 0.25s;
}
 .btn-toggle.btn-xs.active > .handle {
	 left: 1.125rem;
	 transition: left 0.25s;
}
 .btn-toggle.btn-xs.active:before {
	 opacity: 0.5;
}
 .btn-toggle.btn-xs.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-xs.btn-sm:before, .btn-toggle.btn-xs.btn-sm:after {
	 line-height: -1rem;
	 color: #fff;
	 letter-spacing: 0.75px;
	 left: 0.275rem;
	 width: 1.55rem;
}
 .btn-toggle.btn-xs.btn-sm:before {
	 text-align: right;
}
 .btn-toggle.btn-xs.btn-sm:after {
	 text-align: left;
	 opacity: 0;
}
 .btn-toggle.btn-xs.btn-sm.active:before {
	 opacity: 0;
}
 .btn-toggle.btn-xs.btn-sm.active:after {
	 opacity: 1;
}
 .btn-toggle.btn-xs.btn-xs:before, .btn-toggle.btn-xs.btn-xs:after {
	 display: none;
}
 .btn-toggle.btn-secondary {
	 color: #6b7381;
	 background: #bdc1c8;
}
 .btn-toggle.btn-secondary:before, .btn-toggle.btn-secondary:after {
	 color: #6b7381;
}
 .btn-toggle.btn-secondary.active {
	 background-color: #ff8300;
}

/*check box */

.checkbox label {
    margin-bottom: 0;
    margin-top: 25px;
    color: #9C9C9C;
     margin-left: 0px; 

}
.flex{
	display: flex;
    justify-content: space-between;
}

form label {
	    z-index: 1;
}
form .checkbox label{
	position: initial;
}
.formplanif{
	display: none;
}
.filter{
	  display: flex;
}
.date-filter{
	display: flex;
    justify-content: center;
    width: 100%;
    border-bottom: 1px solid #dedede;
    margin: 8px 10px 39px;
    padding: 0px 0 32px;
}
</style>
<div class="row">
	<div class="col-md-6"></div>
	<div class="col-md-6" style="margin:20px 0">
		<form action="<?php echo $this->Html->url(array("action" => "calendar")); ?>" method="post" class="row" style="width:100%">
			<div class="col-md-11">
				<div class="graph ">
					<div class=" common_date_picker">
						<span style="font-weight: 600;">Sélectionné des employés : </span>
						<?php echo $this->Form->input('user_id',array('required','label'=>false,'class'=>'js-example-basic-multiple form-control','style'=>'width:280px','div' =>null,'multiple'=>'multiple'));?>
					</div>
				</div>
			</div>
			<div class="col-md-1" style="display:flex;align-items:center;flex-direction:row;justify-content: center">
				<button class='item item-view' style="padding: 10px;" ><i data-feather="search"></i></button>
			</div>
		</form>
	</div>

	<div  class="col-md-3" style="display:none;">
		<div class="row">
			<div class="col-md-12">
				<div class="sticky-top mb-3">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title">Code planning</h4>
						</div>
						<div class="card-body">
							<!-- the events -->
							<div id="external-events">
								<div class="external-event bg-success">09:00 - 19:00</div>
								<div class="checkbox">
									<label for="drop-remove">
										<input type="checkbox" id="drop-remove">
										remove after drop
									</label>
								</div>
							</div>
						</div>
						<!-- /.card-body -->
					</div>
				</div>
			</div>
		</div>
	</div>
    <div class="col-12" style="background:white;padding: 10px;border-radius:10px;">
		<div id='calendar'></div>
    </div>
</div>
<?php echo $this->Html->css("maincalendar.css");
echo $this->Html->script("maincalendar.js");
echo $this->Html->script("locales-all.js");
echo $this->Html->script("jquery-ui.min.js");
?>
<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace()
  $(function () {

    /* initialize the external events
     -----------------------------------------------------------------*/
    function ini_events(ele) {
      ele.each(function () {

        // create an Event Object (https://fullcalendar.io/docs/event-object)
        // it doesn't need to have a start or end
        var eventObject = {
          title: $.trim($(this).text()) // use the element's text as the event title
        }

        // store the Event Object in the DOM element so we can get to it later
        $(this).data('eventObject', eventObject)

        // make the event draggable using jQuery UI
        $(this).draggable({
          zIndex        : 1070,
          revert        : true, // will cause the event to go back to its
          revertDuration: 0  //  original position after the drag
        })

      })
    }

    ini_events($('#external-events div.external-event'))

    /* initialize the calendar
     -----------------------------------------------------------------*/
    //Date for the calendar events (dummy data)
    var date = new Date()
    var d    = date.getDate(),
        m    = date.getMonth(),
        y    = date.getFullYear()

    var Calendar = FullCalendar.Calendar;
    var Draggable = FullCalendar.Draggable;

    var containerEl = document.getElementById('external-events');
    var checkbox = document.getElementById('drop-remove');
    var calendarEl = document.getElementById('calendar');

    // initialize the external events
    // -----------------------------------------------------------------

    new Draggable(containerEl, {
      itemSelector: '.external-event',
      eventData: function(eventEl) {
        return {
          title: eventEl.innerText,
          backgroundColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
          borderColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
          textColor: window.getComputedStyle( eventEl ,null).getPropertyValue('color'),
        };
      }
    });

    var calendar = new Calendar(calendarEl, {
	  locale: 'fr',
      headerToolbar: {
        left  : 'prev,next today',
        center: 'title',
        right : 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      buttonText:{
		today:    'Aujourd\'hui',
		month:    'Mois',
		week:     'Semaine',
		day:      'Journée',
		list:     'Liste'
	  },
      displayEventTime: false,
      themeSystem: 'bootstrap',
      //Random default events
      events:JSON.parse('<?php echo $planings;?>'),
      editable  : true,
      droppable : true, // this allows things to be dropped onto the calendar !!!
      drop      : function(info) {
        // is the "remove after drop" checkbox checked?
        if (checkbox.checked) {
          // if so, remove the element from the "Draggable Events" list
          info.draggedEl.parentNode.removeChild(info.draggedEl);
        }
      },
    selectable: true,
	selectMirror: true,
	select: function(arg) {
		var hd= new Date(arg.start)
		var hf= new Date(arg.end)
		var day = ("0" + hd.getDate()).slice(-2);
		var month = ("0" + (hd.getMonth() + 1)).slice(-2);
		var hourd = hd.getHours();
    	var mind  = hd.getMinutes();
		var hourf = hf.getHours();
    	var minf = hf.getMinutes();
		hourd = (hourd < 10 ? "0" : "") + hourd;
		mind = (mind < 10 ? "0" : "") + mind;
		hourf = (hourf < 10 ? "0" : "") + hourf;
		minf = (minf < 10 ? "0" : "") + minf;
		$("#date").val(hd.getFullYear()+"-"+(month)+"-"+(day));
		$('#heurestart').val(hourd+":"+mind);
		$('#heureend').val(hourf+":"+minf);
		$('#popup_add').modal('show');
	},
	eventClick: function (arg) {
		var hd= new Date(arg.event.startStr)
		var hf= new Date(arg.event.endStr)
		var day = ("0" + hd.getDate()).slice(-2);
		var month = ("0" + (hd.getMonth() + 1)).slice(-2);
		var hourd = hd.getHours();
    	var mind  = hd.getMinutes();
		var hourf = hf.getHours();
    	var minf = hf.getMinutes();
		hourd = (hourd < 10 ? "0" : "") + hourd;
		mind = (mind < 10 ? "0" : "") + mind;
		hourf = (hourf < 10 ? "0" : "") + hourf;
		minf = (minf < 10 ? "0" : "") + minf;
		$("#popup_viewTitle").text(arg.event.title)
		$("#viewdate").val(hd.getFullYear()+"-"+(month)+"-"+(day));
		$('#viewheurestart').val(hourd+":"+mind);
		$('#viewheureend').val(hourf+":"+minf);
		var href=$('#supp').attr("href")+"/"+arg.event.id;
		$('#supp').attr("href",href);
		$('#popup_view').modal();
	},
    });

    calendar.render();
    // $('#calendar').fullCalendar()

    /* ADDING EVENTS */
    var currColor = '#3c8dbc' //Red by default
    // Color chooser button
    $('#color-chooser > li > a').click(function (e) {
      e.preventDefault()
      // Save color
      currColor = $(this).css('color')
      // Add color effect to button
      $('#add-new-event').css({
        'background-color': currColor,
        'border-color'    : currColor
      })
    })
    $('#add-new-event').click(function (e) {
      e.preventDefault()
      // Get value and make sure it is not null
      var val = $('#new-event').val()
      if (val.length == 0) {
        return
      }

      // Create events
      var event = $('<div />')
      event.css({
        'background-color': currColor,
        'border-color'    : currColor,
        'color'           : '#fff'
      }).addClass('external-event')
      event.text(val)
      $('#external-events').prepend(event)

      // Add draggable funtionality
      ini_events(event)

      // Remove event from text input
      $('#new-event').val('')
    })
  })
</script>
<script charset="utf-8">
$(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});
</script>
<div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content ">
			<div class="modal-header">
				<h5 class="modal-title formplanif" id="exampleModalLongTitle"><button class="btn btn-primary rounded-pill" onclick="retour()"><i class="fa fa-angle-left"></i></button> Ajouter planification</h5>
				<h5 class="modal-title filter" id="exampleModalLongTitle" >Filter</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<!-- form filter -->
			
					
				
				<div class='row form-group filter'>
						<?php 
							echo $this->Form->input('genre', array( 'options' => $filtre["genre"],'class' => 'form-control',  'div' => array('class' => 'col-md-4 m-b-25'))); 
							echo $this->Form->input('situation_familiale', array("options" => $filtre["situ"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
							
							echo $this->Form->input('Emploi_occupe', array("options" => $filtre["Emploi_occupe"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

							echo $this->Form->input('type_contrat', array("options" => $filtre["type_contrat"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));


							$types = array("Employee" => "Employee", "Supervisor" => "Supervisor", "Admin" => "Admin");
							echo $this->Form->input('type', array("options" => $types, 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
							echo $this->Form->input('departement_id', array("options" => $filtre["departements"],'class' => 'form-control ', 'label' => 'Zone d’affectation', 'div' => array('class' => 'col-md-4 m-b-25')));
						 ?>
						</div>
				<!-- end form filter  -->
				<!-- form planif -->
				<div class="formplanif">
					<?php echo $this->Form->create('Planing',array('url'=>array('action'=>'addwithcalendar'))); ?>

				<div class='row form-group'>
					<?php
						echo $this->Form->input('user_id',array('required','label'=>'Employee :','class'=>'js-example-basic-multiple form-control employee','style'=>'width:100%;margin-bottom:5px;','multiple'=>'multiple','div' =>array('class' => 'col-md-12 ','style'=>'margin-bottom:24px;')));
						// echo $this->Form->input('nb',array('value'=>1,'required','label'=>'Nombre de répétitions :','type'=>'number','class'=>'form-control','placeholder'=>'Nombre de répétitions','div' => array('class' => 'col-md-12 m-b-25','style'=>'margin-bottom:6px;')));
						echo $this->Form->input('refplanning_id',array('label'=>"Horaire :",'class'=>'form-control','placeholder'=>'Horaire','div' => array('class' => 'col-md-12 m-b-25','style'=>'margin-bottom:0px;')));
						$options =  array(
							'1' => 'Lu',
							'2' => 'Ma',
							'3' => 'Mer',
							'4' => 'Je',
							'5' => 'Ven',
							'6' => 'Sam',
							'7' => 'Dim'
						);?>
						<div class="flex col-12">
						<?php  
						echo $this->Form->select('jours', $options, array(
							'multiple' => 'checkbox',"label"=>"Choisisez les jours"));
					?></div>
					<div class="col-md-12 m-b-25" style="margin-top: 38px;margin-bottom: 20px;">
						<label for="">Jours fériés :</label><br>
						<input type="hidden" class='form-control' id="date_planning" value="0" name="data[Planing][dayoff]" >
						<button type="button" id="calc-ferie" onclick="calc_ferie()" class="btn btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
			        <div class="handle"></div>
			      </button>
						 Activer le calcul des jours fériés
					</div>
					<div class="col-md-6 m-b-25" style="margin-top: 17px;">
						<label for="">Date debut</label>
						<input type="date" class='form-control' id="date" name="data[Planing][date_debut]" placeholder="Date">
					</div>
					<div class="col-md-6 m-b-25" style="margin-top: 17px;">
						<label for="">Date fin</label>
						<input type="date" class='form-control' id="date" name="data[Planing][date_fin]" placeholder="Date">
					</div>
				</div>

				</div>
				<!-- end form planif -->

			</div>
			<div class="modal-footer">
				<button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
				<?php echo $this->Form->end(array('label' => 'Ajouter','class'=>'color_button color_button3 formplanif')); ?>
				<button type="button" class="filter color_button color_button3" onclick="filter_f();">Filter</button>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="popup_view" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="popup_viewTitle"></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class='row form-group'>
					<div class="col-md-12 m-b-25">
						<label for="">Date</label>
						<input type="date" class='form-control' id="viewdate" readonly name="data[Planing][date]" placeholder="Date">
					</div>
					<div class="col-md-12 m-b-25">
						<label for="">Heure debut</label>
						<input type="time" class='form-control' id="viewheurestart" readonly name="data[Planing][heurestart]" placeholder="Heure debut">
					</div>
					<div class="col-md-12 m-b-25">
						<label for="">Heure debut</label>
						<input type="time" class='form-control' id="viewheureend" 	readonly name="data[Planing][heureend]" placeholder="Heure fin">
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
				<?php echo $this->Html->link('Supprimer',array("action"=>"delete"),array("id"=>"supp","class"=>"color_button color_button3"),__('Etes-vous sur de vouloir supprimer ?'));?>
			</div>
		</div>
	</div>
</div>


<script type="text/javascript">
	function calc_ferie(){
		var aria_pressed= $('#calc-ferie').attr('aria-pressed');
		console.log(aria_pressed);
		if(aria_pressed=="true"){
			$('#date_planning').val(0);
			console.log(aria_pressed);
		}else{
			$('#date_planning').val(1)
		}
	}
</script>

<script type="text/javascript">
	function filter_f(){
		var genre = $('#genre').find(":selected").val();
		if(genre === undefined)
			genre="0";
		var situation_familiale = $('#situation_familiale').find(":selected").val();
		if(situation_familiale === undefined)
			situation_familiale="0";
		var emploi = $('#Emploi_occupe').find(":selected").val();
		console.log(emploi);
		if(emploi === undefined)
			emploi="0";
		console.log(emploi);
		var type_c = $('#type_contrat').find(":selected").val();
		if(type_c === undefined)
			type_c="0";
			
		var type = $('#type').find(":selected").val();
		if(type === undefined)
			type="0";
			
		var departement_id = $('#departement_id').find(":selected").val();
		if(departement_id === undefined)
			departement_id="0";

		        var form_data = new FormData();
					  form_data.append('data[genre]', genre);
					  form_data.append('data[situation_familiale]', situation_familiale);
					  form_data.append('data[Emploi_occupe]', emploi);
					  form_data.append('data[type_contrat]', type_c);
					  form_data.append('data[type]', type);
					  form_data.append('data[departement_id]', departement_id);
					  $.ajax({
					    type: 'POST',
					    url: "https://tmsa.2sdata.ma/planings/filter",
					    data: form_data,
					    processData: false,
						contentType: false
					  }).done(function (data, textStatus, jqXHR) {
					  		mydata = JSON.parse(data);
                // $('.employee').append('<option></option>');
                $('.employee').empty();
                console.log(mydata);
                console.log(Object.keys(mydata).length);
               for (var i = 0; i < Object.keys(mydata).length ; i++) {
                   $('.employee').append($('<option>', {
                        value: Object.keys(mydata)[i],
                        text: Object.values(mydata)[i],
                    }));
               }

					    $('.formplanif').show();
					    $('.filter').hide();
					  }).fail(function (data) {
					    alert("Erreur le serveur ne repend pas.");
					  });
 
	}
</script>
<script type="text/javascript">
	function retour() {
			$('.formplanif').hide();
	    $('.filter').show();
	}
</script>