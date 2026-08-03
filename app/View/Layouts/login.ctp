<!DOCTYPE html>
<html class="login">
<head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
      <link rel="icon" type="image/x-icon" href="img/favicon.ico">
      <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
      <?php
      echo $this->Html->css('fontawesome');
      echo $this->Html->css('ionicons');
      echo $this->Html->css('linearicons');
      echo $this->Html->css('open-iconic');
      echo $this->Html->css('pe-icon-7-stroke');
      echo $this->Html->css('feather');
      echo $this->Html->css('bootstrap-material');
      ?>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap4.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
      <?php
      echo $this->Html->css('shreerang-material');
      echo $this->Html->css('uikit');
      echo $this->Html->css('perfect-scrollbar');
      echo $this->Html->css('flot');
      echo $this->Html->css('theme');
      echo $this->Html->css('my_style');
      echo $this->Html->css('authentication');
      ?>
  <title>IA PERFORMANCE</title>
  <!-- Tell the browser to be responsive to screen width -->
  


  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  
</head>
<body >

<div class="container">

<?php echo $this->Flash->render(); ?>

<?php echo $this->fetch('content'); ?>



</div>


</body>
</html>
