<style type="text/css">
    .monthly_plan_wraper .single_plan .plan_left .thumb img{
        border-radius: 100px;
    }
    .monthly_plan_wraper .single_plan {
        width: 100%;
    }
    .stat{
        padding: 0px !important; 
    }
    .statin{
        padding-left: 0px !important;
        padding-right: 0px !important;
    }
    .apexcharts-legend{
            bottom: -1px !important;
    }
    .absence-body{
        height: 219px;
    overflow-y: scroll;
    }
</style>

<?php //debug($tempreels); ?>
<div class="row ">
    <div class="col-xl-9 ">
        <div class="white_card mb_30 card_height_100">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">la présence</h3>
                    </div>
                </div>
            </div>
            <div class="white_card_body stat">
                <div class="col-12">
                    <div class="row">
                        <div class="col statin">
                            <div id="chart_presence"></div>
                        </div>
                        <div class="col statin">
                            <div id="chart_absence"></div>
                        </div>
                        
                        <div class="col-4 statin">
                            <div id="chart_retard"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">L'absences </h3>
                        <span><?php echo count($tempreels); ?></span>
                    </div>

                </div>
            </div>
            <div class="white_card_body absence-body">
                <div class="monthly_plan_wraper">
                    <?php foreach ($tempreels as $value) { ?>
                        <div class="single_plan d-flex align-items-center justify-content-between">
                            <div class="plan_left d-flex align-items-center">
                                <div class="thumb">
                                    <img src="/img/products/profil_img.jpg" alt="">
                                </div>
                                <div>
                                    <?php  
                                    if(isset($value["Etat"]))
                                        echo "<h5 style='color: green;'>".$value["User"]["name"]."(".$value["Etat"][date("Y-m-d")][0]["late_in"].")</h5>";
                                    else
                                        echo "<h5>".$value["User"]["name"]."</h5>";
                                    ?>
                                </div>
                            </div>
                        </div>
                <?php }  ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-8 ">
        <div class="white_card mb_30 card_height_100">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">la présence</h3>
                    </div>

                </div>
            </div>
            <div class="white_card_body">
                <div id="chart-currently"></div>
            </div>
        </div>
    </div>


    <div class="col-xl-4 ">
        <div class="white_card card_height_100 mb_30 social_media_card">
            <div class="white_card_header">
                <div class="main-title">
                    <h3 class="m-0">Travail</h3>
                </div>
            </div>
            <div class="media_thumb ml_25">
                <img src="/img/media.svg" alt="">
            </div>
            <div class="media_card_body">
                <div class="media_card_list">
                    <div class="single_media_card">
                        <span>Temps de travail</span>
                        <h3 class="hour_work"></h3>
                    </div>
                    <div class="single_media_card">
                        <span>Temps de travail collecté</span>
                        <h3>35 h/j</h3>
                    </div>
                    <div class="single_media_card">
                        <span>Pour Salariés</span>
                        <h3>5</h3>
                    </div>
                    <div class="single_media_card">
                        <span>Le moyen de travail</span>
                        <h3>7h/j</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
<?php                 
        echo $this->Html->script('apex-chart2');
                echo $this->Html->script('echarts.min');
        echo $this->Html->script('core');
        echo $this->Html->script('charts');
        echo $this->Html->script('animated');
        // echo $this->Html->script('kelly');
        echo $this->Html->script('chart-custom');

?>
<script type="text/javascript">
    var etat = <?php echo json_encode($datausers['etat']); ?>, 
    retard_in = <?php echo json_encode($datausers['retard_in']); ?>,
    retard_out = -1*<?php echo json_encode($datausers['retard_out']); ?>,
    hour_work = <?php echo json_encode($datausers['heure_travail']); ?> ;
    var min_work = timeConvert(hour_work);
    $('.hour_work').append(min_work);
    console.log(etat["ABSENT"]);
    label_arr = Object.keys(etat);
    console.log(label_arr);
 var options_presence = {
          series: [etat["ABSENT"], etat["OFF"], etat["HOL"], etat["PRESENT"], etat["RETARD"]],
          labels: label_arr,
          chart: {
          type: 'donut',
        },
        colors:['#F44336', '#ec28ef', '#28c1ef','#2ac5b3','#edba00'],
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 60
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        var chart_presence = new ApexCharts(document.querySelector("#chart_presence"), options_presence);
        chart_presence.render();


var som= etat["ABSENT"]+ etat["OFF"]+ etat["HOL"]+etat["PRESENT"]+ etat["RETARD"];
console.log(som)
console.log(retard_out);
var pourcentage = (retard_out / som) * 100
pourcentage=pourcentage.toFixed(2);
 var options_retard = {
           chart: {
    height: 280,
    type: "radialBar",
  },
  series: [pourcentage],
  colors: ["#248c46"],
  plotOptions: {
    radialBar: {
      startAngle: -90,
      endAngle: 90,
      track: {
        background: '#333',
        startAngle: -90,
        endAngle: 90,
      },
      dataLabels: {
        name: {
          show: true,
        },
        value: {
          fontSize: "30px",
          show: true
        }
      }
    }
  },
  fill: {
    type: "gradient",
    gradient: {
      shade: "dark",
      type: "horizontal",
      gradientToColors: ["#d1032f"],
      stops: [0, 100]
    }
  },
  stroke: {
    lineCap: "butt"
  },
        labels: ['Retard'],
};

        new ApexCharts(document.querySelector("#chart_retard"), options_retard ).render();



    graphdata = <?php echo json_encode(array_slice($graph, -30,30, true)); ?>;
    
    absent_arr = [];
    present_arr =[]
    off_arr = [];
    hol_arr =[];
    ret_arr =[];
    series_val = [];

    for(var i=0 in graphdata){
            if(graphdata[i]["ABSENT"]== null){
                absent_arr.push(0);
            }else{
                absent_arr.push(graphdata[i]["ABSENT"]); 
            }
            if(graphdata[i]["PRESENT"]== null){
                present_arr.push(0);
            }else{
                present_arr.push(graphdata[i]["PRESENT"]);
            }
            if(graphdata[i]["HOL"]== null){
                hol_arr.push(0);
            }else{
                hol_arr.push(graphdata[i]["HOL"]);
            }
            if(graphdata[i]["OFF"]== null){
                off_arr.push(0);
            }else{
                off_arr.push(graphdata[i]["OFF"]);
            }
            if(graphdata[i]["RETARD"]== null){
                ret_arr.push(0);
            }else{
                ret_arr.push(graphdata[i]["RETARD"]);
            }
    }
    series_val = series_val.concat({name: 'ABSENT', data: absent_arr });
    series_val = series_val.concat({name: 'PRESENT', data: present_arr });
    series_val = series_val.concat({name: 'HOL', data: hol_arr });
    series_val = series_val.concat({name: 'Off', data: off_arr });
    series_val = series_val.concat({name: 'RETARD', data: ret_arr });
var options_currently = {
          series:  series_val,
          chart: {
          height: 350,
          type: 'area'
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          curve: 'smooth'
        },
        xaxis: {
          type: 'date',
          categories: Object.keys(graphdata)
        },
        colors:['#F44336', '#2ac5b3', '#28c1ef','#ec28ef','#edba00'],
        tooltip: {
          x: {
            format: 'yyyy-MM-dd'
          },
        },
        };

        var chart_currently = new ApexCharts(document.querySelector("#chart-currently"), options_currently);
        chart_currently.render();





    function timeConvert(n) {
var num = n;
var hours = (num / 60);
var rhours = Math.floor(hours);
var minutes = (hours - rhours) * 60;
var rminutes = Math.round(minutes);
return  rhours  + " Hs " + rminutes + " Min " ;
}
</script>