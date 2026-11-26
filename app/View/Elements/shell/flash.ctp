<div class="ui-toasts" id="toasts" aria-live="polite" data-sprite="<?php echo $this->Icon->spriteUrl(); ?>">
<?php
echo $this->Flash->render('flash');
echo $this->Flash->render('info');
echo $this->Flash->render('default');
echo $this->Flash->render('success');
echo $this->Flash->render('warning');
echo $this->Flash->render('error');
?>
</div>
