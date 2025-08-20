<?php if (session()->has('success')) { ?>
    <script>
        showToastMessage('success', "<?php echo session('success'); ?>");
    </script>
<?php } ?>

<?php if (session()->has('error')) { ?>
    <script>
        showToastMessage('error', "<?php echo session('error'); ?>");
    </script>
<?php } ?>

<?php if (session()->has('warning')) { ?>
    <script>
        showToastMessage('warning', "<?php echo session('warning'); ?>");
    </script>
<?php } ?>

<?php if (session()->has('failure')) { ?>
    <script>
        swal({
            title: '',
            text: "{{ session('failure') }}"
        });
    </script>
<?php } ?>
