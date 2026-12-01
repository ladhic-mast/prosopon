<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$CInfo = &$Page;
?>
<?php
$Page->showMessage();
?>
<script>
//$("a").prop("href", "admin")
</script>

<?php
echo "<br>Conexão " . $_SESSION["CONEXAO"];
phpinfo();
?>

<?= GetDebugMessage() ?>
