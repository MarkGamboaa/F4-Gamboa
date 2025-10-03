<?php
namespace App\Controllers;

class Users extends BaseController {
    public function index() {
        $data = array(
            'title' => 'Users List',
        );

        return view('include\head_view', $data)
            .view('include\nav_view')
            .view('userslist_view')
            .view('include\foot_view');
    }
}
?>