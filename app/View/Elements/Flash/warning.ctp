<?php
/* Flash message rendered as a toast (styles: components.css .ui-toast, behaviour: mgr.js). */
$message = isset($params['message']) ? $params['message'] : $message;
echo $this->element('shell/toast', array('kind' => 'warning', 'icon' => 'triangle-alert', 'message' => $message));
