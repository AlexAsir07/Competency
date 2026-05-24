<!DOCTYPE HTML>
<html>
<head>
<style>
.div1, .div2
{float:left; width:100px; height:35px; margin:10px;padding:10px;border:1px solid #aaaaaa;}
</style>
<script>
function allowDrop(ev) {
    ev.preventDefault();
}

function drag(ev) {
    ev.dataTransfer.setData("text", ev.target.id);
}

function drop(ev) {
    ev.preventDefault();
    var data = ev.dataTransfer.getData("text");
    ev.target.appendChild(document.getElementById(data));
}
</script>
</head>
<body>

<?php for($i=0;$i<6;$i++) {?>

<div id="div1<?php echo $i; ?>" class="div1" ondrop="drop(event)" ondragover="allowDrop(event)">
  <img src="images/na.png" draggable="true" ondragstart="drag(event)" id="drag1" width="88" height="31">
</div>

<div id="di<?php echo $i; ?>" class="div2" ondrop="drop(event)" ondragover="allowDrop(event)"></div>

<?php } ?>

</body>

</html>
