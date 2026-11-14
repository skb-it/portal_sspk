<?php

    final class UserRepository
    {
        private array $users = [
            ['id' => 1, 'email' => 'admin@wp.pl', 'password' => 'admin123', 'role' => 'admin'],
            ['id' => 2, 'email' => 'user@wp.pl', 'password' => 'user123', 'role' => 'user']
        ];

        public function findByEmail(string $email): ?array
        {
            foreach ($this->users as $user){
                if ($user['email'] === $email){
                    return $user;
                }
            }
            return null;
        }
    }
?>