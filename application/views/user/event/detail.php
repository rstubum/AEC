<?php
/**
 * EXPECTED VARIABLES:
 * $event   (object)
 * $tickets (array of objects)
 */
?>

<?php if (!isset($event)): ?>
  <p>Data event tidak ditemukan.</p>
  <?php return; ?>
<?php endif; ?>

<?php $this->load->view('user/event/hero_event', ['event' => $event]); ?>
<?php $this->load->view('user/event/urgency', ['event' => $event]); ?>

<div class="container event-layout">
  <?php $this->load->view('user/event/info_event', ['event' => $event]); ?>
  <?php $this->load->view('user/event/ticket_selector', ['tickets' => $tickets]); ?>
</div>
