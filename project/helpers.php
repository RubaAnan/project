<?php
function redirect($path){
    header("Location: " . $path);
    exit;
}

function not_empty($value){
    return strlen(trim($value)) > 0;
}
?>