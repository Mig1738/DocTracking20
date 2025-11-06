<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Error extends Controller
{
    /**
     * Access denied page for admin-only sections
     */
    public function accessDenied()
    {
        $data = [
            'title' => 'Access Denied'
        ];
        
        return view('errors/access_denied', $data);
    }
}
