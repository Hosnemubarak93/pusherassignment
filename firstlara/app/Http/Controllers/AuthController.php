<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    private $userFile = 'users.json';
    private $sessionFile = 'sessions.json';

    public function register(Request $request)
    {
        //dd( request->(all));
        $data = $request->only('name', 'email', 'password');

        if (!$data['name'] || !$data['email'] || !$data['password']) {
            return response()->json([
                "success" => false,
                "message" => "ALL fields are required ! "
            ], 400);
        }
        $users = $this->readUsers();

        foreach ($users as $user) {
            if (strtolower($user['email'] === strtolower($data['email'])));
            
            return response()->json([
                "success" => false,
                "message" => "user already exists ! "
            ], 400);
        }
        $data['password'] = Hash::make($data['password']);
        $users[] = $data;
        $this->writeUsers($users);

        return response()->json([
            "success" => true,
            "message" => "user registered successfully"
        ], 200);



    }

    // login 
    public function login(Request $request)
    {
        $data = $request->only('email', 'password');

        if (!$data['email'] || !$data['password']) {
            return response()->json([
                "success" => false,
                "message" => "email and password are required ! ",
            ], 400);
        }
        $users = $this->readUsers();
        $found = null;
        foreach ($users as $user) {
            if (strtolower($user['email'] === strtolower($data['email']))) {
                $found = $user;
            }
            if (!$found || !Hash::check($data['password'], $found['password'])) {
                return response()->json([
                    "success" => false,
                    "message" => "invalid ! ",
                ], 400);
            }

        }
        $sessionId = bin2hex(random_bytes(16));
        $sessions = $this->readSeassion();
        $sessions[$sessionId] = $found['email'];
        $this->writeSeassion($sessions);
        return response()->json([
            "success" => true,
            "message" => "user logged successfully ",
        ], 400)->cookie('session_id', $sessionId, 60);

    }


    // dashboard
    public function dashboard(Request $request){
        $sessionId = $request->cookie('session_id');
        $sessions = $this->readSeassion();
        if(!$sessionId && !isset($sessions[$sessionId])){
          return response()->json([
                    "success" => false,
                    "message" => "Unauthorized",
                ], 401);
        }
        $email =$sessions[$sessionId];
        $users =$this-> readUsers();
        $user = null;

        foreach($users as $u){
            if($u['email'] === $email){
                $user = $u;
                break;
            }
        }
         return response()->json([
                    "success" => true,
                    "message" => "welcome to dashbord",
                    "user" => $user['name'],
                    'email' => $user['email']
         ]);

    }





    // logout

    public function logout(Request $request){
        $sessionId = $request->cookie('session_id');
        $sessions = $this->readSeassion();
        if($sessionId && isset($sessions[$sessionId])){
            unset($sessions[$sessionId]);
            $this->writeSeassion($sessions);
        }
          return response()->json([
            "success" => true,
            "message" => "user log out successfully ",
        ],)->withoutcookie('session_id');

    }

    // Helpers 
    private function readUsers()
    {
        return json_decode(file_get_contents(base_path($this->userFile)), true) ?: [];
    }

    private function writeUsers($data)
    {
        file_put_contents(base_path($this->userFile), json_encode($data, JSON_PRETTY_PRINT));
    }

    private function readSeassion()
    {
        return json_decode(file_get_contents(base_path($this->sessionFile)), true) ?: [];
    }
    private function writeSeassion($data)
    {
        file_put_contents(base_path($this->sessionFile), json_encode($data, JSON_PRETTY_PRINT));
    }





}
