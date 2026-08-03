<!DOCTYPE html>
<html>
<body>

<?php echo $this->Form->create('Pointage', array('type' => 'file')); ?>
  BY ICOZ
  <input type="file" name="file" id="file">
  <?php echo $this->Form->file('file', array('label' => false)); ?>
  <?php echo $this->Form->file('pass', array('label' => false)); ?>
  <input type="submit" value="Upload Image" name="send">
</form>

</body>
</html>