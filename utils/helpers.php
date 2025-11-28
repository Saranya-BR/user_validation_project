<?php

function pretty($ok) {
    return $ok
        ? "<span style='color:green;font-weight:bold'>✔ Valid</span>"
        : "<span style='color:red;font-weight:bold'>✖ Invalid</span>";
}

function strength($ok) {
    return $ok
        ? "<span style='color:green;font-weight:bold'>Strong</span>"
        : "<span style='color:red;font-weight:bold'> Weak</span>";
}
