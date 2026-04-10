<?php
namespace NINACORE\Core\Contracts\Auth;
interface Authentication
{
    public function attempt(array $options = []): bool;
    public function user(): ?\NINACORE\DatabaseCore\Eloquent\Model;
    public function logout(): void;
    public function check(): bool;
    public function guard($guard = ""): Authentication;
}