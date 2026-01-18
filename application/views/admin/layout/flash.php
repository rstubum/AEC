<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $this->session->flashdata('success'); ?>',
    timer: 2500,
    showConfirmButton: false
});
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    html: '<?= $this->session->flashdata('error'); ?>',
});
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('warning')): ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Peringatan',
    text: '<?= $this->session->flashdata('warning'); ?>',
});
</script>
<?php endif; ?>
