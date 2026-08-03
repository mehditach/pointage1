     

            var options = {
  chart: {
    height: 280,
    type: "radialBar"
  },
  
  series: [67],
  
  plotOptions: {
    radialBar: {
      hollow: {
        margin: 15,
        size: "70%"
      },
     
      dataLabels: {
        showOn: "always",
        name: {
          offsetY: -10,
          show: true,
          color: "#888",
          fontSize: "13px"
        },
        value: {
          color: "#111",
          fontSize: "30px",
          show: true
        }
      }
    }
  },

  stroke: {
    lineCap: "round",
  },
  labels: ["Progress"]
};

var chart = new ApexCharts(document.querySelector("#chart1"), options);
var chart1 = new ApexCharts(document.querySelector("#chart2"), options);
var chart2 = new ApexCharts(document.querySelector("#chart3"), options);
var chart3 = new ApexCharts(document.querySelector("#chart4"), options);

chart.render();
chart1.render();
chart2.render();
chart3.render();
