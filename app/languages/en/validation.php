<?php

return [
    'required'   => ':attribute field is required!',
    'email'      => ':attribute must be a valid email address!',
    'min'        => ':attribute must be at least :min characters!',
    'max'        => ':attribute may not be greater than :max characters!',
    'between'    => ':attribute must be between :min and :max characters!',
    'confirmed'  => ':attribute confirmation does not match!',
    'same'       => ':attribute must match :other!',
    'regex'      => ':attribute format is invalid!',
    'default'    => 'Validation error for :attribute!',

    'attributes' => [
        'name'    => 'Name',
        'email'   => 'Email',
        'message' => 'Message',
    ],
];
