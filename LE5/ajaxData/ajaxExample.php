<?php
$data = [
    'date' => date('d.m.Y.'),
    'time' => date('H:i:s')
];

print json_encode($data);
