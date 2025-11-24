<?php

namespace App\Helpers;

class SessionHelper
{
    /**
     * Get current logged in user data
     */
    public static function getCurrentUser()
    {
        return [
            'id' => session('pegawai_id'),
            'nama' => session('nama'),
            'email' => session('email'),
            'niplama' => session('niplama'),
            'nipbaru' => session('nipbaru'),
            'id_unitkerja' => session('id_unitkerja'),
            'is_logged_in' => session('is_logged_in', false)
        ];
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn()
    {
        return session('is_logged_in', false);
    }

    /**
     * Get user name
     */
    public static function getUserName()
    {
        return session('nama', 'Guest');
    }

    /**
     * Get user email
     */
    public static function getUserEmail()
    {
        return session('email', '');
    }

    /**
     * Get user NIP Lama
     */
    public static function getUserNipLama()
    {
        return session('niplama', '');
    }

    /**
     * Get user NIP Baru
     */
    public static function getUserNipBaru()
    {
        return session('nipbaru', '');
    }

    /**
     * Get user ID
     */
    public static function getUserId()
    {
        return session('pegawai_id');
    }
}