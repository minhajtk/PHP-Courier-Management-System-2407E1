<?php

session_start();

session_unset();

session_destroy();

echo "
<script>
alert('User Successfully Logged Out')
window.location.href='http://localhost:82/cms/frontend/login.php'
</script>
"

?>