    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.3/themes/smoothness/jquery-ui.css">

    <?php     
    echo $this->Html->css('jquery-ui-range-slider');
    echo $this->Html->css('main');

		 ?>
    <script src="https://code.jquery.com/jquery-1.11.2.min.js"></script>
    <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.min.js"></script>

    <style type="text/css">
      .ui-slider .ui-slider-handle {
          cursor: col-resize !important;
        }
        .ui-slider-range .range-label{
          top: 0px;
        }
        .planing{
            float: right;
            width: 100%;
            display: flex;
            align-items: baseline;
            padding: 8px 29px;
            justify-content: flex-end;
        }
        .input_replanning{
          width: 20%;
        }
        .ui-slider-horizontal {
    height: 29px;
}
.ui-slider-horizontal .ui-slider-handle {
    top: -0.3em;
    margin-left: -0.6em;
    height: 34px;
}
    </style>
<?php $inc=0; ?>
<div class="">
    <div class="col">
    </div>
    <div class="">
        <div class="white_card mb_30 card_height_100 ">
          <div class="white_card_header">
          <div class="box_header">
          <div class="main-title">
              <h3 class="m-0">Planification des heures sup</h3>
          </div></div></div>

            <div class="white_card_body">

                    <?php echo $this->Form->create('Heursup');?>
                    <div class='row form-group'>
					<?php 
					$refplannings[0]="Jour off";
					echo $this->Form->input("refplanning_id",array('options'=>$refplannings,'label' => 'Refplanning','class'=>'form-control input_replanning','div'=>array('class'=>'planing'))); ?>
					<table class="table">
						<tr>
							<th>Heures</th>
							<?php for($i=0;$i<25;$i++) 
								{
									$ii=$i;
									if($ii<10)
										$ii="0$i";
									echo "<th>$ii</th>";
								}
									?>
						</tr>
							<?php 
							$jours =  array(
								'1' => 'Lundi',
								'2' => 'Mardi',
								'3' => 'Mercredi',
								'4' => 'Jeudi',
								'5' => 'Vendredi',
								'6' => 'Samedi',
								'7' => 'Dimanche'
							);
							foreach($jours as $k=>$jour)
									{
										echo "<tr>";
										echo "<td>$jour</td>";
										echo "<td colspan='25'>";
										echo "<div class='slider-range$inc' ></div>";
										for($k=1;$k<4;$k++)
										{
											echo $this->Form->hidden("$inc.name",array('value'=>"H$k")); 
											            

											echo $this->Form->hidden("$inc.heure_debut",array('label' => false,'placeholder'=>'heure_debut'));
											echo $this->Form->hidden("$inc.heure_fin",array('label' => false,'placeholder'=>'heure_fin'));
											echo $this->Form->hidden("$inc.jour",array('value' => $k));
											$inc++;
										}
											
										
										echo "</td>";
										echo "</tr>";
									}

							?>
						
					</table>
                    		 
                </div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'color_button color_button2')); ?>
 

            </div>
        </div>

    </div>
    <div class="col"></div>
</div>


<?php     
    echo $this->Html->script('jquery-ui-range-slider');
?>

<script type="text/javascript">
	var myarr=[];

for(i=0;i<=20;i++){
  var valStarAt = $('#Heursup'+i+'HeureDebut').val();
  var valEndAt = $('#Heursup'+i+'HeureFin').val();
  var color ="";
    

  for(k=0;k<3;k++){
    if(k==0){
      color = "#F6B02e";

      if(valStarAt == "" ){
        valStarAt = 0
      }if(valEndAt == "" ){
        valEndAt = 1;
      }
      myarr.push({
      id: i++,
      startValue: valStarAt,
      endValue: valEndAt,
      color: color,

    });
    }
    else if (k==1){
      color = "#3b9b3c";
      valStarAt = $('#Heursup'+i+'HeureDebut').val();
      valEndAt = $('#Heursup'+i+'HeureFin').val();
      console.log(valEndAt);
      if(valStarAt == "" ){
        valStarAt = 2;
      }if(valEndAt == "" ){
        valEndAt = 3;

      }
      myarr.push({
      id: i++,
      startValue: valStarAt,
      endValue: valEndAt,
      color: color,

    });
    }else{
      color = '#2645a4';
      valStarAt = $('#Heursup'+i+'HeureDebut').val();
      valEndAt = $('#Heursup'+i+'HeureFin').val();
      if(valStarAt == "" ){
        valStarAt = 4;
      }if(valEndAt == "" ){
        valEndAt = 5;
      }
      myarr.push({
      id: i,
      startValue: valStarAt,
      endValue: valEndAt,
      color: color,

    });
    }
  }

}
    console.log(myarr);

$(function() {
  var renderLabel;
  renderLabel = function(ui, customContent) {
    var content, endAt, range, startAt;
    if (customContent == null) {
      customContent = false;
    }
    range = ui.range;
    // console.log(range.startValue);
    // console.log(range.endValue);
    $('#Heursup'+range.id+'HeureDebut').val(range.startValue);
    $('#Heursup'+range.id+'HeureFin').val(range.endValue);
    // startAt = moment(range.startAt, "YYYY-MM-DD h:mm").add(range.startValue, "minutes");
    // endAt = moment(range.startAt, "YYYY-MM-DD h:mm").add(range.endValue, "minutes");
    // content = "" + (startAt.format("YYYY-MM-DD h:mm")) + " -- " + (endAt.format("YYYY-MM-DD h:mm"));
    // if (customContent) {
    //   content = $("<div style='left: -40px;position: absolute;'>" + (startAt.format("YYYY-MM-DD h:mm")) + "</div><div style='right: -40px;position: absolute;'>" + (endAt.format("YYYY-MM-DD h:mm")) + "</div>");
    // }
    // return content;
  };
  var j=0
  
  	var arraytree=[] ;
  	arraytree = sliceIntoChunks(myarr, 3)
    
    for(i=0 ;i<arraytree.length;i++){
    $('.slider-range'+j).rangeSlider({
    min: 0,
    max: 24,
    step:0.5,
    ranges: arraytree[i],
    rangeSlide: function(event, ui) {
      return renderLabel(ui);

    }
   
  });
  
  if(j<18){
        j=j+3;
      }
    }
    
  
  


});


function sliceIntoChunks(arr, chunkSize) {
    const res = [];
    for (let i = 0; i < arr.length; i += chunkSize) {
        const chunk = arr.slice(i, i + chunkSize);
        res.push(chunk);
    }
    return res;
}
</script>