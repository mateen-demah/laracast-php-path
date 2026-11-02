<?php

namespace Core;

class Authenticator
{
    public function login($user){
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email']
        ];

        session_regenerate_id(true);
    }

    public function logout(){
        Session::destroy();
    }
}