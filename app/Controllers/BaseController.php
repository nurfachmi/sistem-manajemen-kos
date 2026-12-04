<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['form', 'url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Render view konten di dalam layout utama.
     */
    protected function render(string $view, array $data = [], string $title = 'KosMelati'): string
    {
        $data['title']   = $title;
        $data['active']  = $data['active'] ?? '';
        $data['content'] = view($view, $data);

        return view('layout', $data);
    }

    protected function pengguna(): ?array
    {
        return session()->get('pengguna');
    }

    protected function isOwner(): bool
    {
        return ($this->pengguna()['role'] ?? '') === 'owner';
    }
}
