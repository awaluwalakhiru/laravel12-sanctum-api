<?php

namespace App\Interfaces;

interface postInterface
{
    public function index();
    public function store(array $data);
    public function show($postId);
    public function update($postId, array $data);
    public function destroy($postId);
}
