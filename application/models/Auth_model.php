<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    protected $table = 'users';

    public function authenticate($username, $password)
    {
        $user = $this->db->from($this->table)
            ->group_start()
            ->where('username', $username)
            ->or_where('email', $username)
            ->group_end()
            ->limit(1)
            ->get()
            ->row();

        if (! $user) {
            return FALSE;
        }

        $storedPassword = isset($user->password) ? $user->password : '';

        $passwordIsValid = FALSE;
        if (function_exists('password_verify') && password_verify($password, $storedPassword)) {
            $passwordIsValid = TRUE;
        } elseif ($storedPassword === $password) {
            $passwordIsValid = TRUE;
        } elseif ($storedPassword === md5($password)) {
            $passwordIsValid = TRUE;
        } elseif ($storedPassword === sha1($password)) {
            $passwordIsValid = TRUE;
        }

        if (! $passwordIsValid) {
            return FALSE;
        }

        $role = 'user';
        if (isset($user->role) && $user->role !== '') {
            $role = $user->role;
        } elseif (isset($user->level) && $user->level !== '') {
            $role = $user->level;
        } elseif (isset($user->type) && $user->type !== '') {
            $role = $user->type;
        }

        return array(
            'id' => isset($user->id) ? $user->id : (isset($user->user_id) ? $user->user_id : NULL),
            'name' => isset($user->name) ? $user->name : (isset($user->nama) ? $user->nama : (isset($user->nama_lengkap) ? $user->nama_lengkap : (isset($user->fullname) ? $user->fullname : $username))),
            'username' => isset($user->username) ? $user->username : (isset($user->email) ? $user->email : $username),
            'role' => $role,
        );
    }
}
