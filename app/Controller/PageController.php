<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\UserService;
use App\Http\Request;
use App\Http\Response;
use App\View;

class PageController
{
    public function __construct(private UserService $users) {}

    public function index(Request $request): Response
    {
        // Local data
        $name = $this->users->getCurrentUser();

        return new Response(
            View::make('home', [
                'name' => $name,
                'ip'   => $request->server['REMOTE_ADDR'] ?? 'unknown'
            ])
        );
    }
    public function about(Request $request): Response
    {
        // Local data
        $name = $this->users->getCurrentUser();

        return new Response(
            View::make('about', [
                'name' => $name,
                'ip'   => $request->server['REMOTE_ADDR'] ?? 'unknown'
            ])
        );
    }

    public function api(Request $request): Response
    {
        $id = $request->input('id', 1);

        return Response::json([
            'id' => $id,
            'user' => $this->users->getCurrentUser(),
        ]);
    }
}
