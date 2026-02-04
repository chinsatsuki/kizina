<?php
function add_custom_phone_number_script() {
    ?>
    <script type="text/javascript">
        function showPhoneNumber() {
            var phoneNumber = "<?php echo get_theme_mod('custom_phone_number', '012-345-6789'); ?>";
            alert('電話番号：' + phoneNumber);
        }
    </script>
    <?php
}
add_action('wp_head', 'add_custom_phone_number_script');