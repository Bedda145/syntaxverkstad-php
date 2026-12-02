<?php
function dela($a, $b) {
    if ($b === 0) {
        throw new Exception("Du kan inte dela med noll.");
    }
    return $a / $b;
}

try {
    echo dela(10, 2) . "<br>";
    echo dela(10, 0) . "<br>";
    echo "Den här raden körs aldrig.<br>";
} catch (Exception $e) {
    echo "Fel: " . $e->getMessage() . "<br>";
}

echo "Programmet fortsätter efter felet.";