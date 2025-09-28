<?php
session_start();
session_destroy();
echo '<script>
    alert("Se cerró la sesión exitosamente.");
    window.location.href = "../menu_principal.php";
</script>';
exit();
?>
