<?php

$users = [
    ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
    ['name' => 'Mario', 'surname' => 'Rossi', 'gender' => 'M'],
    ['name' => 'Giulia', 'surname' => 'Bianchi', 'gender' => 'F'],
];

foreach ($users as $user) {
    if ($user['gender'] == 'M') {
        $titolo = 'Sig. ';
    } elseif ($user['gender'] == 'F') {
        $titolo = 'Sig.ra ';
    } else {
        $titolo = '';
    }

    echo 'Buongiorno ' . $titolo . $user['name'] . ' ' . $user['surname'];
}
