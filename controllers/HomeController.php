<?php
class HomeController
{
    public function index(): void
    {
        renderView('home/index');
    }

    public function about(): void
    {
        renderView('home/about');
    }
}
