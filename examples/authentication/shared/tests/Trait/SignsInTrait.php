<?php

declare(strict_types=1);

namespace AppTest\Auth\Trait;

use SensitiveParameter;

trait SignsInTrait
{
    private const string EMAIL = 'sam@example.com';

    private const string PASSWORD = 'correct horse battery staple';

    /** @return array<string, string> */
    private function credentials(
        #[SensitiveParameter]
        string $token,
        string $email = self::EMAIL,
        #[SensitiveParameter]
        string $password = self::PASSWORD,
    ): array {
        return ['csrf' => $token, 'email' => $email, 'password' => $password, 'remember' => '0'];
    }

    /** @return array{status: int, location: string, referrer: string, body: string} */
    private function signIn(
        string $email = self::EMAIL,
        #[SensitiveParameter]
        string $password = self::PASSWORD,
    ): array {
        $token = $this->token($this->request('GET', '/login')['body']);

        return $this->request('POST', '/login', $this->credentials($token, $email, $password));
    }
}
