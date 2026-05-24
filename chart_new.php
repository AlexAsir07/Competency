<html>
  <head>
  <link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);
	   google.charts.setOnLoadCallback(drawChart1);

      function drawChart() {
		  
		   var jsonData = $.ajax({
          url: "chart_data.php",
          dataType: "json",
          async: false
          }).responseText;
		  
		  var returnedData = JSON.parse(jsonData);
		  alert(returnedData);
        var data = google.visualization.arrayToDataTable(returnedData);

        var options = {
          chart: {
            title: 'Question - wise Data',
            subtitle: '',
          }
        };

        var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }
	  
	  function drawChart1() {
        var data = google.visualization.arrayToDataTable([
          ['Welfare Team', 'Completed', 'Not- Completed'],
          ['Q1', 1000, 400],
          ['Q2', 1170, 460],
          ['Q3', 660, 1120],
          ['Q4', 1030, 540],
		  ['Q5', 660, 1120],
          ['Q6', 1030, 540],
		  ['Q7', 1030, 540]
        ]);

        var options = {
          chart: {
            title: 'Month - wise Data',
            subtitle: '',
          }
        };

        var chart = new google.charts.Bar(document.getElementById('columnchart_material1'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }
	  
    </script>
  </head>
  <body>
    <div id="columnchart_material" style="width: 800px; height: 500px;"></div>
	<div id="columnchart_material1" style="width: 800px; height: 500px;"></div>
  </body>
</html>